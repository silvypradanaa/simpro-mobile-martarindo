<?php

namespace App\Http\Controllers\Field;

use App\Http\Controllers\Controller;
use App\Models\FundRequest;
use App\Models\Project;
use App\Models\ExpenseCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Services\WhatsappService;

class FundRequestController extends Controller
{
    // List pengajuan dana user sendiri
    public function index(Request $request)
{
    $query = FundRequest::with(['project', 'category', 'approver'])
        ->where('requested_by', auth()->id());

    // Filter search
    if ($request->search) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->whereHas('project', function($p) use ($search) {
                $p->where('project_name', 'LIKE', "%{$search}%")
                  ->orWhere('project_code', 'LIKE', "%{$search}%");
            })->orWhereHas('category', function($c) use ($search) {
                $c->where('category_name', 'LIKE', "%{$search}%");
            });
        });
    }

    // Filter status
    if ($request->status) {
        $query->where('status', $request->status);
    }

    $fundRequests = $query->orderBy('request_date', 'desc')->paginate(20);

    // Append search params ke pagination
    $fundRequests->appends($request->only(['search', 'status']));

    $summary = [
        'total'    => FundRequest::where('requested_by', auth()->id())->count(),
        'pending'  => FundRequest::where('requested_by', auth()->id())->pending()->count(),
        'approved' => FundRequest::where('requested_by', auth()->id())->approved()->count(),
        'rejected' => FundRequest::where('requested_by', auth()->id())->rejected()->count(),
    ];
    
    return view('field.fund-requests.index', compact('fundRequests', 'summary'));
}

    // Form create
    public function create()
    {
        $projects = auth()->user()->projects()
            ->where('status', '!=', 'closed')
            ->get();
        
        $categories = ExpenseCategory::all();
        
        return view('field.fund-requests.create', compact('projects', 'categories'));
    }

    // Store pengajuan baru
    public function store(Request $request)
    {
        $request->validate([
            'project_id'  => 'required|exists:projects,id',
            'amount'      => 'required|numeric|min:1',
            'category_id' => 'required|exists:expense_categories,id',
            'description' => 'required|string',
            'receipt'     => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'notes'       => 'nullable|string',
        ]);

        // Cek apakah user di-assign ke project ini
        if (!auth()->user()->projects->contains($request->project_id)) {
            return back()->withErrors(['project_id' => 'Anda tidak memiliki akses ke proyek ini.']);
        }

        $data = [
            'project_id'   => $request->project_id,
            'requested_by' => auth()->id(),
            'amount'       => $request->amount,
            'category_id'  => $request->category_id,
            'description'  => $request->description,
            'request_date' => now(),
            'status'       => 'pending',
            'notes'        => $request->notes,
        ];

        // Upload nota jika ada
        if ($request->hasFile('receipt')) {
            $data['receipt_path'] = $request->file('receipt')->store('fund-requests/receipts', 'public');
        }

        $fundRequest = FundRequest::create($data);

        // ⭐ KIRIM NOTIF WA KE ADMIN
        try {
            $requester = auth()->user();
            $project   = Project::find($request->project_id);
            $category  = ExpenseCategory::find($request->category_id);

            $pesan = "💰 *PENGAJUAN DANA BARU*\n\n"
                   . "👷 Dari: *{$requester->name}*\n"
                   . "🎯 Role: " . ucfirst($requester->role) . "\n"
                   . "🏗️ Proyek: *{$project->project_name}*\n"
                   . "📂 Kategori: {$category->name}\n"
                   . "💵 Jumlah: *Rp " . number_format($request->amount, 0, ',', '.') . "*\n"
                   . "📝 Keperluan: {$request->description}\n"
                   . "📅 Tanggal: " . now()->format('d M Y H:i') . "\n\n"
                   . "Silakan login ke SIMPRO Mobile untuk mereview pengajuan ini.";

            WhatsappService::send(env('ADMIN_WA'), $pesan);
        } catch (\Exception $e) {
            // Gagal kirim WA tidak mengganggu proses utama
            \Log::error('Gagal kirim WA pengajuan dana: ' . $e->getMessage());
        }

        return redirect()->route('field.fund-requests.index')
                         ->with('success', 'Pengajuan dana berhasil dibuat dan menunggu persetujuan admin.');
    }

    // Detail pengajuan
    public function show(FundRequest $fundRequest)
    {
        if ($fundRequest->requested_by !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        $fundRequest->load(['project', 'category', 'requester', 'approver', 'expense']);

        return view('field.fund-requests.show', compact('fundRequest'));
    }

    // Form edit (hanya jika pending)
    public function edit(FundRequest $fundRequest)
    {
        if ($fundRequest->requested_by !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        if ($fundRequest->status !== 'pending') {
            return redirect()->route('field.fund-requests.show', $fundRequest)
                             ->with('error', 'Pengajuan yang sudah diproses tidak dapat diedit.');
        }

        $projects = auth()->user()->projects()
            ->where('status', '!=', 'closed')
            ->get();
        
        $categories = ExpenseCategory::all();

        return view('field.fund-requests.edit', compact('fundRequest', 'projects', 'categories'));
    }

    // Update pengajuan (hanya jika pending)
    public function update(Request $request, FundRequest $fundRequest)
    {
        if ($fundRequest->requested_by !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        if ($fundRequest->status !== 'pending') {
            return redirect()->route('field.fund-requests.show', $fundRequest)
                             ->with('error', 'Pengajuan yang sudah diproses tidak dapat diedit.');
        }

        $request->validate([
            'project_id'  => 'required|exists:projects,id',
            'amount'      => 'required|numeric|min:1',
            'category_id' => 'required|exists:expense_categories,id',
            'description' => 'required|string',
            'receipt'     => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'notes'       => 'nullable|string',
        ]);

        if (!auth()->user()->projects->contains($request->project_id)) {
            return back()->withErrors(['project_id' => 'Anda tidak memiliki akses ke proyek ini.']);
        }

        $data = [
            'project_id'  => $request->project_id,
            'amount'      => $request->amount,
            'category_id' => $request->category_id,
            'description' => $request->description,
            'notes'       => $request->notes,
        ];

        if ($request->hasFile('receipt')) {
            if ($fundRequest->receipt_path) {
                Storage::disk('public')->delete($fundRequest->receipt_path);
            }
            $data['receipt_path'] = $request->file('receipt')->store('fund-requests/receipts', 'public');
        }

        $fundRequest->update($data);

        return redirect()->route('field.fund-requests.show', $fundRequest)
                         ->with('success', 'Pengajuan dana berhasil diupdate.');
    }

    // Cancel pengajuan (hanya jika pending)
    public function cancel(FundRequest $fundRequest)
    {
        if ($fundRequest->requested_by !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        if ($fundRequest->status !== 'pending') {
            return redirect()->route('field.fund-requests.show', $fundRequest)
                             ->with('error', 'Pengajuan yang sudah diproses tidak dapat dibatalkan.');
        }

        if ($fundRequest->receipt_path) {
            Storage::disk('public')->delete($fundRequest->receipt_path);
        }

        $fundRequest->delete();

        return redirect()->route('field.fund-requests.index')
                         ->with('success', 'Pengajuan dana berhasil dibatalkan.');
    }

// ========================================
// UPLOAD BUKTI (nota/TTD setelah terima dana)
// ========================================
public function uploadProof(Request $request, FundRequest $fundRequest)
{
    // Authorization
    if ($fundRequest->requested_by !== auth()->id()) {
        abort(403, 'Unauthorized');
    }

    if (!in_array($fundRequest->status, ['approved', 'waiting_proof'])) {
        return redirect()->route('field.fund-requests.show', $fundRequest)
                         ->with('error', 'Status pengajuan tidak memerlukan upload bukti.');
    }

    if (!$fundRequest->requires_proof) {
        return redirect()->route('field.fund-requests.show', $fundRequest)
                         ->with('error', 'Pengajuan ini tidak memerlukan upload bukti.');
    }

    $request->validate([
        'proof_file'  => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
        'proof_notes' => 'nullable|string',
    ]);

    $path = $request->file('proof_file')
        ->store('fund-requests/proofs', 'public');

    $fundRequest->update([
        'proof_file'        => $path,
        'proof_uploaded_at' => now(),
        'proof_notes'       => $request->proof_notes,
        'status'            => 'waiting_proof',
    ]);

    // ⭐ WA ke Admin
    try {
        $requester = auth()->user();
        $pesan = "📎 *BUKTI DITERIMA DARI MANDOR*\n\n"
               . "Mandor telah mengupload bukti nota/kwitansi.\n\n"
               . "👷 Dari: *{$requester->name}*\n"
               . "🏗️ Proyek: *{$fundRequest->project->project_name}*\n"
               . "💵 Jumlah: *Rp " . number_format($fundRequest->amount, 0, ',', '.') . "*\n";

        if ($request->proof_notes) {
            $pesan .= "📝 Catatan: {$request->proof_notes}\n";
        }

        $pesan .= "\nSilakan login ke SIMPRO Mobile untuk konfirmasi bukti.";
        WhatsappService::send(env('ADMIN_WA'), $pesan);
    } catch (\Exception $e) {
        \Log::error('WA upload proof: ' . $e->getMessage());
    }

    return redirect()->route('field.fund-requests.show', $fundRequest)
                     ->with('success', 'Bukti berhasil diupload! Admin akan segera konfirmasi.');
}

public function printSalaryForm(FundRequest $fundRequest)
{
    if ($fundRequest->requested_by !== auth()->id()) {
        abort(403);
    }

    $pdf = \PDF::loadView('pdf.salary-form', compact('fundRequest'));
    $pdf->setPaper('A4', 'portrait');

    return $pdf->stream('Form_TTD_Upah_' . $fundRequest->id . '.pdf');
}
}