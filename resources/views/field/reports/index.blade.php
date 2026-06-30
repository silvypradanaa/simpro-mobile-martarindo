@extends('layouts.field')

@section('title', 'Laporan Saya')

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <h4>Laporan Saya</h4>
        <p class="text-muted">Riwayat laporan lapangan yang sudah dibuat</p>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="mb-3">
    <a href="{{ route('field.reports.create') }}" class="btn btn-primary w-100">
        <i class="bi bi-plus-circle"></i> Buat Laporan Harian Baru
    </a>
</div>

@forelse($reports as $report)
<div class="card mb-3">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start mb-2">
            <div>
                <h6 class="mb-1">{{ $report->project->project_name }}</h6>
                <small class="text-muted">
                    <i class="bi bi-calendar"></i> {{ $report->report_date->format('d M Y') }}
                </small>
            </div>
            <div>
                @if($report->verified_at)
                    <span class="badge bg-success">Terverifikasi</span>
                @else
                    <span class="badge bg-warning">Pending</span>
                @endif
            </div>
        </div>
        
        <p class="mb-2 small">{{ Str::limit($report->activity_description, 100) }}</p>
        
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <span class="badge bg-secondary">
                    <i class="bi bi-people"></i> {{ $report->worker_count }} pekerja
                </span>
                <span class="badge bg-info">
                    @if($report->weather === 'sunny')
                        <i class="bi bi-sun"></i> Cerah
                    @elseif($report->weather === 'rainy')
                        <i class="bi bi-cloud-rain"></i> Hujan
                    @else
                        <i class="bi bi-cloud"></i> Berawan
                    @endif
                </span>
            </div>
            <div>
                <a href="{{ route('field.reports.show', $report) }}" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-eye"></i> Detail
                </a>
            </div>
        </div>
        
        @if($report->photos->count() > 0)
        <div class="mt-2">
            <small class="text-muted">
                <i class="bi bi-images"></i> {{ $report->photos->count() }} foto
            </small>
        </div>
        @endif
    </div>
</div>
@empty
<div class="card">
    <div class="card-body text-center py-5">
        <i class="bi bi-clipboard-x" style="font-size: 3rem; color: #ccc;"></i>
        <p class="text-muted mt-3">Belum ada laporan</p>
        <a href="{{ route('field.reports.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Buat Laporan Pertama
        </a>
    </div>
</div>
@endforelse
@endsection