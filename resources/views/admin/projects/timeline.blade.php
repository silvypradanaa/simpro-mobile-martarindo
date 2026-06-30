@extends('layouts.admin')

@section('title', 'Timeline Progress Proyek')

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <h2>Timeline Progress Proyek</h2>
        <p class="text-muted">{{ $project->project_name }}</p>
    </div>
</div>

<!-- Project Info Summary -->
<div class="row mb-3">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h4 class="mb-0">{{ $reports->count() }}</h4>
                <small class="text-muted">Total Laporan</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h4 class="mb-0">{{ $project->physical_progress }}%</h4>
                <small class="text-muted">Progress Fisik</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h4 class="mb-0">
                    {{ $project->start_date->diffInDays($project->end_date) }} hari
                </h4>
                <small class="text-muted">Durasi Proyek</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                @php
                    $today = now();
                    $daysLeft = $today->diffInDays($project->end_date, false);
                @endphp
                <h4 class="mb-0 {{ $daysLeft < 0 ? 'text-danger' : '' }}">
                    {{ abs($daysLeft) }} hari
                </h4>
                <small class="text-muted">
                    {{ $daysLeft < 0 ? 'Terlambat' : 'Tersisa' }}
                </small>
            </div>
        </div>
    </div>
</div>

<!-- Progress Chart -->
<div class="card mb-3">
    <div class="card-header">
        <i class="bi bi-graph-up"></i> Grafik Progress Kumulatif
    </div>
    <div class="card-body">
        <canvas id="progressChart" height="80"></canvas>
    </div>
</div>

<!-- Timeline -->
<div class="card mb-3">
    <div class="card-header">
        <i class="bi bi-clock-history"></i> Timeline Laporan ({{ $reports->count() }} laporan)
    </div>
    <div class="card-body">
        @if($reports->count() > 0)
        <div class="timeline">
            @foreach($reports as $report)
            <div class="timeline-item mb-4">
                <div class="row">
                    <!-- Date Badge -->
                    <div class="col-md-2">
                        <div class="timeline-date">
                            <div class="badge bg-primary p-3">
                                <div style="font-size: 1.5rem; font-weight: bold;">
                                    {{ $report->report_date->format('d') }}
                                </div>
                                <div style="font-size: 0.875rem;">
                                    {{ $report->report_date->format('M Y') }}
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Content -->
                    <div class="col-md-10">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <h6 class="mb-1">
                                            <i class="bi bi-person-badge"></i> {{ $report->reporter->name }}
                                            <span class="badge bg-secondary">{{ strtoupper($report->reporter->role) }}</span>
                                        </h6>
                                        <small class="text-muted">
                                            <i class="bi bi-clock"></i> {{ $report->created_at->format('H:i') }} WIB
                                        </small>
                                    </div>
                                    <div>
                                        <span class="badge bg-info">
                                            <i class="bi bi-graph-up"></i> +{{ $report->physical_progress_today }}%
                                        </span>
                                        @if($report->verified_at)
                                            <span class="badge bg-success">
                                                <i class="bi bi-check-circle"></i> Verified
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                
                                <p class="mb-2"><strong>Aktivitas:</strong> {{ $report->activity_description }}</p>
                                
                                @if($report->problems)
                                <div class="alert alert-warning py-2 mb-2">
                                    <strong><i class="bi bi-exclamation-triangle"></i> Kendala:</strong> {{ $report->problems }}
                                </div>
                                @endif
                                
                                <div class="row mb-2">
                                    <div class="col-md-4">
                                        <small class="text-muted">
                                            <i class="bi bi-people"></i> Pekerja: <strong>{{ $report->worker_count }} orang</strong>
                                        </small>
                                    </div>
                                    <div class="col-md-4">
                                        <small class="text-muted">
                                            <i class="bi bi-cloud"></i> Cuaca: 
                                            <strong>
                                                @if($report->weather === 'sunny') ☀️ Cerah
                                                @elseif($report->weather === 'rainy') 🌧️ Hujan
                                                @else ☁️ Berawan
                                                @endif
                                            </strong>
                                        </small>
                                    </div>
                                    <div class="col-md-4">
                                        @if($report->latitude && $report->longitude)
                                        <small class="text-muted">
                                            <i class="bi bi-geo-alt-fill text-success"></i> GPS: 
                                            <strong>{{ number_format($report->latitude, 6) }}, {{ number_format($report->longitude, 6) }}</strong>
                                        </small>
                                        @endif
                                    </div>
                                </div>
                                
                                <!-- Photos -->
                                @if($report->photos->count() > 0)
                                <div class="mt-3">
                                    <strong class="d-block mb-2">
                                        <i class="bi bi-images"></i> Foto Progress ({{ $report->photos->count() }})
                                    </strong>
                                    <div class="row">
                                        @foreach($report->photos->take(4) as $photo)
                                        <div class="col-6 col-md-3 mb-2">
                                            <a href="{{ $photo->photo_url }}" target="_blank">
                                                <img src="{{ $photo->photo_url }}" 
                                                     class="img-fluid rounded" 
                                                     style="width: 100%; height: 120px; object-fit: cover; cursor: pointer;"
                                                     alt="Foto {{ $loop->iteration }}">
                                            </a>
                                        </div>
                                        @endforeach
                                        
                                        @if($report->photos->count() > 4)
                                        <div class="col-6 col-md-3 mb-2">
                                            <a href="{{ route('admin.field-reports.show', $report) }}" 
                                               class="d-flex align-items-center justify-content-center bg-light rounded" 
                                               style="height: 120px; text-decoration: none;">
                                                <div class="text-center">
                                                    <i class="bi bi-plus-circle" style="font-size: 2rem;"></i>
                                                    <div>+{{ $report->photos->count() - 4 }} foto</div>
                                                </div>
                                            </a>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                                @endif
                                
                                <div class="mt-3">
                                    <a href="{{ route('admin.field-reports.show', $report) }}" 
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i> Lihat Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-5">
            <i class="bi bi-clipboard-x" style="font-size: 3rem; color: #ccc;"></i>
            <p class="text-muted mt-3">Belum ada laporan untuk proyek ini</p>
        </div>
        @endif
    </div>
