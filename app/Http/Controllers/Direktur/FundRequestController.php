<?php

namespace App\Http\Controllers\Direktur;

use App\Http\Controllers\Controller;
use App\Models\FundRequest;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use App\Services\WhatsappService;

class FundRequestController extends Controller
{
    public function index(Request $request)
    {
        $query = FundRequest::with(['project', 'requester', 'category', 'approver'])
            ->orderBy('request_date', 'desc');

        if ($request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('requester', fn($u) => $u->where('name', 'LIKE', "%{$search}%"))
                  ->orWhereHas('project', fn($p) => $p->where('project_name', 'LIKE', "%{$search}%"))
                  ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }

        if ($request->status && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->project_id) {
            $query->where('project_id', $request->project_id);
        }

        $fundRequests = $query->paginate(20);
        $fundRequests->appends($request->only(['search', 'project_id', 'status']));
        $projects = Project::orderBy('project_name')->get();

        $summary = [
            'total'                => FundRequest::count(),
            'pending'              => FundRequest::where('status', 'pending')->count(),
            'waiting_director'     => FundRequest::where('status', 'waiting_director')->count(),
            'director_approved'    => FundRequest::where('status', 'director_approved')->count(),
            'approved'             => FundRequest::where('status', 'approved')->count(),
            'waiting_proof'        => FundRequest::where('status', 'waiting_proof')->count(),
            'completed'            => FundRequest::where('status', 'completed')->count(),
            'rejected'             => FundRequest::where('status', 'rejected')->count(),
            'total_amount_approved'=> FundRequest::whereIn('status', ['approved', 'waiting_proof', 'completed'])->sum('amount'),
        ];

        return view('direktur.fund-requests.index', compact('fundRequests', 'summary', 'projects'));
    }

    public function show(FundRequest $fundRequest)
    {
        $fundRequest->load(['project', 'requester', 'category', 'approver', 'directorApprover']);
        return view('direktur.fund-requests.show', compact('fundRequest'));
    }

