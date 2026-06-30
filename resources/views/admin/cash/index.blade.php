@extends('layouts.admin')

@section('title', 'Kas Kantor')

@section('content')
<div class="row">
    <div class="col-12">
        <h2>Kas Kantor</h2>
        <p class="text-muted">Kelola pemasukan dan pengeluaran kas kantor</p>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<!-- Filter & Generate Report -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <h5 class="card-title mb-3">📄 Generate Laporan Kas</h5>
        <form method="POST" action="{{ route('admin.cash.generate-cash-report') }}" target="_blank">
            @csrf
            <div class="row align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                    <input type="date" name="start_date" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tanggal Selesai <span class="text-danger">*</span></label>
                    <input type="date" name="end_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-danger w-100">
                        <i class="bi bi-file-pdf"></i> Download Laporan Kas
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Summary Cards -->
<div class="row mb-3">
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <h6 class="text-muted mb-2">Total Pemasukan</h6>
                <h3 class="mb-0 text-success">Rp {{ number_format($totalIncome, 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <h6 class="text-muted mb-2">Total Pengeluaran</h6>
                <h3 class="mb-0 text-danger">Rp {{ number_format($totalExpense, 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center border-primary">
            <div class="card-body">
                <h6 class="text-muted mb-2">Saldo Kas</h6>
                <h3 class="mb-0 text-primary">Rp {{ number_format($currentBalance, 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>
</div>

<!-- Filter -->
<div class="card mb-3">
    <div class="card-body">
        <form action="{{ route('admin.cash.index') }}" method="GET" class="row g-3">
            <div class="col-md-3">
                <label for="type" class="form-label">Filter by Tipe</label>
                <select class="form-select" id="type" name="type" onchange="this.form.submit()">
                    <option value="">Semua Tipe</option>
                    <option value="income" {{ request('type') === 'income' ? 'selected' : '' }}>Pemasukan</option>
                    <option value="expense" {{ request('type') === 'expense' ? 'selected' : '' }}>Pengeluaran</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="date_from" class="form-label">Dari Tanggal</label>
                <input type="date" class="form-control" id="date_from" name="date_from" 
                       value="{{ request('date_from') }}" onchange="this.form.submit()">
            </div>
            <div class="col-md-3">
                <label for="date_to" class="form-label">Sampai Tanggal</label>
                <input type="date" class="form-control" id="date_to" name="date_to" 
                       value="{{ request('date_to') }}" onchange="this.form.submit()">
            </div>
            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.cash.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Reset
                    </a>
                    <a href="{{ route('admin.cash.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Tambah Transaksi
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- List Mutasi Kas -->
<div class="card">
    <div class="card-header">
        Mutasi Kas ({{ $transactions->count() }})
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Tipe</th>
                        <th>Kategori</th>
                        <th>Deskripsi</th>
                        <th>Nominal</th>
                        <th>Dicatat Oleh</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $transaction)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $transaction->transaction_date->format('d M Y') }}</td>
                        <td>
                            @if($transaction->transaction_type === 'income')
                                <span class="badge bg-success">
                                    <i class="bi bi-arrow-down-circle"></i> Pemasukan
                                </span>
                            @else
                                <span class="badge bg-danger">
                                    <i class="bi bi-arrow-up-circle"></i> Pengeluaran
                                </span>
                            @endif
                        </td>
                        <td>{{ $transaction->category }}</td>
                        <td>{{ Str::limit($transaction->description, 40) }}</td>
                        <td>
                            @if($transaction->transaction_type === 'income')
                                <strong class="text-success">+ Rp {{ number_format($transaction->amount, 0, ',', '.') }}</strong>
                            @else
                                <strong class="text-danger">- Rp {{ number_format($transaction->amount, 0, ',', '.') }}</strong>
                            @endif
                        </td>
                        <td>{{ $transaction->recorder->name }}</td>
                        <td>
                            <a href="{{ route('admin.cash.show', $transaction) }}" 
                               class="btn btn-sm btn-info text-white">
                                <i class="bi bi-eye"></i>
                            </a>
                            <form action="{{ route('admin.cash.destroy', $transaction) }}" 
                                  method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" 
                                        onclick="return confirm('Yakin ingin menghapus transaksi ini?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">Belum ada transaksi kas</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection