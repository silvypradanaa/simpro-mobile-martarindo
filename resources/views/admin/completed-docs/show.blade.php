@extends('layouts.admin')

@section('title', 'Detail Dokumen Selesai')

@section('content')
<div class="row">
    <div class="col-12">
        <h2>Detail Dokumen Selesai</h2>
        <p class="text-muted">{{ $completedDoc->document_name }}</p>
    </div>
</div>

<div class="row">
    <!-- Info Dokumen -->
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-header">
                Informasi Dokumen
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="200">Proyek</th>
                        <td>
                            <strong>{{ $completedDoc->project->project_name }}</strong>
                            <br>
                            <small class="text-muted">{{ $completedDoc->project->project_code }}</small>
                        </td>
                    </tr>
                   <tr>
    <th>Tipe Dokumen</th>
    <td>
        <span class="badge bg-secondary">{{ $completedDoc->getDocumentTypeLabel() }}</span>
    </td>
</tr>
                    <tr>
                        <th>Nama Dokumen</th>
                        <td><strong>{{ $completedDoc->document_name }}</strong></td>
                    </tr>
                    <tr>
                        <th>Tipe File</th>
                        <td>
                            @if($completedDoc->isPdf())
                                <span class="badge bg-danger">
                                    <i class="bi bi-file-pdf"></i> PDF
                                </span>
                            @elseif($completedDoc->isImage())
                                <span class="badge bg-success">
                                    <i class="bi bi-file-image"></i> Image
                                </span>
                            @else
                                <span class="badge bg-info">
                                    <i class="bi bi-file-earmark"></i> {{ strtoupper($completedDoc->file_extension) }}
                                </span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Diupload Oleh</th>
                        <td>
                            {{ $completedDoc->uploader->name }}
                            <br>
                            <small class="text-muted">{{ $completedDoc->created_at->format('d M Y H:i') }}</small>
                        </td>
                    </tr>
                    @if($completedDoc->notes)
                    <tr>
                        <th>Catatan</th>
                        <td>{{ $completedDoc->notes }}</td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>
        
        <!-- Preview Dokumen -->
        <div class="card mb-3">
            <div class="card-header">Preview Dokumen</div>
            <div class="card-body text-center">
                @if($completedDoc->isPdf())
                    <div class="alert alert-info">
                        <i class="bi bi-file-pdf" style="font-size: 3rem;"></i>
                        <p class="mt-2 mb-0">File PDF</p>
                    </div>
                    <a href="{{ $completedDoc->document_url }}" target="_blank" class="btn btn-primary">
                        <i class="bi bi-eye"></i> Lihat PDF
                    </a>
                    <a href="{{ $completedDoc->document_url }}" download class="btn btn-success">
                        <i class="bi bi-download"></i> Download
                    </a>
                @elseif($completedDoc->isImage())
                    <img src="{{ $completedDoc->document_url }}" 
                         class="img-fluid rounded" 
                         alt="Preview Dokumen"
                         style="max-height: 500px;">
                    <br>
                    <a href="{{ $completedDoc->document_url }}" target="_blank" class="btn btn-sm btn-primary mt-2">
                        <i class="bi bi-eye"></i> Lihat Full Size
                    </a>
                    <a href="{{ $completedDoc->document_url }}" download class="btn btn-sm btn-success mt-2">
                        <i class="bi bi-download"></i> Download
                    </a>
                @else
                    <div class="alert alert-info">
                        <i class="bi bi-file-earmark" style="font-size: 3rem;"></i>
                        <p class="mt-2 mb-0">File {{ strtoupper($completedDoc->file_extension) }}</p>
                    </div>
                    <a href="{{ $completedDoc->document_url }}" download class="btn btn-success">
                        <i class="bi bi-download"></i> Download File
                    </a>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Sidebar -->
    <div class="col-md-4">
        <!-- Info Proyek -->
        <div class="card mb-3">
            <div class="card-header">Info Proyek</div>
            <div class="card-body">
                <p class="mb-2"><strong>{{ $completedDoc->project->project_name }}</strong></p>
                <p class="mb-2">
                    <small class="text-muted">Kode:</small><br>
                    {{ $completedDoc->project->project_code }}
                </p>
                <p class="mb-2">
                    <small class="text-muted">Status:</small><br>
                    @if($completedDoc->project->status === 'completed')
                        <span class="badge bg-primary">Completed</span>
                    @else
                        <span class="badge bg-dark">Closed</span>
                    @endif
                </p>
                <p class="mb-0">
                    <small class="text-muted">Progress:</small><br>
                    <strong>{{ $completedDoc->project->physical_progress }}%</strong>
                </p>
            </div>
        </div>
        
        <!-- Actions -->
        <div class="card mb-3">
            <div class="card-header">Aksi</div>
            <div class="card-body d-grid gap-2">
                <a href="{{ $completedDoc->document_url }}" 
                   target="_blank" 
                   class="btn btn-primary">
                    <i class="bi bi-eye"></i> Lihat Dokumen
                </a>
                <a href="{{ $completedDoc->document_url }}" 
                   download 
                   class="btn btn-success">
                    <i class="bi bi-download"></i> Download
                </a>
                <form action="{{ route('admin.completed-docs.destroy', $completedDoc) }}" 
                      method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger w-100" 
                            onclick="return confirm('Yakin ingin menghapus dokumen ini?')">
                        <i class="bi bi-trash"></i> Hapus
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Back Button -->
        <a href="{{ route('admin.completed-docs.index') }}" class="btn btn-secondary w-100">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>
@endsection