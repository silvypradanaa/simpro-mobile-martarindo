@extends('layouts.direktur')

@section('title', 'Detail Transaksi Kas')
@section('page-title', 'Detail Transaksi Kas')

@section('content')
<div class="container-fluid">
    
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('direktur.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('direktur.cash.index') }}">Kas Kantor</a></li>
            <li class="breadcrumb-item active">Detail</li>
        </ol>
    </nav>

    <!-- Cash Transaction Detail -->
    <div class="card">
        <div class="card-header {{ $cash->transaction_type == 'income' ? 'bg-success' : 'bg-danger' }} text-white">
            <h5 class="mb-0">
                @if($cash->transaction_type == 'income')
                    <i class="bi bi-arrow-down-circle"></i> Transaksi Pemasukan
                @else
                    <i class="bi bi-arrow-up-circle"></i> Transaksi Pengeluaran
                @endif
            </h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr>
                            <th width="40%">Tanggal Transaksi:</th>
                            <td>{{ \Carbon\Carbon::parse($cash->transaction_date)->format('d F Y') }}</td>
                        </tr>
                        <tr>
                            <th>Tipe Transaksi:</th>
                            <td>
                                @if($cash->transaction_type == 'income')
                                    <span class="badge bg-success">
                                        <i class="bi bi-arrow-down-circle"></i> Pemasukan
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        <i class="bi bi-arrow-up-circle"></i> Pengeluaran
                                    </span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Jumlah:</th>
                            <td>
                                <h4 class="{{ $cash->transaction_type == 'income' ? 'text-success' : 'text-danger' }} mb-0">
                                    Rp {{ number_format($cash->amount, 0, ',', '.') }}
                                </h4>
                            </td>
                        </tr>
                    </table>
                </div>

                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr>
                            <th width="40%">Kategori:</th>
                            <td>{{ $cash->category ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Metode Pembayaran:</th>
                            <td>{{ ucfirst($cash->payment_method ?? 'Tunai') }}</td>
                        </tr>
                        <tr>
                            <th>Dicatat pada:</th>
                            <td>{{ $cash->created_at->format('d F Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <hr>

            <div class="row">
                <div class="col-md-12">
                    <h6>Deskripsi:</h6>
                    <p class="text-muted">{{ $cash->description }}</p>
                </div>
            </div>

            @if($cash->notes)
            <div class="row">
                <div class="col-md-12">
                    <h6>Catatan:</h6>
                    <p class="text-muted">{{ $cash->notes }}</p>
                </div>
            </div>
            @endif

            @if($cash->receipt_path)
            <div class="row">
                <div class="col-md-12">
                    <h6>Bukti Transaksi:</h6>
                    <a href="{{ asset('storage/' . $cash->receipt_path) }}" target="_blank" class="btn btn-sm btn-primary">
                        <i class="bi bi-file-earmark-image"></i> Lihat Bukti
                    </a>
                </div>
            </div>
            @endif
        </div>
    </div>

</div>
@endsection