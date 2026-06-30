@extends('layouts.direktur')

@section('title', 'Laporan Lapangan')
@section('page-title', 'Laporan Lapangan')

@section('content')
<div class="container-fluid">
    
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="card-title mb-0">Semua Laporan Lapangan</h5>
                <span class="badge bg-secondary">View Only</span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Proyek</th>
                            <th>Pelapor</th>
                            <th>Aktivitas</th>
                            <th>Cuaca</th>
                            <th>Jumlah Pekerja</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reports as $report)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($report->report_date)->format('d/m/Y') }}</td>
                            <td>
                                <a href="{{ route('direktur.projects.show', $report->project_id) }}" class="text-decoration-none">
                                    {{ \Illuminate\Support\Str::limit($report->project->project_name, 30) }}
                                </a>
                            </td>
                            <td>{{ $report->reporter->name }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($report->activity_description, 50) }}</td>
                            <td>
                                @if($report->weather == 'sunny')
                                    <i class="bi bi-sun-fill text-warning"></i> Cerah
                                @elseif($report->weather == 'cloudy')
                                    <i class="bi bi-cloud-fill text-secondary"></i> Berawan
                                @elseif($report->weather == 'rainy')
                                    <i class="bi bi-cloud-rain-fill text-primary"></i> Hujan
                                @endif
                            </td>
                            <td class="text-center">{{ $report->worker_count ?? '-' }}</td>
                            <td class="text-center">
                                @if($report->verified_by)
                                    <span class="badge bg-success">
                                        <i class="bi bi-check-circle"></i> Verified
                                    </span>
                                @else
                                    <span class="badge bg-warning">
                                        <i class="bi bi-hourglass-split"></i> Pending
                                    </span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('direktur.field-reports.show', $report) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Belum ada laporan</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-3">
                {{ $reports->links() }}
            </div>
        </div>
    </div>

</div>
@endsection