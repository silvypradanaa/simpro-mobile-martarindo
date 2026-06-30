<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FundRequest;
use App\Models\Expense;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Services\WhatsappService;

class FundRequestController extends Controller
{
    // List semua pengajuan
    public function index()
    {
        $fundRequests = FundRequest::with(['project', 'requester', 'category', 'approver'])
            ->orderBy('request_date', 'desc')
            ->paginate(20);

        $summary = [
            'total'                 => FundRequest::count(),
            'pending'               => FundRequest::pending()->count(),
            'waiting_director'      => FundRequest::waitingDirector()->count(),
            'director_approved'     => FundRequest::directorApproved()->count(),
            'approved'              => FundRequest::approved()->count(),
            'waiting_proof'         => FundRequest::waitingProof()->count(),
            'completed'             => FundRequest::completed()->count(),
            'rejected'              => FundRequest::rejected()->count(),
            'total_amount_approved' => FundRequest::whereIn('status', ['approved', 'waiting_proof', 'completed'])->sum('amount'),
        ];
        $projects = \App\Models\Project::orderBy('project_name')->get();
        return view('admin.fund-requests.index', compact('fundRequests', 'summary', 'projects'));
    }

    // Detail
    public function show(FundRequest $fundRequest)
    {
        $fundRequest->load(['project', 'requester', 'category', 'approver', 'directorApprover', 'expense']);
        return view('admin.fund-requests.show', compact('fundRequest'));
    }

  // ========================================
// APPROVE (Level 1 - Admin)
// ========================================
public function approve(Request $request, FundRequest $fundRequest)
{
    if (!in_array($fundRequest->status, ['pending', 'director_approved'])) {
        return back()->with('error', 'Pengajuan ini tidak dapat disetujui.');
    }

    $hasDirectorProof = !empty($fundRequest->director_transfer_proof);

    $request->validate([
        'transfer_proof'      => $hasDirectorProof
                                    ? 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048'
                                    : 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        'transfer_date'       => 'required|date',
        'bank_account'        => 'nullable|string|max:50',
        'admin_notes'         => 'nullable|string',
        'requires_proof'      => 'nullable|boolean',
        'admin_note_to_field' => 'nullable|string',
    ]);

    DB::beginTransaction();
    try {
        // Pakai bukti dari direktur jika admin tidak upload baru
        if ($request->hasFile('transfer_proof')) {
            $transferProofPath = $request->file('transfer_proof')
                ->store('fund-requests/transfer-proofs', 'public');
        } else {
            $transferProofPath = $fundRequest->director_transfer_proof;
        }

        $requiresProof = $request->has('requires_proof') ? true : false;
        $newStatus     = $requiresProof ? 'waiting_proof' : 'approved';

        $fundRequest->update([
            'status'              => $newStatus,
            'approved_by'         => auth()->id(),
            'approved_at'         => now(),
            'transfer_proof_path' => $transferProofPath,
            'transfer_date'       => $request->transfer_date,
            'bank_account'        => $request->bank_account,
            'notes'               => $request->admin_notes,
            'requires_proof'      => $requiresProof,
            'admin_note_to_field' => $request->admin_note_to_field,
        ]);

        // Auto-create Expense
        $expense = Expense::create([
            'project_id'          => $fundRequest->project_id,
            'expense_category_id' => $fundRequest->category_id,
            'expense_date'        => $request->transfer_date,
            'amount'              => $fundRequest->amount,
            'description'         => 'Dana untuk: ' . $fundRequest->description,
            'receipt_file'        => $transferProofPath,
            'approval_status'     => 'approved',
            'approved_by'         => auth()->id(),
            'approved_at'         => now(),
            'notes'               => 'Fund Request #' . $fundRequest->id,
        ]);

        $fundRequest->update(['expense_id' => $expense->id]);

        DB::commit();

        // ⭐ WA ke Mandor
        try {
            $requester = $fundRequest->requester;
            if ($requester && $requester->phone) {
                $phone = '62' . ltrim($requester->phone, '0');
                $pesan = "✅ *PENGAJUAN DANA DISETUJUI*\n\n"
                       . "Pengajuan dana kamu telah disetujui!\n\n"
                       . "💰 Detail:\n"
                       . "🏗️ Proyek: *{$fundRequest->project->project_name}*\n"
                       . "💵 Jumlah: *Rp " . number_format($fundRequest->amount, 0, ',', '.') . "*\n"
                       . "📅 Transfer: " . \Carbon\Carbon::parse($request->transfer_date)->format('d M Y') . "\n";

                if ($request->bank_account) {
                    $pesan .= "🏦 Rekening: {$request->bank_account}\n";
                }
                if ($request->admin_notes) {
                    $pesan .= "📝 Catatan: {$request->admin_notes}\n";
                }
                if ($requiresProof) {
                    $pesan .= "\n⚠️ *PERHATIAN:*\n"
                            . "Setelah menerima dana, kamu diminta upload bukti nota/kwitansi.\n";
                    if ($request->admin_note_to_field) {
                        $pesan .= "📋 Instruksi: {$request->admin_note_to_field}\n";
                    }
                    $pesan .= "\nSilakan login ke SIMPRO Mobile untuk upload bukti.";
                } else {
                    $pesan .= "\nSilakan cek SIMPRO Mobile untuk detail.";
                }

                WhatsappService::send($phone, $pesan);
            }
        } catch (\Exception $e) {
            \Log::error('WA approve fund request: ' . $e->getMessage());
        }

        $statusMsg = $requiresProof
            ? 'Pengajuan disetujui. Mandor diminta upload bukti nota.'
            : 'Pengajuan dana berhasil disetujui.';

        return redirect()->route('admin.fund-requests.index')
                         ->with('success', $statusMsg);

    } catch (\Exception $e) {
        DB::rollBack();
        if (isset($transferProofPath) && $request->hasFile('transfer_proof')) {
            Storage::disk('public')->delete($transferProofPath);
        }
        return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
    }
}
    // ========================================
    // FORWARD KE DIREKTUR
    // ========================================
    public function forwardToDirector(Request $request, FundRequest $fundRequest)
    {
        if ($fundRequest->status !== 'pending') {
            return back()->with('error', 'Hanya pengajuan pending yang bisa diteruskan.');
        }

        $request->validate([
            'admin_notes' => 'nullable|string',
        ]);

        $fundRequest->update([
            'status'           => 'waiting_director',
            'requires_director'=> true,
            'notes'            => $request->admin_notes,
        ]);

        // ⭐ WA ke Direktur
        try {
            $direktur = User::where('role', 'direktur')->first();
            if ($direktur && $direktur->phone) {
                $phone = '62' . ltrim($direktur->phone, '0');
                $pesan = "📋 *PENGAJUAN DANA - PERLU PERSETUJUAN DIREKTUR*\n\n"
                       . "Ada pengajuan dana yang memerlukan persetujuan Anda:\n\n"
                       . "👷 Pengaju: *{$fundRequest->requester->name}*\n"
                       . "🏗️ Proyek: *{$fundRequest->project->project_name}*\n"
                       . "📂 Kategori: {$fundRequest->category->category_name}\n"
                       . "💵 Jumlah: *Rp " . number_format($fundRequest->amount, 0, ',', '.') . "*\n"
                       . "📝 Keperluan: {$fundRequest->description}\n";

                if ($request->admin_notes) {
                    $pesan .= "💬 Catatan Admin: {$request->admin_notes}\n";
                }

                $pesan .= "\nSilakan login ke SIMPRO Mobile untuk review.";
                WhatsappService::send($phone, $pesan);
            }
        } catch (\Exception $e) {
            \Log::error('WA forward direktur: ' . $e->getMessage());
        }

        return redirect()->route('admin.fund-requests.index')
                         ->with('success', 'Pengajuan diteruskan ke Direktur.');
    }

