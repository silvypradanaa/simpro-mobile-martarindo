@extends('layouts.admin')

@section('title', 'Detail Transaksi Kas')

@section('content')
<div class="row">
    <div class="col-12">
        <h2>Detail Transaksi Kas</h2>
        <p class="text-muted">Informasi lengkap transaksi</p>
    </div>
</div>

<div class="row">
    <!-- Info Transaksi -->
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Informasi Transaksi</span>
                <div>
                    @if($cash->transaction_type === 'income')
                        <span class="badge bg-success">
                            <i class="bi bi-arrow-down-circle"></i> Pemasukan
                        </span>
                    @else
                        <span class="badge bg-danger">
                            <i class="bi bi-arrow-up-circle"></i> Pengeluaran
                        </span>
                    @endif
                </div>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="200">Tanggal Transaksi</th>
                        <td>{{ $cash->transaction_date->format('d F Y') }}</td>
                    </tr>
                    <tr>
                        <th>Kategori</th>
                        <td>{{ $cash->category }}</td>
                    </tr>
                    <tr>
                        <th>Nominal</th>
                        <td>
                            @if($cash->transaction_type === 'income')
                                <h4 class="mb-0 text-success">+ Rp {{ number_format($cash->amount, 0, ',', '.') }}</h4>
                            @else
                                <h4 class="mb-0 text-danger">- Rp {{ number_format($cash->amount, 0, ',', '.') }}</h4>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Deskripsi</th>
                        <td>{{ $cash->description }}</td>
                    </tr>
                    <tr>
                        <th>Dicatat Oleh</th>
                        <td>
                            {{ $cash->recorder->name }}
                            <br>
                            <small class="text-muted">{{ $cash->created_at->format('d M Y H:i') }}</small>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
        
        <!-- Bukti Transaksi -->
        @if($cash->receipt_file)
        <div class="card mb-3">
            <div class="card-header">Bukti Transaksi</div>
            <div class="card-body text-center">
                @if(Str::endsWith($cash->receipt_file, '.pdf'))
                    <div class="alert alert-info">
                        <i class="bi bi-file-pdf" style="font-size: 3rem;"></i>
                        <p class="mt-2 mb-0">File PDF</p>
                    </div>
                    <a href="{{ $cash->receipt_url }}" target="_blank" class="btn btn-primary">
                        <i class="bi bi-download"></i> Download PDF
                    </a>
                @else
                    <img src="{{ $cash->receipt_url }}" 
                         class="img-fluid rounded" 
                         alt="Bukti Transaksi"
                         style="max-height: 500px;">
                    <br>
                    <a href="{{ $cash->receipt_url }}" target="_blank" class="btn btn-sm btn-primary mt-2">
                        <i class="bi bi-eye"></i> Lihat Full Size
                    </a>
                @endif
            </div>
        </div>
        @endif
    </div>
    
    <!-- Sidebar -->
    <div class="col-md-4">
        <!-- Quick Info -->
        <div class="card mb-3">
            <div class="card-header">Summary</div>
            <div class="card-body">
                <div class="mb-3">
                    <small class="text-muted">Tipe Transaksi</small>
                    <h5>
                        @if($cash->transaction_type === 'income')
                            <span class="text-success">Pemasukan</span>
                        @else
                            <span class="text-danger">Pengeluaran</span>
                        @endif
                    </h5>
                </div>
                <div class="mb-0">
                    <small class="text-muted">Kategori</small>
                    <h5>{{ $cash->category }}</h5>
                </div>
            </div>
        </div>
        
        <!-- Back Button -->
        <a href="{{ route('admin.cash.index') }}" class="btn btn-secondary w-100">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>
@endsection