</div>

<!-- Back Button -->
<div class="mb-3">
    <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali ke List Proyek
    </a>
</div>
@endsection

@push('styles')
<style>
.timeline {
    position: relative;
    padding-left: 0;
}

.timeline-item {
    position: relative;
}

.timeline-date {
    text-align: center;
}

.timeline-date .badge {
    display: inline-block;
    min-width: 80px;
}

@media (min-width: 768px) {
    .timeline::before {
        content: '';
        position: absolute;
        left: 12%;
        top: 0;
        bottom: 0;
        width: 2px;
        background: #e0e0e0;
    }
    
    .timeline-item::before {
        content: '';
        position: absolute;
        left: 12%;
        top: 30px;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: #3498DB;
        border: 3px solid white;
        box-shadow: 0 0 0 2px #3498DB;
        z-index: 1;
        transform: translateX(-50%);
    }
}
</style>
@endpush

@push('scripts')
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
// Progress Chart
const ctx = document.getElementById('progressChart').getContext('2d');

const chartData = {
    labels: [
        @foreach($progressData as $data)
            '{{ $data["date"] }}',
        @endforeach
    ],
    datasets: [{
        label: 'Progress Kumulatif (%)',
        data: [
            @foreach($progressData as $data)
                {{ $data["progress"] }},
            @endforeach
        ],
        borderColor: '#3498DB',
        backgroundColor: 'rgba(52, 152, 219, 0.1)',
        borderWidth: 2,
        fill: true,
        tension: 0.4
    }]
};

new Chart(ctx, {
    type: 'line',
    data: chartData,
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                display: true,
                position: 'top'
            },
            tooltip: {
                mode: 'index',
                intersect: false,
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                max: 100,
                ticks: {
                    callback: function(value) {
                        return value + '%';
                    }
                }
            },
            x: {
                grid: {
                    display: false
                }
            }
        }
    }
});
</script>
@endpush