    // ========================================
    // REJECT
    // ========================================
    public function reject(Request $request, FundRequest $fundRequest)
    {
        if (!in_array($fundRequest->status, ['pending', 'waiting_director'])) {
            return back()->with('error', 'Pengajuan ini tidak dapat ditolak.');
        }

        $request->validate([
            'rejection_reason' => 'required|string',
        ]);

        $fundRequest->update([
            'status'           => 'rejected',
            'approved_by'      => auth()->id(),
            'approved_at'      => now(),
            'rejection_reason' => $request->rejection_reason,
        ]);

        // ⭐ WA ke Mandor
        try {
            $requester = $fundRequest->requester;
            if ($requester && $requester->phone) {
                $phone = '62' . ltrim($requester->phone, '0');
                $pesan = "❌ *PENGAJUAN DANA DITOLAK*\n\n"
                       . "Mohon maaf, pengajuan dana kamu ditolak.\n\n"
                       . "💰 Detail:\n"
                       . "🏗️ Proyek: *{$fundRequest->project->project_name}*\n"
                       . "💵 Jumlah: *Rp " . number_format($fundRequest->amount, 0, ',', '.') . "*\n"
                       . "❗ Alasan: {$request->rejection_reason}\n\n"
                       . "Silakan hubungi admin untuk info lebih lanjut.";
                WhatsappService::send($phone, $pesan);
            }
        } catch (\Exception $e) {
            \Log::error('WA reject fund request: ' . $e->getMessage());
        }

        return redirect()->route('admin.fund-requests.index')
                         ->with('success', 'Pengajuan dana ditolak.');
    }

