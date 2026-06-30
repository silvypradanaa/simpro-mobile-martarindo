@extends('layouts.admin')

@section('title', 'Pengeluaran Proyek')

@section('content')
<div class="row">
    <div class="col-12">
        <h2>Pengeluaran Proyek</h2>
        <p class="text-muted">Kelola pengeluaran dan keuangan proyek</p>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<!-- Summary Cards -->
<div class="row mb-3">
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <h6 class="text-muted mb-2">Pending</h6>
                <h3 class="mb-0 text-warning">Rp {{ number_format($totalPending, 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <h6 class="text-muted mb-2">Approved</h6>
                <h3 class="mb-0 text-success">Rp {{ number_format($totalApproved, 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <h6 class="text-muted mb-2">Rejected</h6>
                <h3 class="mb-0 text-danger">Rp {{ number_format($totalRejected, 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>
</div>

<!-- Filter -->
<div class="card mb-3">
    <div class="card-body">
        <form action="{{ route('admin.expenses.index') }}" method="GET" class="row g-3">
            <div class="col-md-5">
                <label for="project_id" class="form-label">Filter by Proyek</label>
                <select class="form-select" id="project_id" name="project_id" onchange="this.form.submit()">
                    <option value="">Semua Proyek</option>
                    @foreach($projects as $project)
                        <option value="{{ $project->id }}" {{ request('project_id') == $project->id ? 'selected' : '' }}>
                            {{ $project->project_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="status" class="form-label">Filter by Status</label>
                <select class="form-select" id="status" name="status" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">&nbsp;</label>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.expenses.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Reset
                    </a>
                    <a href="{{ route('admin.expenses.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Tambah Pengeluaran
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- List Pengeluaran -->
<div class="card">
    <div class="card-header">
        Daftar Pengeluaran ({{ $expenses->count() }})
    </div>

<!-- Filter & Generate Report -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <h5 class="card-title mb-3">📄 Generate Laporan Pengeluaran</h5>
        <form method="POST" action="{{ route('admin.expenses.generate-expense-report') }}" target="_blank">
            @csrf
            <div class="row align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Pilih Proyek <span class="text-danger">*</span></label>
                    <select name="project_id" class="form-select" required>
                        <option value="">-- Pilih Proyek --</option>
                        @foreach(\App\Models\Project::orderBy('project_name')->get() as $proj)
                            <option value="{{ $proj->id }}">{{ $proj->project_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tanggal Mulai (Opsional)</label>
                    <input type="date" name="start_date" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tanggal Selesai (Opsional)</label>
                    <input type="date" name="end_date" class="form-control">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-danger w-100">
                        <i class="bi bi-file-pdf"></i> Download Laporan
                    </button>
                </div>
            </div>
            <small class="text-muted">*Kosongkan tanggal untuk laporan semua periode</small>
        </form>
    </div>
</div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Proyek</th>
                        <th>Kategori</th>
                        <th>Deskripsi</th>
                        <th>Nominal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($expenses as $expense)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $expense->expense_date->format('d M Y') }}</td>
                        <td>
                            <strong>{{ $expense->project->project_name }}</strong>
                        </td>
                        <td>
                            <span class="badge bg-secondary">{{ $expense->category->category_name }}</span>
                        </td>
                        <td>{{ Str::limit($expense->description, 40) }}</td>
                        <td><strong>Rp {{ number_format($expense->amount, 0, ',', '.') }}</strong></td>
                        <td>
                            @if($expense->approval_status === 'pending')
                                <span class="badge bg-warning">Pending</span>
                            @elseif($expense->approval_status === 'approved')
                                <span class="badge bg-success">Approved</span>
                            @else
                                <span class="badge bg-danger">Rejected</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.expenses.show', $expense) }}" 
                               class="btn btn-sm btn-info text-white">
                                <i class="bi bi-eye"></i>
                            </a>
                            @if($expense->approval_status === 'pending')
                            <button type="button" class="btn btn-sm btn-success" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#approveModal{{ $expense->id }}">
                                <i class="bi bi-check-circle"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-danger" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#rejectModal{{ $expense->id }}">
                                <i class="bi bi-x-circle"></i>
                            </button>
                            @endif
                        </td>
                    </tr>
                    
                    <!-- Approve Modal -->
                    @if($expense->approval_status === 'pending')
                    <div class="modal fade" id="approveModal{{ $expense->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Approve Pengeluaran</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form action="{{ route('admin.expenses.approve', $expense) }}" method="POST">
                                    @csrf
                                    <div class="modal-body">
                                        <p>Approve pengeluaran <strong>Rp {{ number_format($expense->amount, 0, ',', '.') }}</strong> 
                                           untuk <strong>{{ $expense->category->category_name }}</strong>?</p>
                                        <div class="mb-3">
                                            <label for="approval_notes" class="form-label">Catatan (Opsional)</label>
                                            <textarea class="form-control" name="approval_notes" rows="2"></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-success">
                                            <i class="bi bi-check-circle"></i> Approve
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Reject Modal -->
                    <div class="modal fade" id="rejectModal{{ $expense->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Reject Pengeluaran</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form action="{{ route('admin.expenses.reject', $expense) }}" method="POST">
                                    @csrf
                                    <div class="modal-body">
                                        <p>Reject pengeluaran <strong>Rp {{ number_format($expense->amount, 0, ',', '.') }}</strong>?</p>
                                        <div class="mb-3">
                                            <label for="approval_notes" class="form-label">Alasan Penolakan *</label>
                                            <textarea class="form-control" name="approval_notes" rows="3" required></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-danger">
                                            <i class="bi bi-x-circle"></i> Reject
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endif
                    
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">Belum ada pengeluaran</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection