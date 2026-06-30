@extends('layouts.admin')

@section('title', 'Laporan Lapangan')

@section('content')
<div class="row">
    <div class="col-12">
        <h2>Laporan Lapangan</h2>
        <p class="text-muted">Kelola semua laporan lapangan dari supervisor/mandor</p>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<!-- Filter -->
<div class="card mb-3">
    <div class="card-body">
        <form action="{{ route('admin.field-reports.index') }}" method="GET" class="row g-3">
            <div class="col-md-4">
                <label for="project_id" class="form-label">Filter by Proyek</label>
                <select class="form-select" id="project_id" name="project_id">
                    <option value="">Semua Proyek</option>
                    @foreach($projects as $project)
                        <option value="{{ $project->id }}" 
                                {{ request('project_id') == $project->id ? 'selected' : '' }}>
                            {{ $project->project_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label for="date" class="form-label">Filter by Tanggal</label>
                <input type="date" class="form-control" id="date" name="date" 
                       value="{{ request('date') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">&nbsp;</label>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i> Filter
                    </button>
                    <a href="{{ route('admin.field-reports.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Reset
                    </a>
                    <a href="{{ route('admin.field-reports.map') }}" class="btn btn-success">
                        <i class="bi bi-map"></i> Map View
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Filter & Generate Report -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <h5 class="card-title mb-3">📄 Generate Laporan Harian</h5>
        <form method="POST" action="{{ route('admin.field-reports.generate-daily-report') }}" target="_blank">
            @csrf
            <div class="row align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Tanggal Laporan</label>
                    <input type="date" name="report_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Proyek (Opsional)</label>
                    <select name="project_id" class="form-select">
                        <option value="">Semua Proyek</option>
                        @foreach(\App\Models\Project::orderBy('project_name')->get() as $proj)
                            <option value="{{ $proj->id }}">{{ $proj->project_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-danger w-100">
                        <i class="bi bi-file-pdf"></i> Download Laporan Harian
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- List Laporan -->
<div class="card">
    <div class="card-header">
        <span>Daftar Laporan ({{ $reports->count() }} laporan)</span>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Proyek</th>
                        <th>Dilaporkan Oleh</th>
                        <th>Aktivitas</th>
                        <th>Pekerja</th>
                        <th>Progress</th>
                        <th>GPS</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reports as $report)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $report->report_date->format('d M Y') }}</td>
                        <td>
                            <strong>{{ $report->project->project_name }}</strong>
                        </td>
                        <td>
                            {{ $report->reporter->name }}
                            <br>
                            <small class="text-muted">{{ strtoupper($report->reporter->role) }}</small>
                        </td>
                        <td>
                            <small>{{ Str::limit($report->activity_description, 50) }}</small>
                            @if($report->photos->count() > 0)
                                <br><span class="badge bg-secondary">
                                    <i class="bi bi-images"></i> {{ $report->photos->count() }} foto
                                </span>
                            @endif
                        </td>
                        <td>{{ $report->worker_count }} orang</td>
                        <td>{{ $report->physical_progress_today }}%</td>
                        <td>
                            @if($report->latitude && $report->longitude)
                                <span class="badge bg-success">
                                    <i class="bi bi-geo-alt-fill"></i> Ada
                                </span>
                            @else
                                <span class="badge bg-secondary">-</span>
                            @endif
                        </td>
                        <td>
                            @if($report->verified_at)
                                <span class="badge bg-success">Terverifikasi</span>
                                <br>
                                <small class="text-muted">{{ $report->verified_at->format('d M') }}</small>
                            @else
                                <span class="badge bg-warning">Pending</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.field-reports.show', $report) }}" 
                               class="btn btn-sm btn-info text-white">
                                <i class="bi bi-eye"></i>
                            </a>
                            @if(!$report->verified_at)
                            <button type="button" class="btn btn-sm btn-success" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#verifyModal{{ $report->id }}">
                                <i class="bi bi-check-circle"></i>
                            </button>
                            @endif
                        </td>
                    </tr>
                    
                    <!-- Verify Modal -->
                    @if(!$report->verified_at)
                    <div class="modal fade" id="verifyModal{{ $report->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Verifikasi Laporan</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form action="{{ route('admin.field-reports.verify', $report) }}" method="POST">
                                    @csrf
                                    <div class="modal-body">
                                        <p>Verifikasi laporan dari <strong>{{ $report->reporter->name }}</strong> 
                                           tanggal <strong>{{ $report->report_date->format('d M Y') }}</strong>?</p>
                                        <div class="mb-3">
                                            <label for="notes" class="form-label">Catatan (Opsional)</label>
                                            <textarea class="form-control" id="notes" name="notes" rows="3" 
                                                      placeholder="Tambahkan catatan jika perlu"></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-success">
                                            <i class="bi bi-check-circle"></i> Verifikasi
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endif
                    
                    @empty
                    <tr>
                        <td colspan="10" class="text-center text-muted">Belum ada laporan</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection