@extends('layouts.admin')

@section('title', 'Tambah Proyek')

@section('content')
<div class="row">
    <div class="col-12">
        <h2>Tambah Proyek Baru</h2>
        <p class="text-muted">Isi form untuk menambahkan proyek baru</p>
    </div>
</div>

<div class="card mt-3">
    <div class="card-header">
        Form Tambah Proyek
    </div>
    <div class="card-body">
        <form action="{{ route('admin.projects.store') }}" method="POST">
            @csrf
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="project_code" class="form-label">Kode Proyek *</label>
                    <input type="text" class="form-control @error('project_code') is-invalid @enderror" 
                           id="project_code" name="project_code" value="{{ old('project_code') }}" 
                           placeholder="Contoh: PRJ-2026-001" required>
                    @error('project_code')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="year" class="form-label">Tahun Anggaran *</label>
                    <input type="number" class="form-control @error('year') is-invalid @enderror" 
                           id="year" name="year" value="{{ old('year', date('Y')) }}" 
                           min="2020" max="2100" required>
                    @error('year')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="mb-3">
                <label for="project_name" class="form-label">Nama Proyek *</label>
                <input type="text" class="form-control @error('project_name') is-invalid @enderror" 
                       id="project_name" name="project_name" value="{{ old('project_name') }}" 
                       placeholder="Contoh: Pembangunan Jalan Raya KM 10" required>
                @error('project_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="client_agency" class="form-label">Nama Dinas/Klien *</label>
                <input type="text" class="form-control @error('client_agency') is-invalid @enderror" 
                       id="client_agency" name="client_agency" value="{{ old('client_agency') }}" 
                       placeholder="Contoh: Dinas PU Kota" required>
                @error('client_agency')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="contract_value" class="form-label">Nilai Kontrak (Rp) *</label>
                <input type="number" class="form-control @error('contract_value') is-invalid @enderror" 
                       id="contract_value" name="contract_value" value="{{ old('contract_value') }}" 
                       min="0" step="1000" placeholder="Contoh: 500000000" required>
                @error('contract_value')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="text-muted">Masukkan nominal tanpa titik atau koma</small>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="start_date" class="form-label">Tanggal Mulai *</label>
                    <input type="date" class="form-control @error('start_date') is-invalid @enderror" 
                           id="start_date" name="start_date" value="{{ old('start_date') }}" required>
                    @error('start_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="end_date" class="form-label">Tanggal Selesai *</label>
                    <input type="date" class="form-control @error('end_date') is-invalid @enderror" 
                           id="end_date" name="end_date" value="{{ old('end_date') }}" required>
                    @error('end_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="mb-3">
                <label for="status" class="form-label">Status Proyek *</label>
                <select class="form-select @error('status') is-invalid @enderror" 
                        id="status" name="status" required>
                    <option value="">Pilih Status</option>
                    <option value="planning" {{ old('status') === 'planning' ? 'selected' : '' }}>Planning</option>
                    <option value="ongoing" {{ old('status') === 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                    <option value="completed" {{ old('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="closed" {{ old('status') === 'closed' ? 'selected' : '' }}>Closed</option>
                </select>
                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea class="form-control @error('description') is-invalid @enderror" 
                          id="description" name="description" rows="3" 
                          placeholder="Deskripsi singkat proyek (opsional)">{{ old('description') }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label class="form-label">Assign Supervisor/Mandor (Opsional)</label>
                <div class="row">
                    @forelse($supervisors as $supervisor)
                    <div class="col-md-6">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" 
                                   name="supervisors[]" value="{{ $supervisor->id }}" 
                                   id="supervisor{{ $supervisor->id }}">
                            <label class="form-check-label" for="supervisor{{ $supervisor->id }}">
                                {{ $supervisor->name }} 
                                <span class="badge bg-secondary">{{ strtoupper($supervisor->role) }}</span>
                            </label>
                        </div>
                    </div>
                    @empty
                    <div class="col-12">
                        <small class="text-muted">Belum ada supervisor/mandor aktif</small>
                    </div>
                    @endforelse
                </div>
            </div>
            
            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan
                </button>
                <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection