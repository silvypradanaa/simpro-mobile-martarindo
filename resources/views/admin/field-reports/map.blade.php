@extends('layouts.admin')

@section('title', 'Peta Lokasi Laporan')

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <h2>Peta Lokasi Laporan</h2>
        <p class="text-muted">Visualisasi semua lokasi laporan lapangan di peta</p>
    </div>
</div>

<!-- Filter -->
<div class="card mb-3">
    <div class="card-body">
        <form action="{{ route('admin.field-reports.map') }}" method="GET" class="row g-3">
            <div class="col-md-5">
                <label for="project_id" class="form-label">Filter by Proyek</label>
                <select class="form-select" id="project_id" name="project_id" onchange="this.form.submit()">
                    <option value="">Semua Proyek</option>
                    @php
                        $projects = \App\Models\Project::all();
                    @endphp
                    @foreach($projects as $project)
                        <option value="{{ $project->id }}" 
                                {{ request('project_id') == $project->id ? 'selected' : '' }}>
                            {{ $project->project_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="date_from" class="form-label">Dari Tanggal</label>
                <input type="date" class="form-control" id="date_from" name="date_from" 
                       value="{{ request('date_from') }}" onchange="this.form.submit()">
            </div>
            <div class="col-md-3">
                <label for="date_to" class="form-label">Sampai Tanggal</label>
                <input type="date" class="form-control" id="date_to" name="date_to" 
                       value="{{ request('date_to') }}" onchange="this.form.submit()">
            </div>
            <div class="col-md-1">
                <label class="form-label">&nbsp;</label>
                <a href="{{ route('admin.field-reports.map') }}" class="btn btn-secondary w-100">
                    <i class="bi bi-x-circle"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Map Container -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>
            <i class="bi bi-map"></i> Peta Lokasi ({{ $reports->count() }} laporan)
        </span>
        <a href="{{ route('admin.field-reports.index') }}" class="btn btn-sm btn-secondary">
            <i class="bi bi-list"></i> List View
        </a>
    </div>
    <div class="card-body p-0">
        <div id="mapAll" style="height: 600px; width: 100%;"></div>
    </div>
</div>

<!-- Legend -->
<div class="card mt-3">
    <div class="card-header">Legend Proyek</div>
    <div class="card-body">
        <div class="row">
            @php
                $colors = ['#E74C3C', '#3498DB', '#27AE60', '#F39C12', '#9B59B6', '#1ABC9C', '#E67E22', '#34495E'];
                $projectColors = [];
                foreach($reports->pluck('project')->unique('id') as $index => $project) {
                    $projectColors[$project->id] = $colors[$index % count($colors)];
                }
            @endphp
            
            @foreach($reports->pluck('project')->unique('id') as $project)
            <div class="col-md-4 mb-2">
                <div class="d-flex align-items-center">
                    <div style="width: 20px; height: 20px; background-color: {{ $projectColors[$project->id] ?? '#95A5A6' }}; border-radius: 50%; margin-right: 10px;"></div>
                    <span>{{ $project->project_name }}</span>
                </div>
            </div>
            @endforeach
            
            @if($reports->count() === 0)
            <div class="col-12">
                <p class="text-muted mb-0">Belum ada laporan dengan data GPS</p>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Info Box -->
<div class="alert alert-info mt-3">
    <i class="bi bi-info-circle"></i> 
    <strong>Cara Menggunakan:</strong>
    <ul class="mb-0 mt-2">
        <li>Klik marker untuk melihat detail laporan</li>
        <li>Zoom in/out dengan scroll mouse atau tombol +/-</li>
        <li>Drag untuk menggeser peta</li>
        <li>Filter berdasarkan proyek atau rentang tanggal</li>
    </ul>
</div>
@endsection

@push('styles')
<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endpush

@push('scripts')
<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
// ========================================
// INITIALIZE MAP
// ========================================
@php
    // Get center point (average of all coordinates)
    $latitudes = $reports->pluck('latitude')->filter();
    $longitudes = $reports->pluck('longitude')->filter();
    
    if($latitudes->count() > 0) {
        $centerLat = $latitudes->avg();
        $centerLon = $longitudes->avg();
        $zoom = 12;
    } else {
        // Default: Surabaya
        $centerLat = -7.250445;
        $centerLon = 112.768845;
        $zoom = 11;
    }
@endphp

var map = L.map('mapAll').setView([{{ $centerLat }}, {{ $centerLon }}], {{ $zoom }});

// Add tile layer
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap contributors',
    maxZoom: 19
}).addTo(map);

