@extends('layouts.admin')

@section('title', 'Detail Pengajuan Dana')
@section('page-title', 'Detail Pengajuan Dana')

@section('content')
<div class="container-fluid">

    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.fund-requests.index') }}">Pengajuan Dana</a></li>
            <li class="breadcrumb-item active">Detail #{{ $fundRequest->id }}</li>
        </ol>
    </nav>

    {{-- Status Alert --}}
    @if($fundRequest->status === 'completed')
    <div class="alert alert-success">
        <i class="bi bi-patch-check-fill"></i>
        <strong>Selesai!</strong> Pengajuan dana telah selesai diproses pada {{ $fundRequest->completed_at->format('d F Y H:i') }}.
    </div>
    @elseif($fundRequest->status === 'waiting_proof')
    <div class="alert alert-warning">
        <i class="bi bi-upload"></i>
        <strong>Menunggu Bukti dari Mandor.</strong>
        @if($fundRequest->proof_file)
            <span class="text-success ms-2">✅ Bukti sudah masuk — silakan konfirmasi.</span>
        @else
            Mandor belum upload nota/kwitansi.
        @endif
    </div>
    @elseif($fundRequest->status === 'approved')
    <div class="alert alert-success">
        <i class="bi bi-check-circle"></i>
        <strong>Disetujui</strong> oleh {{ $fundRequest->approver->name ?? '-' }}
        pada {{ $fundRequest->approved_at->format('d F Y H:i') }}.
    </div>
    @elseif($fundRequest->status === 'director_approved')
    <div class="alert alert-info">
        <i class="bi bi-building"></i>
        <strong>Direktur Sudah ACC!</strong> Silakan proses transfer dana.
        @if($fundRequest->director_transfer_proof)
            <span class="text-success ms-2">✅ Direktur sudah upload bukti transfer.</span>
        @endif
    </div>
    @elseif($fundRequest->status === 'waiting_director')
    <div class="alert alert-primary">
        <i class="bi bi-hourglass-split"></i>
        <strong>Menunggu Persetujuan Direktur.</strong>
    </div>
    @elseif($fundRequest->status === 'rejected')
    <div class="alert alert-danger">
        <i class="bi bi-x-circle"></i>
        <strong>Ditolak</strong>
        @if($fundRequest->approver) oleh {{ $fundRequest->approver->name }} @endif
        @if($fundRequest->approved_at) pada {{ $fundRequest->approved_at->format('d F Y H:i') }} @endif
    </div>
    @else
    <div class="alert alert-warning">
        <i class="bi bi-hourglass-split"></i>
        <strong>Pending</strong> — Menunggu review Anda.
    </div>
    @endif

    <div class="row">
        {{-- Kolom Kiri: Detail --}}
        <div class="col-md-8">

            {{-- Card Info Utama --}}
            <div class="card mb-3">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-wallet2"></i> Pengajuan Dana #{{ $fundRequest->id }}
                    </h5>
                    {!! $fundRequest->status_badge !!}
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless table-sm">
                                <tr>
                                    <th width="40%">Tanggal:</th>
                                    <td>{{ $fundRequest->request_date->format('d F Y') }}</td>
                                </tr>
                                <tr>
                                    <th>Pengaju:</th>
                                    <td>
                                        <strong>{{ $fundRequest->requester->name }}</strong><br>
                                        <span class="badge bg-secondary">{{ ucfirst($fundRequest->requester->role) }}</span>
                                        @if($fundRequest->requester->phone)
                                        <br><small class="text-muted">
                                            <i class="bi bi-phone"></i> {{ $fundRequest->requester->phone }}
                                        </small>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Proyek:</th>
                                    <td>
                                        <a href="{{ route('admin.projects.show', $fundRequest->project) }}">
                                            <strong>{{ $fundRequest->project->project_name }}</strong>
                                        </a><br>
                                        <small class="text-muted">{{ $fundRequest->project->project_code }}</small>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Kategori:</th>
                                    <td>
                                        <span class="badge bg-info">{{ $fundRequest->category->category_name }}</span>
                                        @if($fundRequest->isSalaryCategory())
                                            <span class="badge bg-warning text-dark ms-1">💰 Upah</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless table-sm">
                                <tr>
                                    <th width="40%">Jumlah:</th>
                                    <td>
                                        <h3 class="text-success mb-0">
                                            Rp {{ number_format($fundRequest->amount, 0, ',', '.') }}
                                        </h3>
                                        @if($fundRequest->amount > 500000)
                                            <span class="badge bg-danger">⚠️ >500rb</span>
                                        @endif
                                    </td>
                                </tr>
                                @if($fundRequest->approver)
                                <tr>
                                    <th>Diproses:</th>
                                    <td>{{ $fundRequest->approver->name }}</td>
                                </tr>
                                <tr>
                                    <th>Tgl Proses:</th>
                                    <td>{{ $fundRequest->approved_at->format('d M Y H:i') }}</td>
                                </tr>
                                @endif
                                @if($fundRequest->directorApprover)
                                <tr>
                                    <th>Direktur ACC:</th>
                                    <td>{{ $fundRequest->directorApprover->name }}</td>
                                </tr>
                                <tr>
                                    <th>Tgl Direktur:</th>
                                    <td>{{ $fundRequest->director_approved_at->format('d M Y H:i') }}</td>
                                </tr>
                                @endif
                            </table>
                        </div>
                    </div>

                    <hr>

                    {{-- Deskripsi --}}
                    <h6>Deskripsi Kebutuhan:</h6>
                    <div class="alert alert-light mb-3">{{ $fundRequest->description }}</div>

                    {{-- Catatan Admin ke Mandor --}}
                    @if($fundRequest->admin_note_to_field)
                    <h6>Instruksi ke Mandor:</h6>
                    <div class="alert alert-warning mb-3">
                        <i class="bi bi-info-circle"></i> {{ $fundRequest->admin_note_to_field }}
                    </div>
                    @endif

                    {{-- Catatan Direktur --}}
                    @if($fundRequest->director_notes)
                    <h6>Catatan Direktur:</h6>
                    <div class="alert alert-primary mb-3">
                        <i class="bi bi-building"></i> {{ $fundRequest->director_notes }}
                    </div>
                    @endif

                    {{-- File Nota dari Mandor --}}
                    @if($fundRequest->receipt_path)
                    <h6>File Nota dari Mandor:</h6>
                    <a href="{{ asset('storage/' . $fundRequest->receipt_path) }}"
                       target="_blank" class="btn btn-sm btn-outline-primary mb-3">
                        <i class="bi bi-paperclip"></i> Lihat File Nota
                    </a>
                    @endif

                    {{-- Bukti Transfer Direktur --}}
                    @if($fundRequest->director_transfer_proof)
                    <hr>
                    <h6><i class="bi bi-bank text-info"></i> Bukti Transfer dari Direktur:</h6>
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <a href="{{ Storage::url($fundRequest->director_transfer_proof) }}"
                           target="_blank" class="btn btn-sm btn-info text-white">
                            <i class="bi bi-eye"></i> Lihat Bukti TF Direktur
                        </a>
                        @if($fundRequest->director_transfer_date)
                        <small class="text-muted">
                            Tanggal: {{ $fundRequest->director_transfer_date->format('d M Y') }}
                        </small>
                        @endif
                    </div>
                    @endif

                    {{-- Info Transfer Admin --}}
                    @if(in_array($fundRequest->status, ['approved', 'waiting_proof', 'completed']) && $fundRequest->transfer_proof_path)
                    <hr>
                    <h6><i class="bi bi-cash-coin text-success"></i> Informasi Transfer:</h6>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <th>Tanggal Transfer:</th>
                                    <td>{{ $fundRequest->transfer_date->format('d F Y') }}</td>
                                </tr>
                                @if($fundRequest->bank_account)
                                <tr>
                                    <th>Rekening:</th>
                                    <td>{{ $fundRequest->bank_account }}</td>
                                </tr>
                                @endif
                            </table>
                        </div>
                        <div class="col-md-6">
                            <a href="{{ asset('storage/' . $fundRequest->transfer_proof_path) }}"
                               target="_blank" class="btn btn-success">
                                <i class="bi bi-download"></i> Download Bukti Transfer
                            </a>
                        </div>
                    </div>
                    @endif

                    {{-- Bukti dari Mandor --}}
                    @if($fundRequest->proof_file)
                    <hr>
                    <h6><i class="bi bi-paperclip text-warning"></i> Bukti Nota/TTD dari Mandor:</h6>
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <a href="{{ Storage::url($fundRequest->proof_file) }}"
                           target="_blank" class="btn btn-sm btn-warning text-dark">
                            <i class="bi bi-eye"></i> Lihat Bukti
                        </a>
                        @if($fundRequest->proof_uploaded_at)
                        <small class="text-muted">
                            Diupload: {{ $fundRequest->proof_uploaded_at->format('d M Y H:i') }}
                        </small>
                        @endif
                    </div>
                    @if($fundRequest->proof_notes)
                    <small class="text-muted">Catatan Mandor: {{ $fundRequest->proof_notes }}</small>
                    @endif
                    @endif

                    {{-- Alasan Ditolak --}}
                    @if($fundRequest->status === 'rejected')
                    <hr>
                    <h6 class="text-danger">Alasan Penolakan:</h6>
                    <div class="alert alert-danger">
                        {{ $fundRequest->rejection_reason ?? $fundRequest->director_notes ?? '-' }}
                    </div>
                    @endif

                    {{-- Link Expense --}}
                    @if($fundRequest->expense)
                    <hr>
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle"></i>
                        <strong>Tercatat Sebagai Pengeluaran Proyek</strong><br>
                        Expense ID:
                        <a href="{{ route('admin.expenses.show', $fundRequest->expense) }}">
                            #{{ $fundRequest->expense->id }}
                        </a>
                        | Tanggal: {{ $fundRequest->expense->expense_date->format('d F Y') }}
                        | Jumlah: Rp {{ number_format($fundRequest->expense->amount, 0, ',', '.') }}
                    </div>
                    @endif

                </div>
                <div class="card-footer">
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="{{ route('admin.fund-requests.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                        <div class="d-flex gap-2">

                            {{-- PENDING: approve langsung atau forward --}}
                            @if($fundRequest->status === 'pending')
                                @if($fundRequest->needsDirectorApproval())
                                    <button type="button" class="btn btn-primary"
                                            data-bs-toggle="modal" data-bs-target="#forwardModal">
                                        <i class="bi bi-arrow-up-circle"></i> Teruskan ke Direktur
                                    </button>
                                @else
                                    <button type="button" class="btn btn-success"
                                            data-bs-toggle="modal" data-bs-target="#approveModal">
                                        <i class="bi bi-check-circle"></i> Setujui
                                    </button>
                                    <button type="button" class="btn btn-primary"
                                            data-bs-toggle="modal" data-bs-target="#forwardModal">
                                        <i class="bi bi-arrow-up-circle"></i> Forward Direktur
                                    </button>
                                @endif
                                <button type="button" class="btn btn-danger"
                                        data-bs-toggle="modal" data-bs-target="#rejectModal">
                                    <i class="bi bi-x-circle"></i> Tolak
                                </button>

                            {{-- DIREKTUR ACC: proses transfer --}}
                            @elseif($fundRequest->status === 'director_approved')
                                <button type="button" class="btn btn-success"
                                        data-bs-toggle="modal" data-bs-target="#approveModal">
                                    <i class="bi bi-cash-coin"></i>
                                    {{ $fundRequest->director_transfer_proof ? 'Teruskan & Approve' : 'Proses Transfer' }}
                                </button>

                            {{-- WAITING PROOF: konfirmasi bukti --}}
                            @elseif($fundRequest->status === 'waiting_proof')
                                @if($fundRequest->proof_file)
                                    <form action="{{ route('admin.fund-requests.confirm-proof', $fundRequest) }}"
                                          method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-success"
                                                onclick="return confirm('Konfirmasi bukti dari mandor dan tandai SELESAI?')">
                                            <i class="bi bi-patch-check"></i> Konfirmasi Bukti & Selesai
                                        </button>
                                    </form>
                                @endif
                                {{-- Upload Form TTD jika upah --}}
                                @if($fundRequest->isSalaryCategory() && !$fundRequest->salary_form_uploaded_at)
                                    <button type="button" class="btn btn-warning"
                                            data-bs-toggle="modal" data-bs-target="#salaryFormModal">
                                        <i class="bi bi-file-earmark-arrow-up"></i> Upload Form TTD
                                    </button>
                                @endif

                            {{-- APPROVED: upload form TTD jika upah --}}
                            @elseif($fundRequest->status === 'approved')
                                @if($fundRequest->isSalaryCategory() && !$fundRequest->salary_form_uploaded_at)
                                    <button type="button" class="btn btn-warning"
                                            data-bs-toggle="modal" data-bs-target="#salaryFormModal">
                                        <i class="bi bi-file-earmark-arrow-up"></i> Upload Form TTD
                                    </button>
                                @endif
                            @endif

                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Timeline --}}
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <h6 class="mb-0"><i class="bi bi-clock-history"></i> Timeline Proses</h6>
                </div>
                <div class="card-body">
                    <div class="timeline">

                        {{-- Dibuat --}}
                        <div class="timeline-item">
                            <div class="timeline-marker bg-primary"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Pengajuan Dibuat</h6>
                                <small class="text-muted">{{ $fundRequest->created_at->format('d M Y, H:i') }}</small><br>
                                <small>Oleh: {{ $fundRequest->requester->name }}</small>
                            </div>
                        </div>

                        {{-- Pending --}}
                        @if($fundRequest->status === 'pending')
                        <div class="timeline-item">
                            <div class="timeline-marker bg-warning"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Menunggu Review Admin</h6>
                                <small class="text-muted">Silakan review pengajuan ini.</small>
                            </div>
                        </div>
                        @endif

                        {{-- Forward ke Direktur --}}
                        @if(in_array($fundRequest->status, ['waiting_director','director_approved','approved','waiting_proof','completed']))
                        <div class="timeline-item">
                            <div class="timeline-marker bg-info"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Diteruskan ke Direktur</h6>
                                <small class="text-muted">Admin meneruskan untuk persetujuan Direktur</small>
                            </div>
                        </div>
                        @endif

                        {{-- Direktur --}}
                        @if($fundRequest->status === 'waiting_director')
                        <div class="timeline-item">
                            <div class="timeline-marker bg-warning"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Menunggu Direktur...</h6>
                                <small class="text-muted">Belum ada keputusan</small>
                            </div>
                        </div>
                        @elseif(in_array($fundRequest->status, ['director_approved','approved','waiting_proof','completed']))
                        <div class="timeline-item">
                            <div class="timeline-marker bg-success"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1 text-success">✓ Direktur ACC</h6>
                                @if($fundRequest->director_approved_at)
                                <small class="text-muted">{{ $fundRequest->director_approved_at->format('d M Y, H:i') }}</small><br>
                                @endif
                                @if($fundRequest->directorApprover)
                                <small>Oleh: {{ $fundRequest->directorApprover->name }}</small>
                                @endif
                                @if($fundRequest->director_transfer_proof)
                                <br><small class="text-info"><i class="bi bi-bank"></i> Bukti TF dari Direktur</small>
                                @endif
                            </div>
                        </div>
                        @endif

                        {{-- Pending transfer --}}
                        @if($fundRequest->status === 'director_approved')
                        <div class="timeline-item">
                            <div class="timeline-marker bg-warning"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Menunggu Transfer Admin...</h6>
                                <small class="text-muted">Silakan proses transfer.</small>
                            </div>
                        </div>
                        @endif

                        {{-- Approved / Transfer --}}
                        @if(in_array($fundRequest->status, ['approved','waiting_proof','completed']))
                        <div class="timeline-item">
                            <div class="timeline-marker bg-success"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1 text-success">✓ Dana Ditransfer</h6>
                                @if($fundRequest->transfer_date)
                                <small class="text-muted">{{ $fundRequest->transfer_date->format('d M Y') }}</small><br>
                                @endif
                                @if($fundRequest->approver)
                                <small>Oleh: {{ $fundRequest->approver->name }}</small>
                                @endif
                            </div>
                        </div>

                        {{-- Expense --}}
                        @if($fundRequest->expense)
                        <div class="timeline-item">
                            <div class="timeline-marker bg-info"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Tercatat sebagai Expense</h6>
                                <small class="text-muted">
                                    <a href="{{ route('admin.expenses.show', $fundRequest->expense) }}">
                                        #{{ $fundRequest->expense_id }}
                                    </a>
                                </small>
                            </div>
                        </div>
                        @endif
                        @endif

                        {{-- Waiting Proof --}}
                        @if($fundRequest->status === 'waiting_proof')
                        <div class="timeline-item">
                            <div class="timeline-marker {{ $fundRequest->proof_file ? 'bg-success' : 'bg-warning' }}"></div>
                            <div class="timeline-content">
                                @if($fundRequest->proof_file)
                                <h6 class="mb-1 text-success">✓ Bukti Diterima</h6>
                                @if($fundRequest->proof_uploaded_at)
                                <small class="text-muted">{{ $fundRequest->proof_uploaded_at->format('d M Y, H:i') }}</small>
                                @endif
                                @else
                                <h6 class="mb-1">Menunggu Bukti Mandor...</h6>
                                <small class="text-muted">Mandor belum upload nota</small>
                                @endif
                            </div>
                        </div>
                        @endif

                        {{-- Completed --}}
                        @if($fundRequest->status === 'completed')
                        <div class="timeline-item">
                            <div class="timeline-marker bg-success"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1 text-success">✓ Bukti Dikonfirmasi</h6>
                                @if($fundRequest->proof_uploaded_at)
                                <small class="text-muted">{{ $fundRequest->proof_uploaded_at->format('d M Y, H:i') }}</small>
                                @endif
                            </div>
                        </div>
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
                                <small class="text-muted">{{ $fundRequest->approved_at->format('d M Y, H:i') }}</small><br>
                                @endif
                                @if($fundRequest->approver)
                                <small>Oleh: {{ $fundRequest->approver->name }}</small>
                                @endif
                            </div>
                        </div>
                        @endif

                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- ===== MODAL APPROVE ===== --}}
@if(in_array($fundRequest->status, ['pending', 'director_approved']))
<div class="modal fade" id="approveModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('admin.fund-requests.approve', $fundRequest) }}"
                  method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">
                        <i class="bi bi-check-circle"></i>
                        {{ $fundRequest->status === 'director_approved' ? 'Proses Transfer — Direktur Sudah ACC' : 'Setujui Pengajuan Dana' }}
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info mb-3">
                        <table class="table table-sm table-borderless mb-0">
                            <tr>
                                <td width="30%"><strong>Pengaju:</strong></td>
                                <td>{{ $fundRequest->requester->name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Jumlah:</strong></td>
                                <td><h5 class="text-success mb-0">Rp {{ number_format($fundRequest->amount, 0, ',', '.') }}</h5></td>
                            </tr>
                            <tr>
                                <td><strong>Proyek:</strong></td>
                                <td>{{ $fundRequest->project->project_name }}</td>
                            </tr>
                            @if($fundRequest->director_notes)
                            <tr>
                                <td><strong>Catatan Direktur:</strong></td>
                                <td class="text-primary">{{ $fundRequest->director_notes }}</td>
                            </tr>
                            @endif
                        </table>
                    </div>

                    {{-- Info bukti dari direktur --}}
                    @if($fundRequest->director_transfer_proof)
                    <div class="alert alert-success mb-3">
                        <i class="bi bi-check-circle-fill"></i>
                        <strong>Direktur sudah upload bukti transfer!</strong><br>
                        <small>Kamu bisa langsung approve tanpa upload ulang.</small>
                        <div class="mt-2">
                            <a href="{{ Storage::url($fundRequest->director_transfer_proof) }}"
                               target="_blank" class="btn btn-sm btn-outline-success">
                                <i class="bi bi-eye"></i> Lihat Bukti TF Direktur
                            </a>
                        </div>
                    </div>
                    @endif

                    <div class="mb-3">
                        <label class="form-label">
                            Upload Bukti Transfer
                            @if(!$fundRequest->director_transfer_proof)
                                <span class="text-danger">*</span>
                            @else
                                <span class="text-muted">(Opsional)</span>
                            @endif
                        </label>
                        <input type="file" name="transfer_proof" class="form-control"
                               accept=".jpg,.jpeg,.png,.pdf"
                               {{ $fundRequest->director_transfer_proof ? '' : 'required' }}>
                        <small class="text-muted">Format: JPG, PNG, PDF | Max: 2MB</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tanggal Transfer <span class="text-danger">*</span></label>
                        <input type="date" name="transfer_date" class="form-control"
                               value="{{ $fundRequest->director_transfer_date
                                   ? $fundRequest->director_transfer_date->format('Y-m-d')
                                   : date('Y-m-d') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">No Rekening Tujuan (Opsional)</label>
                        <input type="text" name="bank_account" class="form-control"
                               placeholder="Contoh: BCA 1234567890">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Catatan untuk Mandor (Opsional)</label>
                        <textarea name="admin_notes" class="form-control" rows="2"
                                  placeholder="Catatan ini akan dikirim ke WA mandor..."></textarea>
                    </div>

                    <hr>

                    <div class="mb-2">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox"
                                   name="requires_proof" value="1"
                                   id="rp_show"
                                   onchange="document.getElementById('pnDiv_show').style.display = this.checked ? 'block' : 'none'">
                            <label class="form-check-label fw-bold text-warning" for="rp_show">
                                ⚠️ Mandor wajib upload bukti nota/kwitansi setelah terima dana
                            </label>
                        </div>
                    </div>
                    <div id="pnDiv_show" style="display:none" class="ms-4 mb-3">
                        <label class="form-label">Instruksi untuk Mandor</label>
                        <textarea name="admin_note_to_field" class="form-control" rows="2"
                                  placeholder="Contoh: Upload nota pembelian setelah belanja"></textarea>
                    </div>

                    <div class="alert alert-warning mb-0">
                        <i class="bi bi-info-circle"></i>
                        Setelah disetujui, pengajuan otomatis tercatat sebagai pengeluaran proyek.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle"></i>
                        {{ $fundRequest->director_transfer_proof ? 'Teruskan & Approve' : 'Setujui & Transfer' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

{{-- ===== MODAL REJECT ===== --}}
@if(in_array($fundRequest->status, ['pending', 'waiting_director']))
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.fund-requests.reject', $fundRequest) }}" method="POST">
                @csrf
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">
                        <i class="bi bi-x-circle"></i> Tolak Pengajuan Dana
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger">
                        <strong>{{ $fundRequest->requester->name }}</strong><br>
                        Rp {{ number_format($fundRequest->amount, 0, ',', '.') }}<br>
                        {{ $fundRequest->project->project_name }}
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                        <textarea name="rejection_reason" class="form-control" rows="4"
                                  placeholder="Jelaskan alasan penolakan..." required></textarea>
                        <small class="text-muted">Alasan ini akan dikirim ke WA mandor</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-x-circle"></i> Tolak Pengajuan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

{{-- ===== MODAL FORWARD DIREKTUR ===== --}}
@if($fundRequest->status === 'pending')
<div class="modal fade" id="forwardModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.fund-requests.forward-director', $fundRequest) }}" method="POST">
                @csrf
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">
                        <i class="bi bi-arrow-up-circle"></i> Teruskan ke Direktur
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-primary">
                        <strong>{{ $fundRequest->requester->name }}</strong><br>
                        Rp {{ number_format($fundRequest->amount, 0, ',', '.') }}<br>
                        <em>{{ $fundRequest->description }}</em>
                        @if($fundRequest->needsDirectorApproval())
                        <hr class="my-2">
                        <small class="text-danger fw-bold">
                            ⚠️ {{ $fundRequest->amount > 500000 ? 'Nominal >Rp500.000' : '' }}
                            {{ $fundRequest->isSalaryCategory() ? '| Kategori Upah/Gaji' : '' }}
                            — Wajib persetujuan Direktur
                        </small>
                        @endif
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Catatan untuk Direktur (Opsional)</label>
                        <textarea name="admin_notes" class="form-control" rows="3"
                                  placeholder="Tambahkan catatan jika perlu..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-send"></i> Teruskan ke Direktur
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

{{-- ===== MODAL KIRIM FORM TTD ===== --}}
@if($fundRequest->isSalaryCategory() && in_array($fundRequest->status, ['approved', 'waiting_proof']))
<div class="modal fade" id="salaryFormModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.fund-requests.upload-salary-form', $fundRequest) }}"
                  method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title">
                        <i class="bi bi-send"></i> Kirim Form TTD ke Mandor
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i>
                        <strong>Form TTD otomatis dibuat sistem</strong> dengan data pengajuan ini.
                        Mandor bisa langsung download, print, dan minta TTD pekerja.
                    </div>

                    <div class="alert alert-light">
                        <strong>Pengaju:</strong> {{ $fundRequest->requester->name }}<br>
                        <strong>Upah:</strong> Rp {{ number_format($fundRequest->amount, 0, ',', '.') }}<br>
                        <strong>Keperluan:</strong> {{ $fundRequest->description }}
                    </div>

                    <hr>

                    <h6 class="text-muted">
                        <i class="bi bi-cloud-upload"></i> Upload Form Kustom <small>(Opsional)</small>
                    </h6>
                    <p class="text-muted small">
                        Jika ingin mengganti form auto-generate dengan file kustom
                        (misal sudah ditandatangani direktur dulu), upload di bawah.
                        <strong>Kosongkan</strong> jika ingin pakai form default.
                    </p>
                    <input type="file" name="custom_form" class="form-control"
                           accept=".pdf,.jpg,.jpeg,.png">
                    <small class="text-muted">Format: PDF, JPG, PNG | Max: 5MB</small>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning text-dark">
                        <i class="bi bi-send"></i> Kirim ke Mandor
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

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
</style>

@endsection