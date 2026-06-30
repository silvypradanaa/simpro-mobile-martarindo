@extends('layouts.direktur')

@section('title', 'Detail Laporan Lapangan')
@section('page-title', 'Detail Laporan Lapangan')

@section('content')
<div class="container-fluid">
    
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('direktur.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('direktur.field-reports.index') }}">Laporan Lapangan</a></li>
            <li class="breadcrumb-item active">Detail</li>
        </ol>
    </nav>

    <!-- Report Info Card -->
    <div class="card mb-3">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0">
                <i class="bi bi-file-text"></i>
                Laporan Tanggal {{ \Carbon\Carbon::parse($fieldReport->report_date)->format('d F Y') }}
            </h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <table class="table table-borderless table-sm">
                        <tr>
                            <th width="40%">Proyek:</th>
                            <td>
                                <a href="{{ route('direktur.projects.show', $fieldReport->project) }}">
                                    {{ $fieldReport->project->project_name }}
                                </a>
                            </td>
                        </tr>
                        <tr>
                            <th>Tanggal Laporan:</th>
                            <td>{{ \Carbon\Carbon::parse($fieldReport->report_date)->format('d F Y') }}</td>
                        </tr>
                        <tr>
                            <th>Pelapor:</th>
                            <td>{{ $fieldReport->reporter->name }} ({{ ucfirst($fieldReport->reporter->role) }})</td>
                        </tr>
                        <tr>
                            <th>Cuaca:</th>
                            <td>
                                @if($fieldReport->weather == 'sunny')
                                    <i class="bi bi-sun-fill text-warning"></i> Cerah
                                @elseif($fieldReport->weather == 'cloudy')
                                    <i class="bi bi-cloud-fill text-secondary"></i> Berawan
                                @elseif($fieldReport->weather == 'rainy')
                                    <i class="bi bi-cloud-rain-fill text-primary"></i> Hujan
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table table-borderless table-sm">
                        <tr>
                            <th width="40%">Jumlah Pekerja:</th>
                            <td>{{ $fieldReport->worker_count ?? '-' }} orang</td>
                        </tr>
                        <tr>
                            <th>Status Verifikasi:</th>
                            <td>
                                @if($fieldReport->verified_by)
                                    <span class="badge bg-success">
                                        <i class="bi bi-check-circle"></i> Verified
                                    </span>
                                @else
                                    <span class="badge bg-warning">
                                        <i class="bi bi-hourglass-split"></i> Pending
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @if($fieldReport->verified_by)
                        <tr>
                            <th>Diverifikasi Oleh:</th>
                            <td>{{ $fieldReport->verifier->name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Verifikasi:</th>
                            <td>{{ $fieldReport->verified_at ? \Carbon\Carbon::parse($fieldReport->verified_at)->format('d F Y H:i') : '-' }}</td>
                        </tr>
                        @endif
                        <tr>
                            <th>Dibuat:</th>
                            <td>{{ $fieldReport->created_at->format('d F Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <hr>

            <div class="row">
                <div class="col-md-12">
                    <h6>Deskripsi Aktivitas:</h6>
                    <p class="text-muted">{{ $fieldReport->activity_description }}</p>
                </div>
            </div>

            @if($fieldReport->notes)
            <div class="row">
                <div class="col-md-12">
                    <h6>Catatan:</h6>
                    <p class="text-muted">{{ $fieldReport->notes }}</p>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Photos -->
    @if($fieldReport->photos && count($fieldReport->photos) > 0)
    <div class="card">
        <div class="card-header">
            <h6 class="mb-0">
                <i class="bi bi-images"></i>
                Dokumentasi Foto ({{ count($fieldReport->photos) }})
            </h6>
        </div>
        <div class="card-body">
            <div class="row">
                @foreach($fieldReport->photos as $photo)
                <div class="col-md-3 mb-3">
                    <div class="card">
                        <img src="{{ asset('storage/' . $photo->photo_path) }}" 
                             class="card-img-top" 
                             alt="Photo"
                             style="height: 200px; object-fit: cover; cursor: pointer;"
                             data-bs-toggle="modal"
                             data-bs-target="#photoModal{{ $loop->index }}">
                        @if($photo->description)
                        <div class="card-body">
                            <p class="card-text small text-muted">{{ $photo->description }}</p>
                        </div>
                        @endif
                    </div>

                    <!-- Modal for full image -->
                    <div class="modal fade" id="photoModal{{ $loop->index }}" tabindex="-1">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Foto {{ $loop->iteration }}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body text-center">
                                    <img src="{{ asset('storage/' . $photo->photo_path) }}" 
                                         class="img-fluid" 
                                         alt="Photo">
                                    @if($photo->description)
                                    <p class="mt-3 text-muted">{{ $photo->description }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

</div>
@endsection