    // ========================================
// KIRIM FORM TTD (auto-generate ATAU upload kustom)
// ========================================
public function uploadSalaryForm(Request $request, FundRequest $fundRequest)
{
    if (!in_array($fundRequest->status, ['approved', 'waiting_proof'])) {
        return back()->with('error', 'Status tidak sesuai.');
    }

    $request->validate([
        'custom_form' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
    ]);

    // Default: auto-generated (salary_form_file = null)
    // Jika admin upload file kustom, simpan path-nya
    $path = null;
    if ($request->hasFile('custom_form')) {
        $path = $request->file('custom_form')
            ->store('fund-requests/salary-forms', 'public');
    }

    $fundRequest->update([
        'salary_form_file'        => $path,
        'salary_form_uploaded_at' => now(),
        'status'                  => 'waiting_proof',
        'requires_proof'          => true,
    ]);

    // ⭐ WA ke Mandor
    try {
        $requester = $fundRequest->requester;
        if ($requester && $requester->phone) {
            $phone = '62' . ltrim($requester->phone, '0');
            $pesan = "📄 *FORM TANDA TANGAN TERSEDIA*\n\n"
                   . "Admin telah mengirim form tanda tangan pekerja.\n\n"
                   . "🏗️ Proyek: *{$fundRequest->project->project_name}*\n"
                   . "💵 Jumlah Upah: *Rp " . number_format($fundRequest->amount, 0, ',', '.') . "*\n\n"
                   . "📋 Langkah selanjutnya:\n"
                   . "1. Login ke SIMPRO Mobile\n"
                   . "2. Download form tanda tangan\n"
                   . "3. Print & minta tanda tangan pekerja\n"
                   . "4. Foto form yang sudah ditandatangani\n"
                   . "5. Upload foto ke SIMPRO Mobile";
            WhatsappService::send($phone, $pesan);
        }
    } catch (\Exception $e) {
        \Log::error('WA salary form: ' . $e->getMessage());
    }

    $msg = $path
        ? 'Form kustom berhasil dikirim ke mandor.'
        : 'Form TTD (auto-generated) berhasil dikirim ke mandor.';
    return back()->with('success', $msg);
}
    // ========================================
    // KONFIRMASI BUKTI (setelah mandor upload)
    // ========================================
    public function confirmProof(Request $request, FundRequest $fundRequest)
    {
        if ($fundRequest->status !== 'waiting_proof' || !$fundRequest->proof_file) {
            return back()->with('error', 'Belum ada bukti yang diupload mandor.');
        }

        $fundRequest->update([
            'status'       => 'completed',
            'completed_at' => now(),
            'completed_by' => auth()->id(),
        ]);

        // ⭐ WA ke Mandor
        try {
            $requester = $fundRequest->requester;
            if ($requester && $requester->phone) {
                $phone = '62' . ltrim($requester->phone, '0');
                $pesan = "🏁 *PENGAJUAN DANA SELESAI*\n\n"
                       . "Bukti yang kamu upload telah dikonfirmasi admin.\n\n"
                       . "🏗️ Proyek: *{$fundRequest->project->project_name}*\n"
                       . "💵 Jumlah: *Rp " . number_format($fundRequest->amount, 0, ',', '.') . "*\n"
                       . "✅ Status: *SELESAI*\n\n"
                       . "Terima kasih! 🙏";
                WhatsappService::send($phone, $pesan);
            }
        } catch (\Exception $e) {
            \Log::error('WA confirm proof: ' . $e->getMessage());
        }

        return back()->with('success', 'Pengajuan dana dinyatakan selesai.');
    }

    // Generate PDF
    public function generateReport(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
            'status'     => 'nullable|in:all,pending,waiting_director,director_approved,approved,waiting_proof,completed,rejected',
        ]);

        $query = FundRequest::with(['project', 'requester', 'category', 'approver'])
            ->whereBetween('request_date', [$request->start_date, $request->end_date]);

        if ($request->status && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $fundRequests = $query->orderBy('request_date', 'asc')->get();

        $summary = [
            'total_requests'  => $fundRequests->count(),
            'total_amount'    => $fundRequests->sum('amount'),
            'approved_count'  => $fundRequests->whereIn('status', ['approved', 'waiting_proof', 'completed'])->count(),
            'approved_amount' => $fundRequests->whereIn('status', ['approved', 'waiting_proof', 'completed'])->sum('amount'),
            'pending_count'   => $fundRequests->where('status', 'pending')->count(),
            'pending_amount'  => $fundRequests->where('status', 'pending')->sum('amount'),
            'rejected_count'  => $fundRequests->where('status', 'rejected')->count(),
            'rejected_amount' => $fundRequests->where('status', 'rejected')->sum('amount'),
        ];

        $data = [
            'title'        => 'Laporan Pengajuan Dana',
            'start_date'   => $request->start_date,
            'end_date'     => $request->end_date,
            'fundRequests' => $fundRequests,
            'summary'      => $summary,
            'company'      => ['name' => 'PT. Martarindo Berkah Gemilang'],
            'generated_by' => auth()->user()->name,
            'generated_at' => now(),
        ];

        $pdf = \PDF::loadView('pdf.fund-request-report', $data);
        $pdf->setPaper('A4', 'portrait');
        $filename = 'Laporan_Pengajuan_Dana_' . date('Ymd', strtotime($request->start_date)) . '_' . date('Ymd', strtotime($request->end_date)) . '.pdf';

        return $pdf->download($filename);
    }
}