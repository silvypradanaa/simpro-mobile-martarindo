@extends('layouts.admin')

@section('title', 'Detail Pengeluaran')

@section('content')
<div class="row">
    <div class="col-12">
        <h2>Detail Pengeluaran</h2>
        <p class="text-muted">{{ $expense->project->project_name }}</p>
    </div>
</div>

<div class="row">
    <!-- Info Pengeluaran -->
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Informasi Pengeluaran</span>
                <div>
                    @if($expense->approval_status === 'pending')
                        <span class="badge bg-warning">Pending</span>
                    @elseif($expense->approval_status === 'approved')
                        <span class="badge bg-success">Approved</span>
                    @else
                        <span class="badge bg-danger">Rejected</span>
                    @endif
                </div>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="200">Proyek</th>
                        <td>{{ $expense->project->project_name }}</td>
                    </tr>
                    <tr>
                        <th>Kategori</th>
                        <td>
                            <span class="badge bg-secondary">{{ $expense->category->category_name }}</span>
                        </td>
                    </tr>
                    <tr>
                        <th>Tanggal Pengeluaran</th>
                        <td>{{ $expense->expense_date->format('d F Y') }}</td>
                    </tr>
                    <tr>
                        <th>Nominal</th>
                        <td>
                            <h4 class="mb-0 text-primary">Rp {{ number_format($expense->amount, 0, ',', '.') }}</h4>
                        </td>
                    </tr>
                    <tr>
                        <th>Deskripsi</th>
                        <td>{{ $expense->description }}</td>
                    </tr>
                    {{-- 👇 FIX: Cek apakah requester ada --}}
                    <tr>
                        <th>Diminta Oleh</th>
                        <td>
                            @if($expense->requester)
                                {{ $expense->requester->name }}
                                <br>
                                <small class="text-muted">{{ $expense->created_at->format('d M Y H:i') }}</small>
                            @else
                                <span class="text-muted">-</span>
                                <br>
                                <small class="text-muted">{{ $expense->created_at->format('d M Y H:i') }}</small>
                            @endif
                        </td>
                    </tr>
                    {{-- 👇 TAMBAHAN: Tampilkan notes jika ada --}}
                    @if($expense->notes)
                    <tr>
                        <th>Catatan</th>
                        <td>{{ $expense->notes }}</td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>
        
     <!-- Kwitansi/Nota -->
@if($expense->receipt_file)
<div class="card mb-3">
    <div class="card-header">Bukti Kwitansi/Nota</div>
    <div class="card-body text-center">
        @php
            $receiptUrl = asset('storage/' . $expense->receipt_file);
            $isPdf = Str::endsWith($expense->receipt_file, '.pdf');
        @endphp
        
        @if($isPdf)
            <div class="alert alert-info">
                <i class="bi bi-file-pdf" style="font-size: 3rem;"></i>
                <p class="mt-2 mb-0">File PDF</p>
            </div>
            <a href="{{ $receiptUrl }}" target="_blank" class="btn btn-primary">
                <i class="bi bi-download"></i> Download PDF
            </a>
        @else
            <img src="{{ $receiptUrl }}" 
                 class="img-fluid rounded" 
                 alt="Kwitansi"
                 style="max-height: 500px;">
            <br>
            <a href="{{ $receiptUrl }}" target="_blank" class="btn btn-sm btn-primary mt-2">
                <i class="bi bi-eye"></i> Lihat Full Size
            </a>
        @endif
    </div>
</div>
@endif
            
    
    <!-- Sidebar -->
    <div class="col-md-4">
        <!-- Approval Status -->
        @if($expense->approval_status === 'pending')
        <div class="card mb-3">
            <div class="card-header bg-warning text-white">Pending Approval</div>
            <div class="card-body">
                <p>Pengeluaran ini menunggu persetujuan admin.</p>
                
                <form action="{{ route('admin.expenses.approve', $expense) }}" method="POST" class="mb-2">
                    @csrf
                    <div class="mb-3">
                        <label for="approval_notes" class="form-label">Catatan (Opsional)</label>
                        <textarea class="form-control" id="approval_notes" name="approval_notes" rows="2"></textarea>
                    </div>
                    <button type="submit" class="btn btn-success w-100">
                        <i class="bi bi-check-circle"></i> Approve
                    </button>
                </form>
                
                <button type="button" class="btn btn-danger w-100" 
                        data-bs-toggle="modal" data-bs-target="#rejectModal">
                    <i class="bi bi-x-circle"></i> Reject
                </button>
            </div>
        </div>
        
        <!-- Reject Modal -->
        <div class="modal fade" id="rejectModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Reject Pengeluaran</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="{{ route('admin.expenses.reject', $expense) }}" method="POST">
                        @csrf
                        <div class="modal-body">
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
        
        {{-- 👇 FIX: Cek approver & approval_date --}}
        @elseif($expense->approval_status === 'approved')
        <div class="card mb-3">
            <div class="card-header bg-success text-white">Approved</div>
            <div class="card-body">
                <p class="mb-2">
                    <strong>Disetujui oleh:</strong><br>
                    {{ $expense->approver ? $expense->approver->name : 'System' }}
                </p>
                <p class="mb-2">
                    <strong>Tanggal:</strong><br>
                    {{ $expense->approved_at ? $expense->approved_at->format('d M Y H:i') : '-' }}
                </p>
                @if($expense->approval_notes)
                <p class="mb-0"><strong>Catatan:</strong><br>{{ $expense->approval_notes }}</p>
                @endif
            </div>
        </div>
        
        @else
        <div class="card mb-3">
            <div class="card-header bg-danger text-white">Rejected</div>
            <div class="card-body">
                <p class="mb-2">
                    <strong>Ditolak oleh:</strong><br>
                    {{ $expense->approver ? $expense->approver->name : 'System' }}
                </p>
                <p class="mb-2">
                    <strong>Tanggal:</strong><br>
                    {{ $expense->approved_at ? $expense->approved_at->format('d M Y H:i') : '-' }}
                </p>
                @if($expense->approval_notes)
                <p class="mb-0"><strong>Alasan:</strong><br>{{ $expense->approval_notes }}</p>
                @endif
            </div>
        </div>
        @endif
        
        <!-- Back Button -->
        <a href="{{ route('admin.expenses.index') }}" class="btn btn-secondary w-100">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>
@endsection