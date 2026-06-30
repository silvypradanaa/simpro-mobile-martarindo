@extends('layouts.field')

@section('title', 'Edit Pengajuan Dana')
@section('page-title', 'Edit Pengajuan Dana')

@section('content')
<div class="container-fluid">
    
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('field.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('field.fund-requests.index') }}">Pengajuan Dana</a></li>
            <li class="breadcrumb-item"><a href="{{ route('field.fund-requests.show', $fundRequest) }}">Detail</a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol>
    </nav>

    <div class="card">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0">
                <i class="bi bi-pencil"></i>
                Edit Pengajuan Dana
            </h5>
        </div>
        <div class="card-body">
            
            <div class="alert alert-warning">
                <i class="bi bi-exclamation-triangle"></i>
                <strong>Perhatian:</strong>
                Pengajuan yang sudah diproses (approved/rejected) tidak dapat diedit.
            </div>

            <form method="POST" action="{{ route('field.fund-requests.update', $fundRequest) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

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
                        <option value="{{ $project->id }}" 
                                {{ (old('project_id', $fundRequest->project_id) == $project->id) ? 'selected' : '' }}>
                            {{ $project->project_code }} - {{ $project->project_name }}
                        </option>
                        @endforeach
                    </select>
                    @error('project_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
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
                        <option value="{{ $category->id }}" 
                                {{ (old('category_id', $fundRequest->category_id) == $category->id) ? 'selected' : '' }}>
                            {{ $category->name }}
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
                           value="{{ old('amount', $fundRequest->amount) }}" 
                           placeholder="Contoh: 5000000"
                           min="1"
                           step="1"
                           required>
                    @error('amount')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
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
                              placeholder="Jelaskan untuk apa dana ini dibutuhkan..."
                              required>{{ old('description', $fundRequest->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Upload Nota/Rincian -->
                <div class="mb-3">
                    <label for="receipt" class="form-label">
                        Upload Nota/Rincian Baru (Opsional)
                    </label>
                    
                    @if($fundRequest->receipt_path)
                    <div class="alert alert-info">
                        <i class="bi bi-paperclip"></i>
                        File saat ini: 
                        <a href="{{ asset('storage/' . $fundRequest->receipt_path) }}" target="_blank">
                            Lihat File
                        </a>
                        <br>
                        <small>Upload file baru untuk mengganti file lama</small>
                    </div>
                    @endif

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
                              placeholder="Catatan atau informasi tambahan...">{{ old('notes', $fundRequest->notes) }}</textarea>
                    @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <hr>

                <!-- Buttons -->
                <div class="d-flex justify-content-between">
                    <a href="{{ route('field.fund-requests.show', $fundRequest) }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-save"></i> Update Pengajuan
                    </button>
                </div>
            </form>

        </div>
    </div>

</div>
@endsection