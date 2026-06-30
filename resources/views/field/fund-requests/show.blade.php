@extends('layouts.field')

@section('title', 'Detail Pengajuan Dana')
@section('page-title', 'Detail Pengajuan Dana')

@section('content')
<div class="container-fluid">

    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('field.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('field.fund-requests.index') }}">Pengajuan Dana</a></li>
            <li class="breadcrumb-item active">Detail</li>
        </ol>
    </nav>

    {{-- Status Alert --}}
    @if($fundRequest->status === 'completed')
    <div class="alert alert-success">
        <i class="bi bi-patch-check-fill"></i>
        <strong>Selesai!</strong> Pengajuan dana telah selesai diproses.
    </div>

    @elseif($fundRequest->status === 'waiting_proof')
    <div class="alert alert-warning">
        <i class="bi bi-upload"></i>
        <strong>Upload Bukti Diperlukan!</strong>
        @if($fundRequest->admin_note_to_field)
            <br>📋 Instruksi Admin: <em>{{ $fundRequest->admin_note_to_field }}</em>
        @else
            Silakan upload nota/kwitansi setelah menerima dana.
        @endif
    </div>

    @elseif(in_array($fundRequest->status, ['approved']))
    <div class="alert alert-success">
        <i class="bi bi-check-circle"></i>
        <strong>Pengajuan Disetujui!</strong>
        Dana telah ditransfer pada {{ $fundRequest->transfer_date ? $fundRequest->transfer_date->format('d F Y') : '-' }}.
        @if($fundRequest->requires_proof)
            <br><small class="text-warning">⚠️ Kamu diminta upload bukti nota setelah menerima dana.</small>
        @endif
    </div>

    @elseif($fundRequest->status === 'director_approved')
    <div class="alert alert-info">
        <i class="bi bi-building"></i>
        <strong>Direktur Sudah ACC!</strong> Admin sedang memproses transfer.
    </div>

    @elseif($fundRequest->status === 'waiting_director')
    <div class="alert alert-primary">
        <i class="bi bi-hourglass-split"></i>
        <strong>Menunggu Persetujuan Direktur.</strong> Admin sudah meneruskan ke Direktur.
    </div>

    @elseif($fundRequest->status === 'rejected')
    <div class="alert alert-danger">
        <i class="bi bi-x-circle"></i>
        <strong>Pengajuan Ditolak.</strong> Lihat alasan penolakan di bawah.
    </div>

    @else
    <div class="alert alert-warning">
        <i class="bi bi-hourglass-split"></i>
        <strong>Pengajuan Pending.</strong> Menunggu review dari admin.
    </div>
    @endif

    {{-- ⭐ AKSI UPLOAD BUKTI (jika requires_proof) --}}
    @if(in_array($fundRequest->status, ['approved', 'waiting_proof']) && $fundRequest->requires_proof)
    <div class="card mb-3 border-warning">
        <div class="card-header bg-warning text-dark">
            <h6 class="mb-0">
                <i class="bi bi-upload"></i>
                @if($fundRequest->proof_file)
                    ✅ Bukti Sudah Diupload — Menunggu Konfirmasi Admin
                @else
                    ⚠️ Upload Bukti Nota/Kwitansi
                @endif
            </h6>
        </div>
        <div class="card-body">
            @if($fundRequest->proof_file)
                {{-- Bukti sudah ada --}}
                <div class="alert alert-success mb-3">
                    <i class="bi bi-check-circle"></i>
                    Bukti sudah diupload pada {{ $fundRequest->proof_uploaded_at->format('d M Y H:i') }}.
                    Menunggu konfirmasi dari admin.
                </div>
                <a href="{{ Storage::url($fundRequest->proof_file) }}" target="_blank"
                   class="btn btn-sm btn-outline-success">
                    <i class="bi bi-eye"></i> Lihat Bukti yang Diupload
                </a>
                @if($fundRequest->proof_notes)
                <p class="text-muted mt-2 mb-0">
                    <small>Catatan: {{ $fundRequest->proof_notes }}</small>
                </p>
                @endif
            @else
                {{-- Form upload --}}
                @if($fundRequest->admin_note_to_field)
                <div class="alert alert-info mb-3">
                    <i class="bi bi-info-circle"></i>
                    <strong>Instruksi Admin:</strong> {{ $fundRequest->admin_note_to_field }}
                </div>
                @endif

                <form action="{{ route('field.fund-requests.upload-proof', $fundRequest) }}"
                      method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            Upload Nota/Kwitansi <span class="text-danger">*</span>
                        </label>
                        <input type="file" name="proof_file" class="form-control"
                               accept=".jpg,.jpeg,.png,.pdf" required>
                        <small class="text-muted">Format: JPG, PNG, PDF | Max: 5MB</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Catatan (Opsional)</label>
                        <textarea name="proof_notes" class="form-control" rows="2"
                                  placeholder="Catatan tambahan..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-warning text-dark w-100">
                        <i class="bi bi-upload"></i> Upload Bukti Sekarang
                    </button>
                </form>
            @endif
        </div>
    </div>
    @endif

    {{-- ⭐ DOWNLOAD & UPLOAD FORM TTD (kategori upah) --}}
@if($fundRequest->isSalaryCategory() && in_array($fundRequest->status, ['approved', 'waiting_proof']))
<div class="card mb-3 border-info">
    <div class="card-header bg-info text-white">
        <h6 class="mb-0">
            <i class="bi bi-file-earmark-person"></i> Form Tanda Tangan Pekerja
        </h6>
    </div>
    <div class="card-body">
        @if($fundRequest->salary_form_uploaded_at)
            <div class="alert alert-success mb-3">
                <i class="bi bi-check-circle"></i>
                Form tanda tangan sudah tersedia! Silakan download, print, dan minta tanda tangan pekerja.
            </div>

            {{-- Pilih link: auto-generated atau file kustom --}}
            @if($fundRequest->salary_form_file)
                {{-- Admin upload file kustom --}}
                <a href="{{ Storage::url($fundRequest->salary_form_file) }}"
                   target="_blank"
                   class="btn btn-info text-white mb-3 w-100">
                    <i class="bi bi-download"></i> Download Form (dari Admin)
                </a>
            @else
                {{-- Auto-generated dari sistem --}}
                <a href="{{ route('field.fund-requests.salary-form', $fundRequest) }}"
                   target="_blank"
                   class="btn btn-info text-white mb-3 w-100">
                    <i class="bi bi-printer"></i> Print / Download Form Tanda Tangan
                </a>
            @endif

            <hr>

            @if(!$fundRequest->proof_file)
            <p class="text-muted small mb-2">
                Setelah pekerja menandatangani, foto form dan upload di sini:
            </p>
            <form action="{{ route('field.fund-requests.upload-proof', $fundRequest) }}"
                  method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-bold">
                        Upload Foto Form TTD <span class="text-danger">*</span>
                    </label>
                    <input type="file" name="proof_file" class="form-control"
                           accept=".jpg,.jpeg,.png,.pdf" required>
                    <small class="text-muted">Foto form yang sudah ditandatangani semua pekerja</small>
                </div>
                <div class="mb-3">
                    <label class="form-label">Catatan (Opsional)</label>
                    <textarea name="proof_notes" class="form-control" rows="2"
                              placeholder="Catatan tambahan..."></textarea>
                </div>
                <button type="submit" class="btn btn-success w-100">
                    <i class="bi bi-upload"></i> Upload Foto TTD Pekerja
                </button>
            </form>
            @else
            <div class="alert alert-success mb-0">
                <i class="bi bi-check-circle"></i>
                Foto TTD sudah diupload. Menunggu konfirmasi admin.
                <div class="mt-2">
                    <a href="{{ Storage::url($fundRequest->proof_file) }}" target="_blank"
                       class="btn btn-sm btn-outline-success">
                        <i class="bi bi-eye"></i> Lihat File
                    </a>
                </div>
            </div>
            @endif
        @else
            <div class="alert alert-warning mb-0">
                <i class="bi bi-clock"></i>
                Form tanda tangan belum tersedia. Admin sedang menyiapkan form.
            </div>
        @endif
    </div>
</div>
@endif

        {{-- Timeline --}}
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <h6 class="mb-0"><i class="bi bi-clock-history"></i> Timeline</h6>
                </div>
                <div class="card-body">
                    <div class="timeline">

                        {{-- Step 1: Dibuat --}}
                        <div class="timeline-item">
                            <div class="timeline-marker bg-primary"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Pengajuan Dibuat</h6>
                                <small class="text-muted">{{ $fundRequest->created_at->format('d M Y, H:i') }}</small>
                            </div>
                        </div>

                        {{-- Step 2: Review Admin --}}
                        @if(in_array($fundRequest->status, ['waiting_director', 'director_approved', 'approved', 'waiting_proof', 'completed']))
                        <div class="timeline-item">
                            <div class="timeline-marker bg-info"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Diteruskan Admin</h6>
                                <small class="text-muted">Admin meneruskan ke Direktur</small>
                            </div>
                        </div>
                        @endif

                        {{-- Step 3: Direktur --}}
                        @if(in_array($fundRequest->status, ['director_approved', 'approved', 'waiting_proof', 'completed']))
                        <div class="timeline-item">
                            <div class="timeline-marker bg-success"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1 text-success">✓ Direktur ACC</h6>
                                @if($fundRequest->director_approved_at)
                                <small class="text-muted">{{ $fundRequest->director_approved_at->format('d M Y, H:i') }}</small>
                                @endif
                            </div>
                        </div>
                        @elseif($fundRequest->status === 'waiting_director')
                        <div class="timeline-item">
                            <div class="timeline-marker bg-warning"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Menunggu Direktur...</h6>
                            </div>
                        </div>
                        @endif

                        {{-- Step 4: Transfer --}}
                        @if(in_array($fundRequest->status, ['approved', 'waiting_proof', 'completed']))
                        <div class="timeline-item">
                            <div class="timeline-marker bg-success"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1 text-success">✓ Dana Ditransfer</h6>
                                @if($fundRequest->transfer_date)
                                <small class="text-muted">{{ $fundRequest->transfer_date->format('d M Y') }}</small>
                                @endif
                            </div>
                        </div>
                        @endif

                        {{-- Step 5: Upload Bukti --}}
                        @if($fundRequest->proof_file)
                        <div class="timeline-item">
                            <div class="timeline-marker bg-success"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1 text-success">✓ Bukti Diupload</h6>
                                @if($fundRequest->proof_uploaded_at)
                                <small class="text-muted">{{ $fundRequest->proof_uploaded_at->format('d M Y, H:i') }}</small>
                                @endif
                            </div>
                        </div>
                        @elseif($fundRequest->status === 'waiting_proof')
                        <div class="timeline-item">
                            <div class="timeline-marker bg-warning"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Menunggu Upload Bukti...</h6>
                            </div>
                        </div>
                        @endif

                        {{-- Step 6: Selesai --}}
                        @if($fundRequest->status === 'completed')
                        <div class="timeline-item">
                            <div class="timeline-marker bg-success"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1 text-success">🏁 Selesai</h6>
                                @if($fundRequest->completed_at)
                                <small class="text-muted">{{ $fundRequest->completed_at->format('d M Y, H:i') }}</small>
                                @endif
                            </div>
                        </div>
                        @endif

                        {{-- Rejected --}}
                        @if($fundRequest->status === 'rejected')
                        <div class="timeline-item">
                            <div class="timeline-marker bg-danger"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1 text-danger">✗ Ditolak</h6>
                                @if($fundRequest->approved_at)
                                <small class="text-muted">{{ $fundRequest->approved_at->format('d M Y, H:i') }}</small>
                                @endif
                            </div>
                        </div>
                        @endif

                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Cancel --}}
    @if($fundRequest->status === 'pending')
    <div class="modal fade" id="cancelModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Batalkan Pengajuan</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin membatalkan pengajuan dana ini?</p>
                    <p class="text-muted">
                        <i class="bi bi-info-circle"></i>
                        Pengajuan yang dibatalkan tidak dapat dikembalikan.
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tidak</button>
                    <form action="{{ route('field.fund-requests.cancel', $fundRequest) }}"
                          method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Ya, Batalkan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif

</div>

<style>
.timeline { position: relative; padding-left: 30px; }
.timeline::before {
    content: ''; position: absolute; left: 8px; top: 0; bottom: 0;
    width: 2px; background: #dee2e6;
}
.timeline-item { position: relative; margin-bottom: 20px; }
.timeline-marker {
    position: absolute; left: -26px; top: 0;
    width: 16px; height: 16px; border-radius: 50%;
    border: 3px solid #fff; box-shadow: 0 0 0 2px #dee2e6;
}
.timeline-content { padding-bottom: 10px; }
.timeline-item:last-child .timeline-content { padding-bottom: 0; }
</style>
@endsection