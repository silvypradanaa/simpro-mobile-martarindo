@extends('layouts.admin')

@section('title', 'Upload Dokumen Selesai')

@section('content')
<div class="row">
    <div class="col-12">
        <h2>Upload Dokumen Selesai</h2>
        <p class="text-muted">Upload dokumen hasil pekerjaan proyek yang sudah selesai</p>
    </div>
</div>

<div class="card mt-3">
    <div class="card-header">
        Form Upload Dokumen
    </div>
    <div class="card-body">
        <form action="{{ route('admin.completed-docs.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="project_id" class="form-label">Pilih Proyek *</label>
            <select class="form-select @error('project_id') is-invalid @enderror" 
                    id="project_id" name="project_id" required>
                <option value="">Pilih Proyek</option>
                @foreach($projects as $project)
                    <option value="{{ $project->id }}">
                        {{ $project->project_name }} ({{ $project->project_code }})
                    </option>
                @endforeach
            </select>
            @error('project_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        
        <div class="col-md-6 mb-3">
            <label for="document_type" class="form-label">Tipe Dokumen *</label>
            <select class="form-select @error('document_type') is-invalid @enderror" 
                    id="document_type" name="document_type" required>
                <option value="">Pilih Tipe</option>
                <option value="bast">Berita Acara Serah Terima</option>
                <option value="tax_pph23">Pajak PPh 23</option>
                <option value="tax_pph_final">Pajak PPh Final</option>
                <option value="tax_ppn">Pajak PPN</option>
                <option value="invoice">Invoice</option>
                <option value="receipt">Kwitansi</option>
                <option value="final_photo">Foto Final</option>
                <option value="final_report">Laporan Akhir</option>
                <option value="other">Lainnya</option>
            </select>
            @error('document_type')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="document_name" class="form-label">Nama Dokumen *</label>
            <input type="text" class="form-control @error('document_name') is-invalid @enderror" 
                   id="document_name" name="document_name" 
                   placeholder="Contoh: BAST Proyek Jalan Raya" required>
            @error('document_name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        
        <div class="col-md-6 mb-3">
            <label for="upload_date" class="form-label">Tanggal Upload *</label>
            <input type="date" class="form-control @error('upload_date') is-invalid @enderror" 
                   id="upload_date" name="upload_date" 
                   value="{{ date('Y-m-d') }}" required>
            @error('upload_date')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
    
    <div class="mb-3">
        <label for="file_path" class="form-label">Upload File *</label>
        <input type="file" class="form-control @error('file_path') is-invalid @enderror" 
               id="file_path" name="file_path" required>
        @error('file_path')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <small class="text-muted">PDF, JPG, PNG, DOC, DOCX, XLS, XLSX, DWG, ZIP (Max 20MB)</small>
    </div>
    
    <div class="mb-3">
        <label for="notes" class="form-label">Catatan (Opsional)</label>
        <textarea class="form-control" id="notes" name="notes" rows="3"></textarea>
    </div>
    
    <div class="mt-4">
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-upload"></i> Upload
        </button>
        <a href="{{ route('admin.completed-docs.index') }}" class="btn btn-secondary">
            <i class="bi bi-x-circle"></i> Batal
        </a>
    </div>
</form>
    </div>
</div>
@endsection