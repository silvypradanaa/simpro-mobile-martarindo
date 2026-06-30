@extends('layouts.field')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="container-fluid">
    
    <!-- Welcome Message -->
    <div class="alert alert-info">
        <h5>Selamat Datang, {{ auth()->user()->name }}!</h5>
        <p class="mb-0">{{ ucfirst(auth()->user()->role) }} - Dashboard Field Worker</p>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted">Proyek Assigned</h6>
                    <h3 class="text-primary">{{ $assignedProjects->count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted">Total Laporan</h6>
                    <h3 class="text-info">{{ $totalReports }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted">Verified</h6>
                    <h3 class="text-success">{{ $verifiedReports }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted">Pending</h6>
                    <h3 class="text-warning">{{ $pendingReports }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- 👇 TAMBAHKAN INI - Fund Request Statistics -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">
                <i class="bi bi-wallet2"></i>
                Pengajuan Dana Saya
                @if($newApprovedCount > 0)
                <span class="badge bg-danger float-end">{{ $newApprovedCount }} Baru Disetujui!</span>
                @endif
            </h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <div class="text-center p-3 border rounded">
                        <h6 class="text-muted">Total Pengajuan</h6>
                        <h3 class="text-primary">{{ $fundRequestStats['total'] }}</h3>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center p-3 border rounded">
                        <h6 class="text-muted">Pending</h6>
                        <h3 class="text-warning">{{ $fundRequestStats['pending'] }}</h3>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center p-3 border rounded">
                        <h6 class="text-muted">Approved</h6>
                        <h3 class="text-success">{{ $fundRequestStats['approved'] }}</h3>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center p-3 border rounded">
                        <h6 class="text-muted">Total Dana Approved</h6>
                        <h4 class="text-success">Rp {{ number_format($fundRequestStats['total_amount_approved'], 0, ',', '.') }}</h4>
                    </div>
                </div>
            </div>

            <!-- Recent Fund Requests -->
            @if($recentFundRequests->count() > 0)
            <div class="mt-3">
                <h6 class="mb-2">Pengajuan Dana Terbaru:</h6>
                <div class="table-responsive">
                    <table class="table table-sm table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Proyek</th>
                                <th>Jumlah</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentFundRequests as $fundRequest)
                            <tr>
                                <td>{{ $fundRequest->request_date->format('d/m/Y') }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($fundRequest->project->project_name, 25) }}</td>
                                <td>Rp {{ number_format($fundRequest->amount, 0, ',', '.') }}</td>
                                <td>{!! $fundRequest->status_badge !!}</td>
                                <td>
                                    <a href="{{ route('field.fund-requests.show', $fundRequest) }}" class="btn btn-sm btn-info">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

            <div class="mt-3 text-center">
                <a href="{{ route('field.fund-requests.index') }}" class="btn btn-primary">
                    <i class="bi bi-wallet2"></i> Lihat Semua Pengajuan
                </a>
                <a href="{{ route('field.fund-requests.create') }}" class="btn btn-success">
                    <i class="bi bi-plus-circle"></i> Ajukan Dana Baru
                </a>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Quick Actions</h5>
        </div>
        <div class="card-body text-center">
            <a href="{{ route('field.reports.create') }}" class="btn btn-primary btn-lg me-2">
                <i class="bi bi-plus-circle"></i> Buat Laporan Baru
            </a>
            <a href="{{ route('field.fund-requests.create') }}" class="btn btn-success btn-lg">
                <i class="bi bi-wallet2"></i> Ajukan Dana
            </a>
        </div>
    </div>

    <!-- Assigned Projects -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Proyek yang Di-Assign</h5>
        </div>
        <div class="card-body">
            @if($assignedProjects->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Kode Proyek</th>
                            <th>Nama Proyek</th>
                            <th>Klien</th>
                            <th>Status</th>
                            <th>Progress</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($assignedProjects as $project)
                        <tr>
                            <td><strong>{{ $project->project_code }}</strong></td>
                            <td>{{ $project->project_name }}</td>
                            <td>{{ $project->client_agency }}</td>
                            <td>
                                @if($project->status == 'planning')
                                    <span class="badge bg-secondary">Planning</span>
                                @elseif($project->status == 'ongoing')
                                    <span class="badge bg-primary">Ongoing</span>
                                @elseif($project->status == 'completed')
                                    <span class="badge bg-success">Completed</span>
                                @endif
                            </td>
                            <td>
                                <div class="progress" style="height: 20px;">
                                    <div class="progress-bar bg-success" role="progressbar" 
                                         style="width: {{ $project->physical_progress }}%">
                                        {{ $project->physical_progress }}%
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <p class="text-muted text-center">Anda belum di-assign ke proyek manapun.</p>
            @endif
        </div>
    </div>

    <!-- Recent Field Reports -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Laporan Lapangan Terbaru</h5>
        </div>
        <div class="card-body">
            @if($recentReports->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Proyek</th>
                            <th>Aktivitas</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentReports as $report)
                        <tr>
                            <td>{{ $report->report_date->format('d/m/Y') }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($report->project->project_name, 30) }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($report->activity_description, 40) }}</td>
                            <td>
                                @if($report->verified_by)
                                    <span class="badge bg-success">Verified</span>
                                @else
                                    <span class="badge bg-warning">Pending</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('field.reports.show', $report) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <p class="text-muted text-center">Belum ada laporan.</p>
            @endif
        </div>
    </div>

</div>
@endsection