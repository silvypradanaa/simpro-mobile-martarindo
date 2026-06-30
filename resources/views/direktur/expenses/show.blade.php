@extends('layouts.direktur')

@section('title', 'Detail Pengeluaran')
@section('page-title', 'Detail Pengeluaran')

@section('content')
<div class="container-fluid">
    
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('direktur.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('direktur.expenses.index') }}">Pengeluaran</a></li>
            <li class="breadcrumb-item active">Detail</li>
        </ol>
    </nav>

    <!-- Expense Detail Card -->
    <div class="card">
        <div class="card-header bg-danger text-white">
            <h5 class="mb-0">
                <i class="bi bi-credit-card"></i>
                Detail Pengeluaran
            </h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr>
                            <th width="40%">Tanggal Pengeluaran:</th>
                            <td>{{ \Carbon\Carbon::parse($expense->expense_date)->format('d F Y') }}</td>
                        </tr>
                        <tr>
                            <th>Proyek:</th>
                            <td>
                                @if($expense->project)
                                <a href="{{ route('direktur.projects.show', $expense->project) }}">
                                    {{ $expense->project->project_name }}
                                </a>
                                @else
                                <span class="text-muted">Tidak terkait proyek</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Kategori:</th>
                            <td>
                                <span class="badge bg-info">{{ $expense->category->name ?? 'Lainnya' }}</span>
                            </td>
                        </tr>
                        <tr>
                            <th>Jumlah:</th>
                            <td>
                                <h4 class="text-danger mb-0">Rp {{ number_format($expense->amount, 0, ',', '.') }}</h4>
                            </td>
                        </tr>
                    </table>
                </div>

                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr>
                            <th width="40%">Status Approval:</th>
                            <td>
                                @if($expense->approval_status == 'approved')
                                    <span class="badge bg-success">
                                        <i class="bi bi-check-circle"></i> Approved
                                    </span>
                                @elseif($expense->approval_status == 'rejected')
                                    <span class="badge bg-danger">
                                        <i class="bi bi-x-circle"></i> Rejected
                                    </span>
                                @else
                                    <span class="badge bg-warning">
                                        <i class="bi bi-hourglass-split"></i> Pending
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @if($expense->approved_by)
                        <tr>
                            <th>Disetujui Oleh:</th>
                            <td>{{ $expense->approver->name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Approval:</th>
                            <td>{{ $expense->approved_at ? \Carbon\Carbon::parse($expense->approved_at)->format('d F Y H:i') : '-' }}</td>
                        </tr>
                        @endif
                        @if($expense->rejection_reason)
                        <tr>
                            <th>Alasan Penolakan:</th>
                            <td class="text-danger">{{ $expense->rejection_reason }}</td>
                        </tr>
                        @endif
                        <tr>
                            <th>Dibuat:</th>
                            <td>{{ $expense->created_at->format('d F Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <hr>

            <div class="row">
                <div class="col-md-12">
                    <h6>Deskripsi:</h6>
                    <p class="text-muted">{{ $expense->description }}</p>
                </div>
            </div>

            @if($expense->notes)
            <div class="row">
                <div class="col-md-12">
                    <h6>Catatan:</h6>
                    <p class="text-muted">{{ $expense->notes }}</p>
                </div>
            </div>
            @endif

            @if($expense->receipt_path)
            <div class="row">
                <div class="col-md-12">
                    <h6>Bukti Pembayaran:</h6>
                    <a href="{{ asset('storage/' . $expense->receipt_path) }}" target="_blank" class="btn btn-sm btn-primary">
                        <i class="bi bi-file-earmark-image"></i> Lihat Bukti
                    </a>
                </div>
            </div>
            @endif
        </div>
    </div>

</div>
@endsection