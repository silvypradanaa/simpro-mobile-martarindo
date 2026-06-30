@extends('layouts.admin')

@section('title', 'Tambah Dokumen')

@section('content')
<div class="row">
    <div class="col-12">
        <h2>Tambah Dokumen Perusahaan</h2>
        <p class="text-muted">Upload dokumen perizinan, pajak, sertifikat, dan legal</p>
    </div>
</div>

<div class="card mt-3">
    <div class="card-header">
        Form Tambah Dokumen
    </div>
    <div class="card-body">
        <form action="{{ route('admin.documents.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="category_id" class="form-label">Kategori Dokumen *</label>
                    <select class="form-select @error('category_id') is-invalid @enderror" 
                            id="category_id" name="category_id" required>
                        <option value="">Pilih Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->category_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="document_type" class="form-label">Tipe Dokumen *</label>
                    <input type="text" class="form-control @error('document_type') is-invalid @enderror" 
                           id="document_type" name="document_type" 
                           value="{{ old('document_type') }}"
                           placeholder="Contoh: SIUP, NPWP, ISO 9001" required>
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
                           value="{{ old('document_name') }}"
                           placeholder="Contoh: Surat Izin Usaha Perdagangan" required>
                    @error('document_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="document_number" class="form-label">Nomor Dokumen *</label>
                    <input type="text" class="form-control @error('document_number') is-invalid @enderror" 
                           id="document_number" name="document_number" 
                           value="{{ old('document_number') }}"
                           placeholder="Contoh: 123/SIUP/2024" required>
                    @error('document_number')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="issue_date" class="form-label">Tanggal Terbit *</label>
                    <input type="date" class="form-control @error('issue_date') is-invalid @enderror" 
                           id="issue_date" name="issue_date" 
                           value="{{ old('issue_date') }}" required>
                    @error('issue_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-4 mb-3">
                    <label for="expiry_date" class="form-label">Tanggal Expired (Opsional)</label>
                    <input type="date" class="form-control @error('expiry_date') is-invalid @enderror" 
                           id="expiry_date" name="expiry_date" 
                           value="{{ old('expiry_date') }}">
                    @error('expiry_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Kosongkan jika tidak ada batas waktu</small>
                </div>
                
                <div class="col-md-4 mb-3">
                    <label for="status" class="form-label">Status *</label>
                    <select class="form-select @error('status') is-invalid @enderror" 
                            id="status" name="status" required>
                        <option value="">Pilih Status</option>
                        <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="pending" {{ old('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="expired" {{ old('status') === 'expired' ? 'selected' : '' }}>Expired</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="mb-3">
                <label for="file_path" class="form-label">Upload File Dokumen</label>
                <input type="file" class="form-control @error('file_path') is-invalid @enderror" 
                       id="file_path" name="file_path" accept="application/pdf,image/*">
                @error('file_path')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="text-muted">Format: PDF, JPG, PNG (Max 10MB)</small>
            </div>
            
            <div class="mb-3">
                <label for="notes" class="form-label">Catatan (Opsional)</label>
                <textarea class="form-control @error('notes') is-invalid @enderror" 
                          id="notes" name="notes" rows="3">{{ old('notes') }}</textarea>
                @error('notes')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> 
                <strong>Tips:</strong> Pastikan tanggal expired diisi untuk dokumen yang memiliki masa berlaku terbatas.
                Sistem akan mengingatkan 90 hari sebelum dokumen kadaluarsa.
            </div>
            
            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan
                </button>
                <a href="{{ route('admin.documents.index') }}" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection