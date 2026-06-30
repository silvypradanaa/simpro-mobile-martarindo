@extends('layouts.admin')

@section('title', 'Detail Dokumen')

@section('content')
<div class="row">
    <div class="col-12">
        <h2>Detail Dokumen</h2>
        <p class="text-muted">{{ $document->document_name }}</p>
    </div>
</div>

<div class="row">
    <!-- Info Dokumen -->
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Informasi Dokumen</span>
                <div>
                    @if($document->isExpired())
                        <span class="badge bg-danger">Expired</span>
                    @elseif($document->isExpiringSoon())
                        <span class="badge bg-warning">Segera Kadaluarsa</span>
                    @else
                        <span class="badge bg-success">{{ ucfirst($document->status) }}</span>
                    @endif
                </div>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="200">Kategori</th>
                        <td>
                            <span class="badge bg-secondary">{{ $document->category->category_name }}</span>
                        </td>
                    </tr>
                    <tr>
                        <th>Nama Dokumen</th>
                        <td><strong>{{ $document->document_name }}</strong></td>
                    </tr>
                    <tr>
                        <th>Nomor Dokumen</th>
                        <td>{{ $document->document_number }}</td>
                    </tr>
                    <tr>
                        <th>Tipe Dokumen</th>
                        <td>{{ $document->document_type }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Terbit</th>
                        <td>{{ $document->issue_date->format('d F Y') }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Expired</th>
                        <td>
                            @if($document->expiry_date)
                                {{ $document->expiry_date->format('d F Y') }}
                                @if($document->days_until_expiry !== null)
                                    <br>
                                    @if($document->days_until_expiry < 0)
                                        <span class="badge bg-danger">Expired {{ abs($document->days_until_expiry) }} hari lalu</span>
                                    @elseif($document->days_until_expiry <= 90)
                                        <span class="badge bg-warning">{{ $document->days_until_expiry }} hari lagi</span>
                                    @else
                                        <span class="badge bg-success">{{ $document->days_until_expiry }} hari lagi</span>
                                    @endif
                                @endif
                            @else
                                <span class="text-muted">Tidak ada batas waktu</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Diupload Oleh</th>
                        <td>
                            {{ $document->uploader->name }}
                            <br>
                            <small class="text-muted">{{ $document->created_at->format('d M Y H:i') }}</small>
                        </td>
                    </tr>
                    @if($document->notes)
                    <tr>
                        <th>Catatan</th>
                        <td>{{ $document->notes }}</td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>
        
        <!-- File Dokumen -->
        @if($document->file_path)
        <div class="card mb-3">
            <div class="card-header">File Dokumen</div>
            <div class="card-body text-center">
                @if(Str::endsWith($document->file_path, '.pdf'))
                    <div class="alert alert-info">
                        <i class="bi bi-file-pdf" style="font-size: 3rem;"></i>
                        <p class="mt-2 mb-0">File PDF</p>
                    </div>
                    <a href="{{ $document->document_url }}" target="_blank" class="btn btn-primary">
                        <i class="bi bi-download"></i> Download PDF
                    </a>
                @else
                    <img src="{{ $document->document_url }}" 
                         class="img-fluid rounded" 
                         alt="Dokumen"
                         style="max-height: 500px;">
                    <br>
                    <a href="{{ $document->document_url }}" target="_blank" class="btn btn-sm btn-primary mt-2">
                        <i class="bi bi-eye"></i> Lihat Full Size
                    </a>
                @endif
            </div>
        </div>
        @endif
    </div>
    
    <!-- Sidebar -->
    <div class="col-md-4">
        <!-- Status Info -->
        <div class="card mb-3">
            <div class="card-header">Status Dokumen</div>
            <div class="card-body">
                @if($document->isExpired())
                    <div class="alert alert-danger mb-0">
                        <i class="bi bi-exclamation-triangle-fill"></i> 
                        <strong>Dokumen Expired!</strong>
                        <p class="mb-0 mt-2">Segera perpanjang dokumen ini.</p>
                    </div>
                @elseif($document->isExpiringSoon())
                    <div class="alert alert-warning mb-0">
                        <i class="bi bi-clock-fill"></i> 
                        <strong>Segera Kadaluarsa!</strong>
                        <p class="mb-0 mt-2">Dokumen akan expired dalam {{ $document->days_until_expiry }} hari.</p>
                    </div>
                @else
                    <div class="alert alert-success mb-0">
                        <i class="bi bi-check-circle-fill"></i> 
                        <strong>Dokumen Aktif</strong>
                        <p class="mb-0 mt-2">Dokumen masih berlaku.</p>
                    </div>
                @endif
            </div>
        </div>
        
        <!-- Back Button -->
        <a href="{{ route('admin.documents.index') }}" class="btn btn-secondary w-100">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>
@endsection