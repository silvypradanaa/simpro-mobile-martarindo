@extends('layouts.admin')

@section('title', 'Dokumen Selesai')

@section('content')
<div class="row">
    <div class="col-12">
        <h2>Dokumen Selesai</h2>
        <p class="text-muted">Kelola dokumen hasil pekerjaan proyek yang sudah selesai</p>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<!-- Filter -->
<div class="card mb-3">
    <div class="card-body">
        <form action="{{ route('admin.completed-docs.index') }}" method="GET" class="row g-3">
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
            <div class="col-md-4">
                <label for="document_type" class="form-label">Filter by Tipe</label>
                <select class="form-select" id="document_type" name="document_type" onchange="this.form.submit()">
                    <option value="">Semua Tipe</option>
                    <option value="bast" {{ request('document_type') == 'bast' ? 'selected' : '' }}>Berita Acara Serah Terima</option>
                    <option value="invoice" {{ request('document_type') == 'invoice' ? 'selected' : '' }}>Invoice</option>
                    <option value="receipt" {{ request('document_type') == 'receipt' ? 'selected' : '' }}>Kwitansi</option>
                    <option value="final_photo" {{ request('document_type') == 'final_photo' ? 'selected' : '' }}>Foto Final</option>
                    <option value="final_report" {{ request('document_type') == 'final_report' ? 'selected' : '' }}>Laporan Akhir</option>
                    <option value="other" {{ request('document_type') == 'other' ? 'selected' : '' }}>Lainnya</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.completed-docs.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Reset
                    </a>
                    <a href="{{ route('admin.completed-docs.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Upload
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- List Dokumen -->
<div class="card">
    <div class="card-header">
        Daftar Dokumen Selesai ({{ $documents->count() }})
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Proyek</th>
                        <th>Tipe Dokumen</th>
                        <th>Nama Dokumen</th>
                        <th>Tipe File</th>
                        <th>Tanggal Upload</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($documents as $document)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <strong>{{ $document->project->project_name }}</strong>
                            <br>
                            <small class="text-muted">{{ $document->project->project_code }}</small>
                        </td>
                        <td>
                            <span class="badge bg-secondary">{{ $document->getDocumentTypeLabel() }}</span>
                        </td>
                        <td>{{ $document->document_name }}</td>
                        <td>
                            @if($document->isPdf())
                                <span class="badge bg-danger">
                                    <i class="bi bi-file-pdf"></i> PDF
                                </span>
                            @elseif($document->isImage())
                                <span class="badge bg-success">
                                    <i class="bi bi-file-image"></i> Image
                                </span>
                            @else
                                <span class="badge bg-info">
                                    <i class="bi bi-file-earmark"></i> {{ strtoupper($document->file_extension) }}
                                </span>
                            @endif
                        </td>
                        <td>{{ $document->upload_date->format('d M Y') }}</td>
                        <td>
                            <a href="{{ route('admin.completed-docs.show', $document) }}" 
                               class="btn btn-sm btn-info text-white" title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ $document->document_url }}" 
                               class="btn btn-sm btn-success" 
                               target="_blank" 
                               download 
                               title="Download">
                                <i class="bi bi-download"></i>
                            </a>
                            <form action="{{ route('admin.completed-docs.destroy', $document) }}" 
                                  method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" 
                                        onclick="return confirm('Yakin ingin menghapus dokumen ini?')" 
                                        title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            Belum ada dokumen selesai. 
                            <a href="{{ route('admin.completed-docs.create') }}">Upload dokumen pertama</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection