@extends('layouts.direktur')

@section('title', 'Pengajuan Dana')
@section('page-title', 'Pengajuan Dana')

@section('content')
<div class="container-fluid">

    {{-- Summary Cards --}}
    <div class="row mb-4">
        <div class="col-md-2">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted mb-1">Pending</h6>
                    <h3 class="text-warning mb-0">{{ $summary['pending'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card border-primary">
                <div class="card-body">
                    <h6 class="text-muted mb-1">Tunggu Direktur</h6>
                    <h3 class="text-primary mb-0">{{ $summary['waiting_director'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted mb-1">Direktur ACC</h6>
                    <h3 class="text-info mb-0">{{ $summary['director_approved'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted mb-1">Approved</h6>
                    <h3 class="text-success mb-0">{{ $summary['approved'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted mb-1">Tunggu Bukti</h6>
                    <h3 class="mb-0" style="color:#fd7e14">{{ $summary['waiting_proof'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted mb-1">Selesai</h6>
                    <h3 class="text-success mb-0">{{ $summary['completed'] }}</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Alert waiting_director --}}
    @if($summary['waiting_director'] > 0)
    <div class="alert alert-primary alert-dismissible fade show">
        <i class="bi bi-exclamation-circle"></i>
        <strong>{{ $summary['waiting_director'] }} pengajuan</strong> menunggu persetujuan Anda.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- Search & Filter --}}
    <div class="card mb-3">
        <div class="card-body">
            <form action="{{ route('direktur.fund-requests.index') }}" method="GET" class="row g-2">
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
                        <option value="waiting_director" {{ request('status') == 'waiting_director' ? 'selected' : '' }}>Tunggu Direktur</option>
                        <option value="director_approved"{{ request('status') == 'director_approved'? 'selected' : '' }}>Direktur ACC</option>
                        <option value="approved"         {{ request('status') == 'approved'         ? 'selected' : '' }}>Approved</option>
                        <option value="waiting_proof"    {{ request('status') == 'waiting_proof'    ? 'selected' : '' }}>Tunggu Bukti</option>
                        <option value="completed"        {{ request('status') == 'completed'        ? 'selected' : '' }}>Selesai</option>
                        <option value="rejected"         {{ request('status') == 'rejected'         ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i> Cari
                    </button>
                    @if(request('search') || request('project_id') || request('status'))
                    <a href="{{ route('direktur.fund-requests.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i>
                    </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel --}}
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="card-title mb-0">Semua Pengajuan Dana</h5>
                <span class="badge bg-secondary">View + Approval</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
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
                        @forelse($fundRequests as $fr)
                        <tr class="{{ $fr->status === 'waiting_director' ? 'table-primary' : '' }}">
                            <td>{{ $fr->request_date->format('d/m/Y') }}</td>
                            <td>
                                {{ $fr->requester->name }}<br>
                                <small class="text-muted">{{ ucfirst($fr->requester->role) }}</small>
                            </td>
                            <td>{{ \Illuminate\Support\Str::limit($fr->project->project_name, 25) }}</td>
                            <td>
                                <span class="badge bg-info">{{ $fr->category->category_name }}</span>
                                @if($fr->isSalaryCategory())
                                    <br><span class="badge bg-warning text-dark mt-1">💰 Upah</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <strong>Rp {{ number_format($fr->amount, 0, ',', '.') }}</strong>
                                @if($fr->amount > 500000)
                                    <br><small class="text-danger">⚠️ >500rb</small>
                                @endif
                            </td>
                            <td class="text-center">{!! $fr->status_badge !!}</td>
                            <td class="text-center">
                                <a href="{{ route('direktur.fund-requests.show', $fr) }}"
                                   class="btn btn-sm btn-info mb-1">
                                    <i class="bi bi-eye"></i>
                                </a>
                                {{-- Tombol approve/reject hanya untuk waiting_director --}}
                                @if($fr->status === 'waiting_director')
                                    <button type="button" class="btn btn-sm btn-success mb-1"
                                            data-bs-toggle="modal"
                                            data-bs-target="#approveModal{{ $fr->id }}"
                                            title="Setujui">
                                        <i class="bi bi-check-circle"></i> ACC
                                    </button>
                                    <button type="button" class="btn btn-sm btn-danger mb-1"
                                            data-bs-toggle="modal"
                                            data-bs-target="#rejectModal{{ $fr->id }}"
                                            title="Tolak">
                                        <i class="bi bi-x-circle"></i>
                                    </button>
                                @endif
                            </td>
                        </tr>

                        {{-- Modal Approve Direktur --}}
                        @if($fr->status === 'waiting_director')
                        <div class="modal fade" id="approveModal{{ $fr->id }}" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <form action="{{ route('direktur.fund-requests.approve', $fr) }}" method="POST"enctype="multipart/form-data">
                                        @csrf
                                        <div class="modal-header bg-success text-white">
                                            <h5 class="modal-title">
                                                <i class="bi bi-check-circle"></i> Setujui Pengajuan Dana
                                            </h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="alert alert-info">
                                                <table class="table table-sm table-borderless mb-0">
                                                    <tr>
                                                        <td width="35%"><strong>Pengaju:</strong></td>
                                                        <td>{{ $fr->requester->name }} ({{ ucfirst($fr->requester->role) }})</td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Proyek:</strong></td>
                                                        <td>{{ $fr->project->project_name }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Kategori:</strong></td>
                                                        <td>{{ $fr->category->category_name }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Jumlah:</strong></td>
                                                        <td><h5 class="text-success mb-0">Rp {{ number_format($fr->amount, 0, ',', '.') }}</h5></td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Keperluan:</strong></td>
                                                        <td>{{ $fr->description }}</td>
                                                    </tr>
                                                    @if($fr->notes)
                                                    <tr>
                                                        <td><strong>Catatan Admin:</strong></td>
                                                        <td>{{ $fr->notes }}</td>
                                                    </tr>
                                                    @endif
                                                </table>
                                            </div>

                                            {{-- File nota dari mandor --}}
                                            @if($fr->receipt_path)
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">File/Nota dari Mandor:</label>
                                                <div>
                                                    <a href="{{ Storage::url($fr->receipt_path) }}"
                                                       target="_blank" class="btn btn-sm btn-outline-primary">
                                                        <i class="bi bi-paperclip"></i> Lihat File
                                                    </a>
                                                </div>
                                            </div>
                                            @endif

                                            <div class="mb-3">
                                                <label class="form-label">Catatan Persetujuan (Opsional)</label>
                                                <textarea name="director_notes" class="form-control" rows="3"
                                                          placeholder="Catatan untuk admin..."></textarea>
                                                <small class="text-muted">Catatan ini akan dikirim ke admin via WA</small>
                                            </div>

                                            {{-- Opsional: Direktur upload bukti TF --}}
<hr>
<div class="alert alert-info mb-3">
    <i class="bi bi-info-circle"></i>
    <strong>Opsional:</strong> Jika Anda sudah melakukan transfer, upload buktinya sekarang.
    Admin akan langsung meneruskan ke mandor.
</div>

<div class="mb-3">
    <label class="form-label">Upload Bukti Transfer (Opsional)</label>
    <input type="file" name="director_transfer_proof" class="form-control"
           accept=".jpg,.jpeg,.png,.pdf">
    <small class="text-muted">Format: JPG, PNG, PDF | Max: 2MB</small>
</div>

<div class="mb-3" id="dirTFDate{{ $fr->id }}" style="display:none">
    <label class="form-label">Tanggal Transfer</label>
    <input type="date" name="director_transfer_date" class="form-control"
           value="{{ date('Y-m-d') }}">
</div>

                                            <div class="alert alert-success mb-0">
                                                <i class="bi bi-info-circle"></i>
                                                Setelah disetujui, admin akan memproses transfer dana.
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-success">
                                                <i class="bi bi-check-circle"></i> Setujui
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        {{-- Modal Reject Direktur --}}
                        <div class="modal fade" id="rejectModal{{ $fr->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="{{ route('direktur.fund-requests.reject', $fr) }}" method="POST">
                                        @csrf
                                        <div class="modal-header bg-danger text-white">
                                            <h5 class="modal-title">
                                                <i class="bi bi-x-circle"></i> Tolak Pengajuan Dana
                                            </h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="alert alert-danger">
                                                <strong>{{ $fr->requester->name }}</strong><br>
                                                Rp {{ number_format($fr->amount, 0, ',', '.') }}<br>
                                                {{ $fr->project->project_name }}
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                                                <textarea name="director_notes" class="form-control" rows="4"
                                                          placeholder="Jelaskan alasan penolakan..." required></textarea>
                                                <small class="text-muted">Alasan ini akan dikirim ke admin dan mandor via WA</small>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-danger">
                                                <i class="bi bi-x-circle"></i> Tolak
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endif

                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada pengajuan dana.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $fundRequests->appends(request()->query())->links() }}
            </div>
        </div>
    </div>

</div>
@endsection