// ========================================
// ADD MARKERS
// ========================================
@php
    $colors = ['#E74C3C', '#3498DB', '#27AE60', '#F39C12', '#9B59B6', '#1ABC9C', '#E67E22', '#34495E'];
    $projectColors = [];
    foreach($reports->pluck('project')->unique('id') as $index => $project) {
        $projectColors[$project->id] = $colors[$index % count($colors)];
    }
@endphp

var markers = [];

@foreach($reports as $report)
    @if($report->latitude && $report->longitude)
        // Custom icon with project color
        var icon{{ $report->id }} = L.divIcon({
            className: 'custom-marker',
            html: '<div style="background-color: {{ $projectColors[$report->project_id] ?? "#95A5A6" }}; width: 25px; height: 25px; border-radius: 50%; border: 3px solid white; box-shadow: 0 2px 5px rgba(0,0,0,0.3);"></div>',
            iconSize: [25, 25],
            iconAnchor: [12, 12]
        });
        
        // Add marker
        var marker{{ $report->id }} = L.marker(
            [{{ $report->latitude }}, {{ $report->longitude }}],
            { icon: icon{{ $report->id }} }
        ).addTo(map);
        
        // Popup content
        var popupContent = `
            <div style="min-width: 250px;">
                <h6 style="margin-bottom: 10px; color: {{ $projectColors[$report->project_id] ?? "#95A5A6" }};">
                    <i class="bi bi-folder"></i> {{ $report->project->project_name }}
                </h6>
                <p style="margin-bottom: 5px;">
                    <strong><i class="bi bi-calendar"></i> Tanggal:</strong><br>
                    {{ $report->report_date->format('d F Y') }}
                </p>
                <p style="margin-bottom: 5px;">
                    <strong><i class="bi bi-person"></i> Dilaporkan:</strong><br>
                    {{ $report->reporter->name }}
                </p>
                <p style="margin-bottom: 5px;">
                    <strong><i class="bi bi-clipboard"></i> Aktivitas:</strong><br>
                    {{ Str::limit($report->activity_description, 80) }}
                </p>
                <p style="margin-bottom: 5px;">
                    <strong><i class="bi bi-people"></i> Pekerja:</strong> {{ $report->worker_count }} orang
                </p>
                <p style="margin-bottom: 10px;">
                    <strong><i class="bi bi-graph-up"></i> Progress:</strong> {{ $report->physical_progress_today }}%
                </p>
                @if($report->verified_at)
                    <span class="badge bg-success">✓ Terverifikasi</span>
                @else
                    <span class="badge bg-warning">⏱ Pending</span>
                @endif
                <hr style="margin: 10px 0;">
                <a href="{{ route('admin.field-reports.show', $report) }}" 
                   class="btn btn-sm btn-primary w-100" target="_blank">
                    <i class="bi bi-eye"></i> Lihat Detail
                </a>
            </div>
        `;
        
        marker{{ $report->id }}.bindPopup(popupContent);
        markers.push(marker{{ $report->id }});
    @endif
@endforeach

// ========================================
// FIT BOUNDS (show all markers)
// ========================================
@if($reports->count() > 0)
    var group = new L.featureGroup(markers);
    map.fitBounds(group.getBounds().pad(0.1));
@endif

// ========================================
// FULLSCREEN CONTROL (Optional)
// ========================================
// Add scale
L.control.scale({ position: 'bottomleft' }).addTo(map);

console.log('Map initialized with {{ $reports->count() }} markers');
</script>
@endpush