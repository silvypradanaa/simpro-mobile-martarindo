@extends('layouts.field')

@section('title', 'Ajukan Dana Baru')
@section('page-title', 'Ajukan Dana Baru')

@section('content')
<div class="container-fluid">
    
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('field.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('field.fund-requests.index') }}">Pengajuan Dana</a></li>
            <li class="breadcrumb-item active">Ajukan Baru</li>
        </ol>
    </nav>

    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">
                <i class="bi bi-wallet2"></i>
                Form Pengajuan Dana
            </h5>
        </div>
        <div class="card-body">
            
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i>
                <strong>Panduan:</strong>
                <ul class="mb-0 mt-2">
                    <li>Pastikan data yang diisi sudah benar</li>
                    <li>Upload nota/rincian pembelian (opsional, format: JPG, PNG, PDF, max 2MB)</li>
                    <li>Pengajuan akan direview oleh admin</li>
                    <li>Anda akan menerima notifikasi setelah pengajuan diproses</li>
                </ul>
            </div>

            <form method="POST" action="{{ route('field.fund-requests.store') }}" enctype="multipart/form-data">
                @csrf

                <!-- Proyek -->
                <div class="mb-3">
                    <label for="project_id" class="form-label">
                        Proyek <span class="text-danger">*</span>
                    </label>
                    <select name="project_id" id="project_id" 
                            class="form-select @error('project_id') is-invalid @enderror" 
                            required>
                        <option value="">-- Pilih Proyek --</option>
                        @foreach($projects as $project)
                        <option value="{{ $project->id }}" {{ old('project_id') == $project->id ? 'selected' : '' }}>
                            {{ $project->project_code }} - {{ $project->project_name }}
                        </option>
                        @endforeach
                    </select>
                    @error('project_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    @if($projects->isEmpty())
                        <small class="text-danger">
                            <i class="bi bi-exclamation-triangle"></i>
                            Anda belum di-assign ke proyek manapun. Hubungi admin untuk assignment.
                        </small>
                    @endif
                </div>

                <!-- Kategori -->
                <div class="mb-3">
                    <label for="category_id" class="form-label">
                        Kategori Pengeluaran <span class="text-danger">*</span>
                    </label>
                    <select name="category_id" id="category_id" 
                            class="form-select @error('category_id') is-invalid @enderror" 
                            required>
                        <option value="">-- Pilih Kategori --</option>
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

                <!-- Jumlah Dana -->
                <div class="mb-3">
                    <label for="amount" class="form-label">
                        Jumlah Dana (Rp) <span class="text-danger">*</span>
                    </label>
                    <input type="number" 
                           name="amount" 
                           id="amount" 
                           class="form-control @error('amount') is-invalid @enderror" 
                           value="{{ old('amount') }}" 
                           placeholder="Contoh: 5000000"
                           min="1"
                           step="1"
                           required>
                    @error('amount')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Masukkan nominal tanpa titik atau koma</small>
                </div>

                <!-- Deskripsi Kebutuhan -->
                <div class="mb-3">
                    <label for="description" class="form-label">
                        Deskripsi Kebutuhan <span class="text-danger">*</span>
                    </label>
                    <textarea name="description" 
                              id="description" 
                              rows="4" 
                              class="form-control @error('description') is-invalid @enderror" 
                              placeholder="Jelaskan untuk apa dana ini dibutuhkan secara detail..."
                              required>{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Contoh: Pembelian material semen 50 sak untuk pengecoran lantai 2</small>
                </div>

                <!-- Upload Nota/Rincian -->
                <div class="mb-3">
                    <label for="receipt" class="form-label">
                        Upload Nota/Rincian Pembelian (Opsional)
                    </label>
                    <input type="file" 
                           name="receipt" 
                           id="receipt" 
                           class="form-control @error('receipt') is-invalid @enderror"
                           accept=".jpg,.jpeg,.png,.pdf">
                    @error('receipt')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Format: JPG, PNG, PDF | Maksimal: 2MB</small>
                </div>

                <!-- Catatan Tambahan -->
                <div class="mb-3">
                    <label for="notes" class="form-label">
                        Catatan Tambahan (Opsional)
                    </label>
                    <textarea name="notes" 
                              id="notes" 
                              rows="3" 
                              class="form-control @error('notes') is-invalid @enderror" 
                              placeholder="Catatan atau informasi tambahan...">{{ old('notes') }}</textarea>
                    @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <hr>

                <!-- Buttons -->
                <div class="d-flex justify-content-between">
                    <a href="{{ route('field.fund-requests.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-send"></i> Ajukan Dana
                    </button>
                </div>
            </form>

        </div>
    </div>

</div>
@endsection