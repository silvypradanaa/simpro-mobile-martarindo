@extends('layouts.direktur')

@section('title', 'Kas Kantor')
@section('page-title', 'Kas Kantor')

@section('content')
<div class="container-fluid">
    
    <!-- Summary Cards -->
    <div class="row mb-3">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted">Total Pemasukan</h6>
                    <h3 class="text-success">
                        Rp {{ number_format($totalIncome, 0, ',', '.') }}
                    </h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted">Total Pengeluaran</h6>
                    <h3 class="text-danger">
                        Rp {{ number_format($totalExpense, 0, ',', '.') }}
                    </h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted">Saldo Kas</h6>
                    <h3 class="{{ $balance >= 0 ? 'text-primary' : 'text-danger' }}">
                        Rp {{ number_format($balance, 0, ',', '.') }}
                    </h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted">Total Transaksi</h6>
                    <h3 class="text-info">
                        {{ $transactions->total() }}
                    </h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Cash Transactions Table -->
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="card-title mb-0">Transaksi Kas</h5>
                <span class="badge bg-secondary">View Only</span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Tipe</th>
                            <th>Deskripsi</th>
                            <th class="text-end">Pemasukan</th>
                            <th class="text-end">Pengeluaran</th>
                            <th class="text-end">Saldo</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $runningBalance = 0;
                        @endphp
                        @forelse($transactions as $transaction)
                        @php
                            if($transaction->transaction_type == 'income') {
                                $runningBalance += $transaction->amount;
                            } else {
                                $runningBalance -= $transaction->amount;
                            }
                        @endphp
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($transaction->transaction_date)->format('d/m/Y') }}</td>
                            <td>
                                @if($transaction->transaction_type == 'income')
                                    <span class="badge bg-success">
                                        <i class="bi bi-arrow-down-circle"></i> Pemasukan
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        <i class="bi bi-arrow-up-circle"></i> Pengeluaran
                                    </span>
                                @endif
                            </td>
                            <td>{{ \Illuminate\Support\Str::limit($transaction->description, 50) }}</td>
                            <td class="text-end">
                                @if($transaction->transaction_type == 'income')
                                    <span class="text-success">
                                        <strong>Rp {{ number_format($transaction->amount, 0, ',', '.') }}</strong>
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-end">
                                @if($transaction->transaction_type == 'expense')
                                    <span class="text-danger">
                                        <strong>Rp {{ number_format($transaction->amount, 0, ',', '.') }}</strong>
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <strong class="{{ $runningBalance >= 0 ? 'text-primary' : 'text-danger' }}">
                                    Rp {{ number_format($runningBalance, 0, ',', '.') }}
                                </strong>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('direktur.cash.show', $transaction) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada transaksi kas</td>
                        </tr>
                        @endforelse
                    </tbody>
                    @if($transactions->count() > 0)
                    <tfoot class="table-light">
                        <tr>
                            <th colspan="3" class="text-end">TOTAL:</th>
                            <th class="text-end text-success">
                                Rp {{ number_format($totalIncome, 0, ',', '.') }}
                            </th>
                            <th class="text-end text-danger">
                                Rp {{ number_format($totalExpense, 0, ',', '.') }}
                            </th>
                            <th class="text-end {{ $balance >= 0 ? 'text-primary' : 'text-danger' }}">
                                Rp {{ number_format($balance, 0, ',', '.') }}
                            </th>
                            <th></th>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-3">
                {{ $transactions->links() }}
            </div>
        </div>
    </div>

</div>
@endsection