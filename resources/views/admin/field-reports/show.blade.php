@extends('layouts.admin')

@section('title', 'Detail Laporan')

@section('content')
<div class="row">
    <div class="col-12">
        <h2>Detail Laporan Lapangan</h2>
        <p class="text-muted">{{ $fieldReport->project->project_name }}</p>
    </div>
</div>

<div class="row">
    <!-- Info Laporan -->
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Informasi Laporan</span>
                <div>
                    @if($fieldReport->verified_at)
                        <span class="badge bg-success">Terverifikasi</span>
                    @else
                        <span class="badge bg-warning">Pending</span>
                    @endif
                </div>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="200">Tanggal Laporan</th>
                        <td>{{ $fieldReport->report_date->format('d F Y') }}</td>
                    </tr>
                    <tr>
                        <th>Proyek</th>
                        <td>{{ $fieldReport->project->project_name }}</td>
                    </tr>
                    <tr>
                        <th>Dilaporkan Oleh</th>
                        <td>
                            {{ $fieldReport->reporter->name }}
                            <span class="badge bg-secondary">{{ strtoupper($fieldReport->reporter->role) }}</span>
                        </td>
                    </tr>
                    <tr>
                        <th>Jumlah Pekerja</th>
                        <td>{{ $fieldReport->worker_count }} orang</td>
                    </tr>
                    <tr>
                        <th>Kondisi Cuaca</th>
                        <td>
                            @if($fieldReport->weather === 'sunny')
                                ☀️ Cerah
                            @elseif($fieldReport->weather === 'rainy')
                                🌧️ Hujan
                            @else
                                ☁️ Berawan
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Progress Fisik</th>
                        <td>{{ $fieldReport->physical_progress_today }}%</td>
                    </tr>
                    <tr>
                        <th>Koordinat GPS</th>
                        <td>
                            @if($fieldReport->latitude && $fieldReport->longitude)
                                <span class="badge bg-success">
                                    <i class="bi bi-geo-alt-fill"></i> 
                                    {{ $fieldReport->latitude }}, {{ $fieldReport->longitude }}
                                </span>
                            @else
                                <span class="text-muted">Tidak ada data GPS</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>
        
        <!-- Aktivitas -->
        <div class="card mb-3">
            <div class="card-header">Deskripsi Aktivitas</div>
            <div class="card-body">
                <p>{{ $fieldReport->activity_description }}</p>
            </div>
        </div>
        
        <!-- Kendala -->
        @if($fieldReport->problems)
        <div class="card mb-3">
            <div class="card-header">Kendala/Masalah</div>
            <div class="card-body">
                <p>{{ $fieldReport->problems }}</p>
            </div>
        </div>
        @endif
        
        <!-- Foto Progress -->
        @if($fieldReport->photos->count() > 0)
        <div class="card mb-3">
            <div class="card-header">Foto Progress ({{ $fieldReport->photos->count() }} foto)</div>
            <div class="card-body">
                <div class="row">
                    @foreach($fieldReport->photos as $photo)
                    <div class="col-md-4 mb-3">
                        <a href="{{ $photo->photo_url }}" target="_blank">
                            <img src="{{ $photo->photo_url }}" class="img-fluid rounded" 
                                 alt="Foto {{ $loop->iteration }}" 
                                 style="width: 100%; height: 200px; object-fit: cover; cursor: pointer;">
                        </a>
                        @if($photo->caption)
                        <small class="text-muted d-block mt-1">{{ $photo->caption }}</small>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>
    
    <!-- Sidebar -->
    <div class="col-md-4">
        <!-- Map -->
        @if($fieldReport->latitude && $fieldReport->longitude)
        <div class="card mb-3">
            <div class="card-header">Lokasi GPS</div>
            <div class="card-body p-0">
                <div id="map" style="height: 300px;"></div>
            </div>
        </div>
        @endif
        
        <!-- Verifikasi -->
        @if(!$fieldReport->verified_at)
        <div class="card mb-3">
            <div class="card-header">Verifikasi Laporan</div>
            <div class="card-body">
                <form action="{{ route('admin.field-reports.verify', $fieldReport) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="notes" class="form-label">Catatan</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3" 
                                  placeholder="Tambahkan catatan (opsional)"></textarea>
                    </div>
                    <button type="submit" class="btn btn-success w-100">
                        <i class="bi bi-check-circle"></i> Verifikasi Laporan
                    </button>
                </form>
            </div>
        </div>
        @else
        <div class="card mb-3">
            <div class="card-header bg-success text-white">Status Verifikasi</div>
            <div class="card-body">
                <p class="mb-2"><strong>Diverifikasi oleh:</strong><br>{{ $fieldReport->verifier->name }}</p>
                <p class="mb-2"><strong>Tanggal:</strong><br>{{ $fieldReport->verified_at->format('d M Y H:i') }}</p>
                @if($fieldReport->notes)
                <p class="mb-0"><strong>Catatan:</strong><br>{{ $fieldReport->notes }}</p>
                @endif
            </div>
        </div>
        @endif
        
        <!-- Back Button -->
        <a href="{{ route('admin.field-reports.index') }}" class="btn btn-secondary w-100">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>
@endsection

@push('styles')
<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endpush

@push('scripts')
<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

@if($fieldReport->latitude && $fieldReport->longitude)
<script>
// Initialize map
var map = L.map('map').setView([{{ $fieldReport->latitude }}, {{ $fieldReport->longitude }}], 16);

// Add tile layer
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap contributors'
}).addTo(map);

// Add marker
L.marker([{{ $fieldReport->latitude }}, {{ $fieldReport->longitude }}])
    .addTo(map)
    .bindPopup('<strong>{{ $fieldReport->project->project_name }}</strong><br>{{ $fieldReport->report_date->format("d M Y") }}')
    .openPopup();
</script>
@endif
@endpush