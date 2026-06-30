@extends('layouts.admin')

@section('title', 'Edit Proyek')

@section('content')
<div class="row">
    <div class="col-12">
        <h2>Edit Proyek</h2>
        <p class="text-muted">Update informasi proyek</p>
    </div>
</div>

<div class="card mt-3">
    <div class="card-header">
        Form Edit Proyek
    </div>
    <div class="card-body">
        <form action="{{ route('admin.projects.update', $project) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="project_code" class="form-label">Kode Proyek *</label>
                    <input type="text" class="form-control @error('project_code') is-invalid @enderror" 
                           id="project_code" name="project_code" 
                           value="{{ old('project_code', $project->project_code) }}" required>
                    @error('project_code')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="year" class="form-label">Tahun Anggaran *</label>
                    <input type="number" class="form-control @error('year') is-invalid @enderror" 
                           id="year" name="year" value="{{ old('year', $project->year) }}" 
                           min="2020" max="2100" required>
                    @error('year')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="mb-3">
                <label for="project_name" class="form-label">Nama Proyek *</label>
                <input type="text" class="form-control @error('project_name') is-invalid @enderror" 
                       id="project_name" name="project_name" 
                       value="{{ old('project_name', $project->project_name) }}" required>
                @error('project_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="client_agency" class="form-label">Nama Dinas/Klien *</label>
                <input type="text" class="form-control @error('client_agency') is-invalid @enderror" 
                       id="client_agency" name="client_agency" 
                       value="{{ old('client_agency', $project->client_agency) }}" required>
                @error('client_agency')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="contract_value" class="form-label">Nilai Kontrak (Rp) *</label>
                <input type="number" class="form-control @error('contract_value') is-invalid @enderror" 
                       id="contract_value" name="contract_value" 
                       value="{{ old('contract_value', $project->contract_value) }}" 
                       min="0" step="1000" required>
                @error('contract_value')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="start_date" class="form-label">Tanggal Mulai *</label>
                    <input type="date" class="form-control @error('start_date') is-invalid @enderror" 
                           id="start_date" name="start_date" 
                           value="{{ old('start_date', $project->start_date->format('Y-m-d')) }}" required>
                    @error('start_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="end_date" class="form-label">Tanggal Selesai *</label>
                    <input type="date" class="form-control @error('end_date') is-invalid @enderror" 
                           id="end_date" name="end_date" 
                           value="{{ old('end_date', $project->end_date->format('Y-m-d')) }}" required>
                    @error('end_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="status" class="form-label">Status Proyek *</label>
                    <select class="form-select @error('status') is-invalid @enderror" 
                            id="status" name="status" required>
                        <option value="">Pilih Status</option>
                        <option value="planning" {{ old('status', $project->status) === 'planning' ? 'selected' : '' }}>Planning</option>
                        <option value="ongoing" {{ old('status', $project->status) === 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                        <option value="completed" {{ old('status', $project->status) === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="closed" {{ old('status', $project->status) === 'closed' ? 'selected' : '' }}>Closed</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
    <label for="physical_progress" class="form-label">Progress Fisik (%) *</label>
    <input type="number" class="form-control @error('physical_progress') is-invalid @enderror"
           id="physical_progress" name="physical_progress"
           value="{{ old('physical_progress', $project->physical_progress) }}"
           min="0" max="100" step="0.1" required>
    @error('physical_progress')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    @php
        $progressFromReports = min($project->fieldReports()->sum('physical_progress_today'), 100);
    @endphp
    <small class="text-muted">
        Progress dari laporan lapangan:
        <strong class="text-primary">{{ $progressFromReports }}%</strong>
        @if($project->physical_progress != $progressFromReports)
            <a href="#" onclick="document.getElementById('physical_progress').value={{ $progressFromReports }};return false;"
               class="text-success ms-1">
                <i class="bi bi-arrow-clockwise"></i> Sinkronkan
            </a>
        @else
            <span class="text-success ms-1">✅ Sudah sinkron</span>
        @endif
    </small>
</div>
            </div>
            
            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea class="form-control @error('description') is-invalid @enderror" 
                          id="description" name="description" rows="3">{{ old('description', $project->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label class="form-label">Assign Supervisor/Mandor</label>
                <div class="row">
                    @forelse($supervisors as $supervisor)
                    <div class="col-md-6">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" 
                                   name="supervisors[]" value="{{ $supervisor->id }}" 
                                   id="supervisor{{ $supervisor->id }}"
                                   {{ in_array($supervisor->id, $assignedSupervisors) ? 'checked' : '' }}>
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
                    <i class="bi bi-save"></i> Update
                </button>
                <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
