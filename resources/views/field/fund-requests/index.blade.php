@extends('layouts.field')

@section('title', 'Pengajuan Dana')
@section('page-title', 'Pengajuan Dana')

@section('content')
<div class="container-fluid">
    
    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted">Total Pengajuan</h6>
                    <h3 class="text-primary">{{ $summary['total'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted">Pending</h6>
                    <h3 class="text-warning">{{ $summary['pending'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted">Approved</h6>
                    <h3 class="text-success">{{ $summary['approved'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted">Rejected</h6>
                    <h3 class="text-danger">{{ $summary['rejected'] }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Button + Search -->
<div class="card mb-3">
    <div class="card-body">
        <form action="{{ route('field.fund-requests.index') }}" method="GET" class="row g-2">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" class="form-control" name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari proyek atau kategori...">
                </div>
            </div>
            <div class="col-md-3">
                <select class="form-select" name="status" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="pending"  {{ request('status') == 'pending'  ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search"></i> Cari
                </button>
                @if(request('search') || request('status'))
                <a href="{{ route('field.fund-requests.index') }}" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Reset
                </a>
                @endif
                <a href="{{ route('field.fund-requests.create') }}" class="btn btn-success ms-auto">
                    <i class="bi bi-plus-circle"></i> Ajukan Dana Baru
                </a>
            </div>
        </form>
    </div>
</div>

    <!-- Fund Requests Table -->
    <div class="card">
        <div class="card-body">
            <h5 class="card-title mb-3">Riwayat Pengajuan Dana</h5>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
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
                            <td>{{ $fundRequest->request_date->format('d/m/Y') }}</td>
                            <td>
                                <strong>{{ \Illuminate\Support\Str::limit($fundRequest->project->project_name, 30) }}</strong>
                                <br>
                                <small class="text-muted">{{ $fundRequest->project->project_code }}</small>
                            </td>
                            <td>
                                <span class="badge bg-info">{{ $fundRequest->category->name }}</span>
                            </td>
                            <td class="text-end">
                                <strong>Rp {{ number_format($fundRequest->amount, 0, ',', '.') }}</strong>
                            </td>
                            <td class="text-center">
                                {!! $fundRequest->status_badge !!}
                            </td>
                            <td class="text-center">
                                <a href="{{ route('field.fund-requests.show', $fundRequest) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                                
                                @if($fundRequest->status === 'pending')
                                <a href="{{ route('field.fund-requests.edit', $fundRequest) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-danger" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#cancelModal{{ $fundRequest->id }}">
                                    <i class="bi bi-x-circle"></i>
                                </button>
                                @endif
                            </td>
                        </tr>

                        <!-- Modal Cancel Confirmation -->
                        @if($fundRequest->status === 'pending')
                        <div class="modal fade" id="cancelModal{{ $fundRequest->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header bg-danger text-white">
                                        <h5 class="modal-title">Batalkan Pengajuan</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p>Apakah Anda yakin ingin membatalkan pengajuan dana ini?</p>
                                        <div class="alert alert-warning">
                                            <strong>Proyek:</strong> {{ $fundRequest->project->project_name }}<br>
                                            <strong>Jumlah:</strong> Rp {{ number_format($fundRequest->amount, 0, ',', '.') }}<br>
                                            <strong>Kategori:</strong> {{ $fundRequest->category->name }}
                                        </div>
                                        <p class="text-muted">
                                            <i class="bi bi-info-circle"></i> 
                                            Pengajuan yang dibatalkan tidak dapat dikembalikan.
                                        </p>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tidak</button>
                                        <form action="{{ route('field.fund-requests.cancel', $fundRequest) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">Ya, Batalkan</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif

                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Belum ada pengajuan dana.
                                <br>
                                <a href="{{ route('field.fund-requests.create') }}" class="btn btn-sm btn-primary mt-2">
                                    <i class="bi bi-plus-circle"></i> Ajukan Dana Baru
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-3">
                {{ $fundRequests->links() }}
            </div>
        </div>
    </div>

</div>
@endsection