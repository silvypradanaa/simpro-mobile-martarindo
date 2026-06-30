@extends('layouts.admin')

@section('title', 'Edit Dokumen')

@section('content')
<div class="row">
    <div class="col-12">
        <h2>Edit Dokumen Perusahaan</h2>
        <p class="text-muted">Perbarui data dokumen perizinan, pajak, sertifikat, dan legal</p>
    </div>
</div>

<div class="card mt-3">
    <div class="card-header">
        Form Edit Dokumen
    </div>
    <div class="card-body">
        <form action="{{ route('admin.documents.update', $document) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="category_id" class="form-label">Kategori Dokumen *</label>
                    <select class="form-select @error('category_id') is-invalid @enderror" 
                            id="category_id" name="category_id" required>
                        <option value="">Pilih Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" 
                                {{ old('category_id', $document->category_id) == $category->id ? 'selected' : '' }}>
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
                           value="{{ old('document_type', $document->document_type) }}"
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
                           value="{{ old('document_name', $document->document_name) }}"
                           placeholder="Contoh: Surat Izin Usaha Perdagangan" required>
                    @error('document_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="document_number" class="form-label">Nomor Dokumen *</label>
                    <input type="text" class="form-control @error('document_number') is-invalid @enderror" 
                           id="document_number" name="document_number" 
                           value="{{ old('document_number', $document->document_number) }}"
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
                           value="{{ old('issue_date', \Carbon\Carbon::parse($document->issue_date)->format('Y-m-d')) }}" 
                           required>
                    @error('issue_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-4 mb-3">
                    <label for="expiry_date" class="form-label">Tanggal Expired (Opsional)</label>
                    <input type="date" class="form-control @error('expiry_date') is-invalid @enderror" 
                           id="expiry_date" name="expiry_date" 
                           value="{{ old('expiry_date', $document->expiry_date ? \Carbon\Carbon::parse($document->expiry_date)->format('Y-m-d') : '') }}">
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
                        <option value="active"  {{ old('status', $document->status) === 'active'  ? 'selected' : '' }}>Aktif</option>
                        <option value="pending" {{ old('status', $document->status) === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="expired" {{ old('status', $document->status) === 'expired' ? 'selected' : '' }}>Expired</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="mb-3">
                <label for="file_path" class="form-label">Upload File Dokumen Baru (Opsional)</label>
                
                {{-- Tampilkan file lama jika ada --}}
                @if($document->file_path)
                <div class="mb-2 p-2 bg-light rounded">
                    <small class="text-muted"><i class="bi bi-file-earmark me-1"></i>File saat ini:</small>
                    <a href="{{ Storage::url($document->file_path) }}" target="_blank" class="btn btn-sm btn-outline-primary ms-2">
                        <i class="bi bi-eye"></i> Lihat File Lama
                    </a>
                    <small class="text-muted ms-2">(Biarkan kosong jika tidak ingin mengganti file)</small>
                </div>
                @endif
                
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
                          id="notes" name="notes" rows="3">{{ old('notes', $document->notes) }}</textarea>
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
                    <i class="bi bi-save"></i> Simpan Perubahan
                </button>
                <a href="{{ route('admin.documents.index') }}" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection