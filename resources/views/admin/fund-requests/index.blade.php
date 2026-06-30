@extends('layouts.admin')

@section('title', 'Pengajuan Dana')
@section('page-title', 'Manajemen Pengajuan Dana')

@section('content')
<div class="container-fluid">

    {{-- Summary Cards --}}
    <div class="row mb-4">
        <div class="col-md-2">
            <div class="card stat-card warning">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Pending</h6>
                        <h2 class="mb-0 text-warning">{{ $summary['pending'] }}</h2>
                    </div>
                    <i class="bi bi-hourglass-split text-warning" style="font-size:2.5rem;opacity:.3"></i>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Tunggu Direktur</h6>
                    <h2 class="mb-0 text-primary">{{ $summary['waiting_director'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Direktur ACC</h6>
                    <h2 class="mb-0 text-info">{{ $summary['director_approved'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card stat-card success">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Approved</h6>
                        <h2 class="mb-0 text-success">{{ $summary['approved'] }}</h2>
                    </div>
                    <i class="bi bi-check-circle text-success" style="font-size:2.5rem;opacity:.3"></i>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Tunggu Bukti</h6>
                    <h2 class="mb-0" style="color:#fd7e14">{{ $summary['waiting_proof'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Selesai</h6>
                    <h2 class="mb-0 text-success">{{ $summary['completed'] }}</h2>
                </div>
            </div>
        </div>
    </div>

    {{-- Alerts --}}
    @if($summary['pending'] > 0)
    <div class="alert alert-warning alert-dismissible fade show">
        <i class="bi bi-exclamation-triangle"></i>
        <strong>{{ $summary['pending'] }} pengajuan</strong> menunggu review.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if($summary['waiting_director'] > 0)
    <div class="alert alert-primary alert-dismissible fade show">
        <i class="bi bi-arrow-up-circle"></i>
        <strong>{{ $summary['waiting_director'] }} pengajuan</strong> menunggu persetujuan Direktur.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if($summary['director_approved'] > 0)
    <div class="alert alert-info alert-dismissible fade show">
        <i class="bi bi-cash-coin"></i>
        <strong>{{ $summary['director_approved'] }} pengajuan</strong> sudah di-ACC Direktur — silakan proses transfer.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if($summary['waiting_proof'] > 0)
    <div class="alert alert-dismissible fade show" style="background:#fff3e0;border-color:#fd7e14;color:#e65100">
        <i class="bi bi-upload"></i>
        <strong>{{ $summary['waiting_proof'] }} pengajuan</strong> menunggu upload bukti dari mandor.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- Generate Report --}}
    <div class="card mb-3">
        <div class="card-body">
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#generateReportModal">
                <i class="bi bi-file-pdf"></i> Generate Laporan PDF
            </button>
        </div>
    </div>

    {{-- Search & Filter --}}
    <div class="card mb-3">
        <div class="card-body">
            <form action="{{ route('admin.fund-requests.index') }}" method="GET" class="row g-2">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                        <input type="text" class="form-control" name="search"
                               value="{{ request('search') }}"
                               placeholder="Cari nama, proyek, deskripsi...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select class="form-select" name="project_id">
                        <option value="">Semua Proyek</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}"
                                {{ request('project_id') == $project->id ? 'selected' : '' }}>
                                {{ $project->project_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select class="form-select" name="status">
                        <option value="all">Semua Status</option>
                        <option value="pending"           {{ request('status') == 'pending'           ? 'selected' : '' }}>Pending</option>
                        <option value="waiting_director"  {{ request('status') == 'waiting_director'  ? 'selected' : '' }}>Tunggu Direktur</option>
                        <option value="director_approved" {{ request('status') == 'director_approved' ? 'selected' : '' }}>Direktur ACC</option>
                        <option value="approved"          {{ request('status') == 'approved'          ? 'selected' : '' }}>Approved</option>
                        <option value="waiting_proof"     {{ request('status') == 'waiting_proof'     ? 'selected' : '' }}>Tunggu Bukti</option>
                        <option value="completed"         {{ request('status') == 'completed'         ? 'selected' : '' }}>Selesai</option>
                        <option value="rejected"          {{ request('status') == 'rejected'          ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i> Cari
                    </button>
                    @if(request('search') || request('project_id') || request('status'))
                    <a href="{{ route('admin.fund-requests.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i>
                    </a>
                    @endif
                </div>
            </form>
            @if(request('search') || request('project_id') || request('status'))
            <div class="mt-2">
                <small class="text-muted">
                    Menampilkan {{ $fundRequests->total() }} hasil
                    @if(request('search')) untuk "<strong>{{ request('search') }}</strong>" @endif
                    @if(request('project_id')) | Proyek: <strong>{{ $projects->find(request('project_id'))?->project_name }}</strong> @endif
                    @if(request('status') && request('status') !== 'all') | Status: <strong>{{ request('status') }}</strong> @endif
                </small>
            </div>
            @endif
        </div>
    </div>

    {{-- Tabel --}}
    <div class="card">
        <div class="card-body">
            <h5 class="card-title mb-3">Semua Pengajuan Dana</h5>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Tanggal</th>
                            <th>Pengaju</th>
                            <th>Proyek</th>
                            <th>Kategori</th>
                            <th class="text-end">Jumlah</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($fundRequests as $fundRequest)
                        <tr>
                            <td><strong>#{{ $fundRequest->id }}</strong></td>
                            <td>{{ $fundRequest->request_date->format('d/m/Y') }}</td>
                            <td>
                                {{ $fundRequest->requester->name }}<br>
                                <small class="text-muted">{{ ucfirst($fundRequest->requester->role) }}</small>
                            </td>
                            <td>
                                <strong>{{ \Illuminate\Support\Str::limit($fundRequest->project->project_name, 25) }}</strong><br>
                                <small class="text-muted">{{ $fundRequest->project->project_code }}</small>
                            </td>
                            <td>
                                <span class="badge bg-info">{{ $fundRequest->category->category_name }}</span>
                                @if($fundRequest->isSalaryCategory())
                                    <br><span class="badge bg-warning text-dark mt-1">💰 Upah</span>
                                @endif
                                @if($fundRequest->amount > 500000)
                                    <br><span class="badge bg-danger mt-1">⚠️ >500rb</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <strong>Rp {{ number_format($fundRequest->amount, 0, ',', '.') }}</strong>
                            </td>
                            <td class="text-center">
                                {!! $fundRequest->status_badge !!}
                                @if($fundRequest->director_transfer_proof)
                                    <br><small class="text-info"><i class="bi bi-bank"></i> TF Direktur</small>
                                @endif
                                @if($fundRequest->status === 'waiting_proof' && $fundRequest->proof_file)
                                    <br><small class="text-success"><i class="bi bi-paperclip"></i> Bukti masuk</small>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.fund-requests.show', $fundRequest) }}"
                                   class="btn btn-sm btn-info mb-1" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>

                                {{-- PENDING --}}
                                @if($fundRequest->status === 'pending')
                                    @if($fundRequest->needsDirectorApproval())
                                        <button type="button" class="btn btn-sm btn-primary mb-1"
                                                data-bs-toggle="modal"
                                                data-bs-target="#forwardModal{{ $fundRequest->id }}"
                                                title="Wajib teruskan ke Direktur">
                                            <i class="bi bi-arrow-up-circle"></i>
                                        </button>
                                    @else
                                        <button type="button" class="btn btn-sm btn-success mb-1"
                                                data-bs-toggle="modal"
                                                data-bs-target="#approveModal{{ $fundRequest->id }}"
                                                title="Setujui langsung">
                                            <i class="bi bi-check-circle"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-primary mb-1"
                                                data-bs-toggle="modal"
                                                data-bs-target="#forwardModal{{ $fundRequest->id }}"
                                                title="Teruskan ke Direktur">
                                            <i class="bi bi-arrow-up-circle"></i>
                                        </button>
                                    @endif
                                    <button type="button" class="btn btn-sm btn-danger mb-1"
                                            data-bs-toggle="modal"
                                            data-bs-target="#rejectModal{{ $fundRequest->id }}"
                                            title="Tolak">
                                        <i class="bi bi-x-circle"></i>
                                    </button>

                                {{-- DIREKTUR ACC --}}
                                @elseif($fundRequest->status === 'director_approved')
                                    <button type="button" class="btn btn-sm btn-success mb-1"
                                            data-bs-toggle="modal"
                                            data-bs-target="#approveModal{{ $fundRequest->id }}"
                                            title="Proses Transfer">
                                        <i class="bi bi-cash-coin"></i>
                                        {{ $fundRequest->director_transfer_proof ? 'Teruskan' : 'Transfer' }}
                                    </button>

                                {{-- APPROVED: kirim form TTD jika upah --}}
                                @elseif($fundRequest->status === 'approved')
                                    @if($fundRequest->isSalaryCategory() && !$fundRequest->salary_form_uploaded_at)
                                        <button type="button" class="btn btn-sm btn-warning mb-1"
                                                data-bs-toggle="modal"
                                                data-bs-target="#salaryFormModal{{ $fundRequest->id }}"
                                                title="Kirim Form TTD ke Mandor">
                                            <i class="bi bi-send"></i> TTD
                                        </button>
                                    @endif

                                {{-- WAITING PROOF --}}
                                @elseif($fundRequest->status === 'waiting_proof')
                                    @if($fundRequest->proof_file)
                                        <form action="{{ route('admin.fund-requests.confirm-proof', $fundRequest) }}"
                                              method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success mb-1"
                                                    onclick="return confirm('Konfirmasi bukti dari mandor dan tandai SELESAI?')">
                                                <i class="bi bi-patch-check"></i> Konfirmasi
                                            </button>
                                        </form>
                                    @else
                                        <span class="badge bg-warning text-dark d-block mb-1">
                                            <i class="bi bi-clock"></i> Menunggu
                                        </span>
                                        @if($fundRequest->isSalaryCategory() && !$fundRequest->salary_form_uploaded_at)
                                            <button type="button" class="btn btn-sm btn-warning mb-1"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#salaryFormModal{{ $fundRequest->id }}"
                                                    title="Kirim Form TTD ke Mandor">
                                                <i class="bi bi-send"></i> TTD
                                            </button>
                                        @endif
                                    @endif
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Belum ada pengajuan dana.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $fundRequests->links() }}
            </div>
        </div>
    </div>

</div>

{{-- =================================================================== --}}
{{-- SEMUA MODAL DI LUAR TABEL (fix berkedip karena .table-responsive)  --}}
{{-- =================================================================== --}}
@foreach($fundRequests as $fundRequest)

    {{-- ===== MODAL APPROVE ===== --}}
    @if(in_array($fundRequest->status, ['pending', 'director_approved']))
    <div class="modal fade" id="approveModal{{ $fundRequest->id }}" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form action="{{ route('admin.fund-requests.approve', $fundRequest) }}"
                      method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title">
                            <i class="bi bi-check-circle"></i>
                            @if($fundRequest->status === 'director_approved')
                                Proses Transfer — Direktur Sudah ACC
                            @else
                                Setujui Pengajuan Dana
                            @endif
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-info mb-3">
                            <table class="table table-sm table-borderless mb-0">
                                <tr>
                                    <td width="30%"><strong>Pengaju:</strong></td>
                                    <td>{{ $fundRequest->requester->name }} ({{ ucfirst($fundRequest->requester->role) }})</td>
                                </tr>
                                <tr>
                                    <td><strong>Proyek:</strong></td>
                                    <td>{{ $fundRequest->project->project_name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Kategori:</strong></td>
                                    <td>{{ $fundRequest->category->category_name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Jumlah:</strong></td>
                                    <td><h5 class="text-success mb-0">Rp {{ number_format($fundRequest->amount, 0, ',', '.') }}</h5></td>
                                </tr>
                                <tr>
                                    <td><strong>Keperluan:</strong></td>
                                    <td>{{ \Illuminate\Support\Str::limit($fundRequest->description, 80) }}</td>
                                </tr>
                                @if($fundRequest->director_notes)
                                <tr>
                                    <td><strong>Catatan Direktur:</strong></td>
                                    <td class="text-primary">{{ $fundRequest->director_notes }}</td>
                                </tr>
                                @endif
                            </table>
                        </div>

                        @if($fundRequest->director_transfer_proof)
                        <div class="alert alert-success mb-3">
                            <i class="bi bi-check-circle-fill"></i>
                            <strong>Direktur sudah upload bukti transfer!</strong><br>
                            <small>Kamu bisa langsung approve tanpa upload ulang, atau upload bukti baru jika berbeda.</small>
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
                                    <span class="text-muted">(Opsional — sudah ada dari Direktur)</span>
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
                                       : date('Y-m-d') }}"
                                   required>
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
                                       id="rp{{ $fundRequest->id }}"
                                       onchange="togglePN{{ $fundRequest->id }}(this)">
                                <label class="form-check-label fw-bold text-warning"
                                       for="rp{{ $fundRequest->id }}">
                                    ⚠️ Mandor wajib upload bukti nota/kwitansi setelah terima dana
                                </label>
                            </div>
                        </div>

                        <div id="pnDiv{{ $fundRequest->id }}" style="display:none" class="ms-4 mb-3">
                            <label class="form-label">Instruksi untuk Mandor</label>
                            <textarea name="admin_note_to_field" class="form-control" rows="2"
                                      placeholder="Contoh: Upload nota pembelian setelah belanja"></textarea>
                            <small class="text-muted">Instruksi ini akan dikirim ke WA mandor</small>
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
    <div class="modal fade" id="rejectModal{{ $fundRequest->id }}" tabindex="-1">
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
                            <table class="table table-sm table-borderless mb-0">
                                <tr>
                                    <td width="30%"><strong>Pengaju:</strong></td>
                                    <td>{{ $fundRequest->requester->name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Jumlah:</strong></td>
                                    <td>Rp {{ number_format($fundRequest->amount, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Proyek:</strong></td>
                                    <td>{{ $fundRequest->project->project_name }}</td>
                                </tr>
                            </table>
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
    <div class="modal fade" id="forwardModal{{ $fundRequest->id }}" tabindex="-1">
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

    {{-- ===== MODAL KIRIM FORM TTD (auto/kustom) ===== --}}
    @if($fundRequest->isSalaryCategory() && in_array($fundRequest->status, ['approved', 'waiting_proof']))
    <div class="modal fade" id="salaryFormModal{{ $fundRequest->id }}" tabindex="-1">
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

@endforeach

{{-- Modal Generate Report --}}
<div class="modal fade" id="generateReportModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.fund-requests.generate-report') }}" method="POST" target="_blank">
                @csrf
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">
                        <i class="bi bi-file-pdf"></i> Generate Laporan Pengajuan Dana
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                        <input type="date" name="start_date" class="form-control" value="{{ date('Y-m-01') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal Akhir <span class="text-danger">*</span></label>
                        <input type="date" name="end_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="all">Semua Status</option>
                            <option value="pending">Pending</option>
                            <option value="waiting_director">Menunggu Direktur</option>
                            <option value="director_approved">Direktur ACC</option>
                            <option value="approved">Approved</option>
                            <option value="waiting_proof">Menunggu Bukti</option>
                            <option value="completed">Selesai</option>
                            <option value="rejected">Rejected</option>
                        </select>
                    </div>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> Laporan didownload dalam format PDF.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-download"></i> Generate PDF
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.stat-card { border-left: 4px solid; padding: 20px; }
.stat-card.warning { border-left-color: #ffc107; }
.stat-card.success { border-left-color: #198754; }
</style>

@push('scripts')
<script>
@foreach($fundRequests as $fr)
function togglePN{{ $fr->id }}(checkbox) {
    document.getElementById('pnDiv{{ $fr->id }}').style.display =
        checkbox.checked ? 'block' : 'none';
}
@endforeach
</script>
@endpush

@endsection