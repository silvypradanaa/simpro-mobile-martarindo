@extends('layouts.direktur')

@section('title', 'Pengeluaran')
@section('page-title', 'Pengeluaran Proyek')

@section('content')
<div class="container-fluid">

    {{-- Summary Cards --}}
    <div class="row mb-3">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted">Total Pengeluaran</h6>
                    <h3 class="text-danger">
                        Rp {{ number_format($expenses->sum('amount'), 0, ',', '.') }}
                    </h3>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted">Pending</h6>
                    <h3 class="text-warning">
                        Rp {{ number_format($expenses->where('approval_status', 'pending')->sum('amount'), 0, ',', '.') }}
                    </h3>
                </div>
            </div>
        </div>
    </div>

    {{-- ⭐ Total Per Proyek --}}
    @if($totalPerProyek->count() > 0)
    <div class="card mb-3">
        <div class="card-header">
            <h6 class="mb-0"><i class="bi bi-bar-chart"></i> Total Pengeluaran per Proyek (Approved)</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead class="table-light">
                        <tr>
                            <th>Proyek</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($totalPerProyek as $item)
                        <tr>
                            <td>{{ $item->project->project_name ?? '-' }}</td>
                            <td class="text-end">
                                <strong>Rp {{ number_format($item->total, 0, ',', '.') }}</strong>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    {{-- Filter --}}
    <div class="card mb-3">
        <div class="card-body">
            <form action="{{ route('direktur.expenses.index') }}" method="GET" class="row g-2">
                <div class="col-md-5">
                    <select class="form-select" name="project_id" onchange="this.form.submit()">
                        <option value="">Semua Proyek</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}" {{ request('project_id') == $project->id ? 'selected' : '' }}>
                                {{ $project->project_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    @if(request('project_id'))
                    <a href="{{ route('direktur.expenses.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Reset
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
                <h5 class="card-title mb-0">Daftar Pengeluaran</h5>
                <span class="badge bg-secondary">View Only</span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Proyek</th>
                            <th>Kategori</th>
                            <th>Deskripsi</th>
                            <th class="text-end">Jumlah</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($expenses as $expense)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($expense->expense_date)->format('d/m/Y') }}</td>
                            <td>
                                @if($expense->project)
                                <a href="{{ route('direktur.projects.show', $expense->project) }}" class="text-decoration-none">
                                    {{ \Illuminate\Support\Str::limit($expense->project->project_name, 25) }}
                                </a>
                                @else
                                <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-info">{{ $expense->category->category_name ?? 'Lainnya' }}</span>
                            </td>
                            <td>{{ \Illuminate\Support\Str::limit($expense->description, 40) }}</td>
                            <td class="text-end">
                                <strong>Rp {{ number_format($expense->amount, 0, ',', '.') }}</strong>
                            </td>
                            <td class="text-center">
                                @if($expense->approval_status == 'approved')
                                    <span class="badge bg-success">Approved</span>
                                @elseif($expense->approval_status == 'rejected')
                                    <span class="badge bg-danger">Rejected</span>
                                @else
                                    <span class="badge bg-warning">Pending</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('direktur.expenses.show', $expense) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada data pengeluaran</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $expenses->appends(request()->query())->links() }}
            </div>
        </div>
    </div>

</div>
@endsection