@extends('layouts.field')

@section('title', 'Buat Laporan Harian')

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <h4>Buat Laporan Harian</h4>
        <p class="text-muted">Isi formulir laporan harian lapangan</p>
    </div>
</div>

<form action="{{ route('field.reports.store') }}" method="POST" enctype="multipart/form-data" id="reportForm">
    @csrf
    
    <!-- GPS Coordinates (Hidden) -->
    <input type="hidden" name="latitude" id="latitude">
    <input type="hidden" name="longitude" id="longitude">
    
    <!-- GPS Status -->
    <div class="alert alert-info" id="gpsStatus">
        <i class="bi bi-hourglass-split"></i> Menunggu lokasi GPS...
    </div>
    
    <!-- Project -->
    <div class="mb-3">
        <label for="project_id" class="form-label">Pilih Proyek *</label>
        <select class="form-select @error('project_id') is-invalid @enderror" 
                id="project_id" name="project_id" required>
            <option value="">Pilih Proyek</option>
            @foreach($projects as $project)
                <option value="{{ $project->id }}" {{ old('project_id') == $project->id ? 'selected' : '' }}>
                    {{ $project->project_name }}
                </option>
            @endforeach
        </select>
        @error('project_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    
    <!-- Tanggal Laporan -->
    <div class="mb-3">
        <label for="report_date" class="form-label">Tanggal Laporan *</label>
        <input type="date" class="form-control @error('report_date') is-invalid @enderror" 
               id="report_date" name="report_date" 
               value="{{ old('report_date', date('Y-m-d')) }}" required>
        @error('report_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    
    <!-- Aktivitas -->
    <div class="mb-3">
        <label for="activity_description" class="form-label">Deskripsi Aktivitas Hari Ini *</label>
        <textarea class="form-control @error('activity_description') is-invalid @enderror" 
                  id="activity_description" name="activity_description" rows="4" 
                  placeholder="Jelaskan pekerjaan yang dilakukan hari ini..." required>{{ old('activity_description') }}</textarea>
        @error('activity_description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    
    <!-- Kendala -->
    <div class="mb-3">
        <label for="problems" class="form-label">Kendala/Masalah (Opsional)</label>
        <textarea class="form-control @error('problems') is-invalid @enderror" 
                  id="problems" name="problems" rows="3" 
                  placeholder="Jelaskan kendala yang dihadapi (jika ada)">{{ old('problems') }}</textarea>
        @error('problems')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    
    <!-- Jumlah Pekerja -->
    <div class="mb-3">
        <label for="worker_count" class="form-label">Jumlah Pekerja *</label>
        <input type="number" class="form-control @error('worker_count') is-invalid @enderror" 
               id="worker_count" name="worker_count" 
               value="{{ old('worker_count', 0) }}" min="0" required>
        @error('worker_count')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    
    <!-- Cuaca -->
    <div class="mb-3">
        <label for="weather" class="form-label">Kondisi Cuaca *</label>
        <select class="form-select @error('weather') is-invalid @enderror" 
                id="weather" name="weather" required>
            <option value="sunny" {{ old('weather') === 'sunny' ? 'selected' : '' }}>
                ☀️ Cerah
            </option>
            <option value="cloudy" {{ old('weather') === 'cloudy' ? 'selected' : '' }}>
                ☁️ Berawan
            </option>
            <option value="rainy" {{ old('weather') === 'rainy' ? 'selected' : '' }}>
                🌧️ Hujan
            </option>
        </select>
        @error('weather')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    
    <!-- Progress Fisik -->
    <div class="mb-3">
        <label for="physical_progress_today" class="form-label">Progress Fisik Hari Ini (%) *</label>
        <input type="number" class="form-control @error('physical_progress_today') is-invalid @enderror" 
               id="physical_progress_today" name="physical_progress_today" 
               value="{{ old('physical_progress_today', 0) }}" 
               min="0" max="100" step="0.1" required>
        @error('physical_progress_today')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <small class="text-muted">Estimasi progress pekerjaan hari ini (0-100%)</small>
    </div>
    
    <!-- Upload Foto -->
    <div class="mb-3">
        <label for="photos" class="form-label">Upload Foto Progress (Maks 10 foto)</label>
        <input type="file" class="form-control @error('photos.*') is-invalid @enderror" 
               id="photos" name="photos[]" accept="image/*" multiple capture="environment">
        @error('photos.*')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <small class="text-muted">Maksimal 10 foto, ukuran masing-masing max 5MB</small>
    </div>
    
    <!-- Preview Foto -->
    <div id="photoPreview" class="row mb-3" style="display: none;"></div>
    
    <!-- Submit Button -->
    <div class="d-grid gap-2 mb-5">
        <button type="submit" class="btn btn-primary btn-lg" id="submitBtn">
            <i class="bi bi-send"></i> Kirim Laporan
        </button>
        <a href="{{ route('field.reports.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-x-circle"></i> Batal
        </a>
    </div>
</form>
@endsection

@push('scripts')
<script>
// ========================================
// GPS GEOLOCATION
// ========================================
document.addEventListener('DOMContentLoaded', function() {
    const gpsStatus = document.getElementById('gpsStatus');
    const latInput = document.getElementById('latitude');
    const lonInput = document.getElementById('longitude');
    const submitBtn = document.getElementById('submitBtn');
    
    // Cek apakah browser support Geolocation
    if ("geolocation" in navigator) {
        // Get current position
        navigator.geolocation.getCurrentPosition(
            // Success callback
            function(position) {
                const lat = position.coords.latitude;
                const lon = position.coords.longitude;
                
                // Set ke input hidden
                latInput.value = lat;
                lonInput.value = lon;
                
                // Update status
                gpsStatus.className = 'alert alert-success';
                gpsStatus.innerHTML = '<i class="bi bi-check-circle"></i> Lokasi GPS berhasil didapat: ' + 
                                     lat.toFixed(6) + ', ' + lon.toFixed(6);
            },
            // Error callback
            function(error) {
                let errorMsg = '';
                switch(error.code) {
                    case error.PERMISSION_DENIED:
                        errorMsg = 'Akses lokasi ditolak. Mohon izinkan akses lokasi.';
                        break;
                    case error.POSITION_UNAVAILABLE:
                        errorMsg = 'Informasi lokasi tidak tersedia.';
                        break;
                    case error.TIMEOUT:
                        errorMsg = 'Request lokasi timeout.';
                        break;
                    default:
                        errorMsg = 'Error tidak diketahui.';
                }
                
                gpsStatus.className = 'alert alert-warning';
                gpsStatus.innerHTML = '<i class="bi bi-exclamation-triangle"></i> ' + errorMsg + 
                                     ' Laporan akan dikirim tanpa koordinat GPS.';
            },
            // Options
            {
                enableHighAccuracy: true,
                timeout: 10000,
                maximumAge: 0
            }
        );
    } else {
        gpsStatus.className = 'alert alert-danger';
        gpsStatus.innerHTML = '<i class="bi bi-x-circle"></i> Browser tidak support GPS. Laporan akan dikirim tanpa koordinat.';
    }
});

// ========================================
// PHOTO PREVIEW
// ========================================
document.getElementById('photos').addEventListener('change', function(e) {
    const files = e.target.files;
    const preview = document.getElementById('photoPreview');
    preview.innerHTML = '';
    
    if (files.length > 0) {
        preview.style.display = 'flex';
        
        // Limit to 10 photos
        const maxFiles = Math.min(files.length, 10);
        
        for (let i = 0; i < maxFiles; i++) {
            const file = files[i];
            const reader = new FileReader();
            
            reader.onload = function(e) {
                const col = document.createElement('div');
                col.className = 'col-6 col-md-4 mb-3';
                col.innerHTML = `
                    <div class="card">
                        <img src="${e.target.result}" class="card-img-top" alt="Preview" style="height: 150px; object-fit: cover;">
                        <div class="card-body p-2">
                            <small class="text-muted">Foto ${i + 1}</small>
                        </div>
                    </div>
                `;
                preview.appendChild(col);
            };
            
            reader.readAsDataURL(file);
        }
        
        if (files.length > 10) {
            alert('Maksimal 10 foto. Foto ke-11 dan seterusnya akan diabaikan.');
        }
    } else {
        preview.style.display = 'none';
    }
});

// ========================================
// FORM VALIDATION
// ========================================
document.getElementById('reportForm').addEventListener('submit', function(e) {
    const photos = document.getElementById('photos').files;
    
    // Validate photo count
    if (photos.length > 10) {
        e.preventDefault();
        alert('Maksimal 10 foto!');
        return false;
    }
    
    // Validate photo size (5MB each)
    for (let i = 0; i < photos.length; i++) {
        if (photos[i].size > 5 * 1024 * 1024) {
            e.preventDefault();
            alert(`Foto ${i + 1} terlalu besar (max 5MB per foto)`);
            return false;
        }
    }
    
    // Show loading
    const submitBtn = document.getElementById('submitBtn');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Mengirim...';
});
</script>
@endpush