    // ========================================
    // APPROVE (Level 2 - Direktur)
    // ========================================
  public function approve(Request $request, FundRequest $fundRequest)
{
    if ($fundRequest->status !== 'waiting_director') {
        return back()->with('error', 'Pengajuan ini tidak dalam status menunggu persetujuan Direktur.');
    }

    $request->validate([
        'director_notes'         => 'nullable|string',
        'director_transfer_proof'=> 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        'director_transfer_date' => 'nullable|date',
    ]);

    $data = [
        'status'                  => 'director_approved',
        'director_approval_status'=> 'approved',
        'director_approved_by'    => auth()->id(),
        'director_approved_at'    => now(),
        'director_notes'          => $request->director_notes,
    ];

    // ⭐ Direktur upload bukti TF (opsional)
    $direktorUploadTF = false;
    if ($request->hasFile('director_transfer_proof')) {
        $path = $request->file('director_transfer_proof')
            ->store('fund-requests/director-transfer-proofs', 'public');
        $data['director_transfer_proof'] = $path;
        $data['director_transfer_date']  = $request->director_transfer_date ?? now()->toDateString();
        $direktorUploadTF = true;
    }

    $fundRequest->update($data);

    // ⭐ WA ke Admin
    try {
        $pesan = "✅ *DIREKTUR MENYETUJUI PENGAJUAN DANA*\n\n"
               . "👷 Pengaju: *{$fundRequest->requester->name}*\n"
               . "🏗️ Proyek: *{$fundRequest->project->project_name}*\n"
               . "💵 Jumlah: *Rp " . number_format($fundRequest->amount, 0, ',', '.') . "*\n";

        if ($request->director_notes) {
            $pesan .= "💬 Catatan: {$request->director_notes}\n";
        }

        if ($direktorUploadTF) {
            $pesan .= "\n💳 *Direktur sudah upload bukti transfer.*\n"
                   . "Silakan teruskan ke mandor di SIMPRO Mobile.";
        } else {
            $pesan .= "\nSilakan proses transfer dan upload bukti di SIMPRO Mobile.";
        }

        WhatsappService::send(env('ADMIN_WA'), $pesan);
    } catch (\Exception $e) {
        \Log::error('WA direktur approve: ' . $e->getMessage());
    }

    // ⭐ WA ke Mandor
    try {
        $requester = $fundRequest->requester;
        if ($requester && $requester->phone) {
            $phone = '62' . ltrim($requester->phone, '0');
            $pesan = "🔄 *UPDATE PENGAJUAN DANA*\n\n"
                   . "Pengajuan dana kamu telah disetujui Direktur.\n"
                   . "Admin sedang memproses transfer.\n\n"
                   . "🏗️ Proyek: *{$fundRequest->project->project_name}*\n"
                   . "💵 Jumlah: *Rp " . number_format($fundRequest->amount, 0, ',', '.') . "*\n\n"
                   . "Mohon tunggu konfirmasi dari admin.";
            WhatsappService::send($phone, $pesan);
        }
    } catch (\Exception $e) {
        \Log::error('WA direktur approve ke mandor: ' . $e->getMessage());
    }

    return redirect()->route('direktur.fund-requests.index')
                     ->with('success', $direktorUploadTF
                         ? 'Pengajuan disetujui + bukti transfer diupload. Admin akan meneruskan ke mandor.'
                         : 'Pengajuan disetujui. Admin akan memproses transfer.');
}
    // ========================================
    // REJECT (Level 2 - Direktur)
    // ========================================
    public function reject(Request $request, FundRequest $fundRequest)
    {
        if ($fundRequest->status !== 'waiting_director') {
            return back()->with('error', 'Pengajuan ini tidak dalam status menunggu persetujuan Direktur.');
        }

        $request->validate([
            'director_notes' => 'required|string',
        ]);

        $fundRequest->update([
            'status'                  => 'rejected',
            'director_approval_status'=> 'rejected',
            'director_approved_by'    => auth()->id(),
            'director_approved_at'    => now(),
            'director_notes'          => $request->director_notes,
        ]);

        // ⭐ WA ke Admin
        try {
            $pesan = "❌ *DIREKTUR MENOLAK PENGAJUAN DANA*\n\n"
                   . "👷 Pengaju: *{$fundRequest->requester->name}*\n"
                   . "🏗️ Proyek: *{$fundRequest->project->project_name}*\n"
                   . "💵 Jumlah: *Rp " . number_format($fundRequest->amount, 0, ',', '.') . "*\n"
                   . "❗ Alasan: {$request->director_notes}";
            WhatsappService::send(env('ADMIN_WA'), $pesan);
        } catch (\Exception $e) {
            \Log::error('WA direktur reject ke admin: ' . $e->getMessage());
        }

        // ⭐ WA ke Mandor/Supervisor
        try {
            $requester = $fundRequest->requester;
            if ($requester && $requester->phone) {
                $phone = '62' . ltrim($requester->phone, '0');
                $pesan = "❌ *PENGAJUAN DANA DITOLAK DIREKTUR*\n\n"
                       . "Mohon maaf, pengajuan dana kamu ditolak oleh Direktur.\n\n"
                       . "🏗️ Proyek: *{$fundRequest->project->project_name}*\n"
                       . "💵 Jumlah: *Rp " . number_format($fundRequest->amount, 0, ',', '.') . "*\n"
                       . "❗ Alasan: {$request->director_notes}\n\n"
                       . "Silakan hubungi admin untuk info lebih lanjut.";
                WhatsappService::send($phone, $pesan);
            }
        } catch (\Exception $e) {
            \Log::error('WA direktur reject ke mandor: ' . $e->getMessage());
        }

        return redirect()->route('direktur.fund-requests.index')
                         ->with('success', 'Pengajuan dana ditolak.');
    }
}