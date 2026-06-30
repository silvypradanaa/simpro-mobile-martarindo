@extends('layouts.direktur')

@section('title', 'Dashboard Direktur')
@section('page-title', 'Dashboard Eksekutif')

@section('content')
<div class="container-fluid">

    {{-- Summary Cards --}}
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card stat-card primary">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Proyek</h6>
                        <h2 class="mb-0">{{ $totalProjects }}</h2>
                    </div>
                    <i class="bi bi-folder-fill text-primary" style="font-size:3rem;opacity:.3"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card warning">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Proyek Ongoing</h6>
                        <h2 class="mb-0">{{ $ongoingProjects }}</h2>
                    </div>
                    <i class="bi bi-hourglass-split text-warning" style="font-size:3rem;opacity:.3"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card success">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Proyek Selesai</h6>
                        <h2 class="mb-0">{{ $completedProjects }}</h2>
                    </div>
                    <i class="bi bi-check-circle-fill text-success" style="font-size:3rem;opacity:.3"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card info">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Laporan Lapangan</h6>
                        <h2 class="mb-0">{{ $totalFieldReports }}</h2>
                    </div>
                    <i class="bi bi-file-text-fill text-info" style="font-size:3rem;opacity:.3"></i>
                </div>
            </div>
        </div>
    </div>
    
<a href="{{ route('direktur.executive-summary') }}" class="btn btn-danger" target="_blank">
    <i class="bi bi-file-pdf"></i> Download Executive Summary
</a>
    {{-- Notif Dokumen --}}
    @if($expiredDocuments->count() > 0 || $expiringDocuments->count() > 0)
    <div class="row mb-4">
        <div class="col-12">
            @if($expiredDocuments->count() > 0)
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-x-circle-fill fs-5 me-2"></i>
                <strong>❌ {{ $expiredDocuments->count() }} Dokumen Sudah Kadaluarsa!</strong>
                <ul class="mb-2 mt-1">
                    @foreach($expiredDocuments as $doc)
                    <li>
                        <strong>{{ $doc->document_name }}</strong>
                        <span class="badge bg-danger ms-1">
                            Expired {{ \Carbon\Carbon::parse($doc->expiry_date)->format('d M Y') }}
                        </span>
                    </li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            @if($expiringDocuments->count() > 0)
            <div class="alert alert-warning alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle-fill fs-5 me-2"></i>
                <strong>⚠️ {{ $expiringDocuments->count() }} Dokumen Segera Kadaluarsa!</strong>
                <ul class="mb-2 mt-1">
                    @foreach($expiringDocuments as $doc)
                    <li>
                        <strong>{{ $doc->document_name }}</strong>
                        <span class="badge bg-warning text-dark ms-1">
                            {{ \Carbon\Carbon::parse($doc->expiry_date)->diffInDays(now()) }} hari lagi
                            ({{ \Carbon\Carbon::parse($doc->expiry_date)->format('d M Y') }})
                        </span>
                    </li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif
        </div>
    </div>
    @endif

    {{-- Financial Summary --}}
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title text-muted mb-3">Total Pendapatan</h6>
                    <h3 class="text-success mb-0">
                        Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                    </h3>
                    <small class="text-muted">Dari {{ $totalProjects }} proyek</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title text-muted mb-3">Total Pengeluaran Proyek</h6>
                    <h3 class="text-danger mb-0">
                        Rp {{ number_format($totalExpenses, 0, ',', '.') }}
                    </h3>
                    <small class="text-warning">
                        Pending: Rp {{ number_format($pendingExpenses, 0, ',', '.') }}
                    </small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title text-muted mb-1">Saldo Kas Kantor</h6>
                    <small class="text-info">{{ $currentMonthName }}</small>
                    <h3 class="{{ $cashBalance >= 0 ? 'text-success' : 'text-danger' }} mb-0 mt-1">
                        Rp {{ number_format($cashBalance, 0, ',', '.') }}
                    </h3>
                    <small class="text-muted">
                        In: Rp {{ number_format($cashIncome, 0, ',', '.') }} |
                        Out: Rp {{ number_format($cashExpense, 0, ',', '.') }}
                    </small>
                </div>
            </div>
        </div>
    </div>

    {{-- Charts --}}
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-3">Tren Pendapatan (6 Bulan Terakhir)</h5>
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-3">Tren Pengeluaran (6 Bulan Terakhir)</h5>
                    <canvas id="expenseChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Project Progress & Team --}}
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-3">Progress Proyek Ongoing</h5>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Proyek</th>
                                    <th class="text-center">Progress</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($projectProgress as $project)
                                <tr>
                                    <td>
                                        <a href="{{ route('direktur.projects.show', $project) }}" class="text-decoration-none">
                                            {{ \Illuminate\Support\Str::limit($project->project_name, 40) }}
                                        </a>
                                    </td>
                                    <td>
                                        <div class="progress" style="height:20px">
                                            <div class="progress-bar
                                                @if($project->physical_progress >= 75) bg-success
                                                @elseif($project->physical_progress >= 50) bg-info
                                                @elseif($project->physical_progress >= 25) bg-warning
                                                @else bg-danger @endif"
                                                style="width:{{ $project->physical_progress }}%">
                                                {{ $project->physical_progress }}%
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="2" class="text-center text-muted">Tidak ada proyek ongoing</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-3">Kinerja Tim Lapangan</h5>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Role</th>
                                    <th class="text-center">Laporan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($teamPerformance as $user)
                                <tr>
                                    <td>{{ $user->name }}</td>
                                    <td><span class="badge bg-secondary">{{ ucfirst($user->role) }}</span></td>
                                    <td class="text-center">
                                        <span class="badge bg-primary">{{ $user->field_reports_count }}</span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">Belum ada data</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Reports --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-3">Laporan Lapangan Terbaru</h5>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Proyek</th>
                                    <th>Pelapor</th>
                                    <th>Aktivitas</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentReports as $report)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($report->report_date)->format('d/m/Y') }}</td>
                                    <td>
                                        <a href="{{ route('direktur.projects.show', $report->project_id) }}" class="text-decoration-none">
                                            {{ \Illuminate\Support\Str::limit($report->project->project_name, 30) }}
                                        </a>
                                    </td>
                                    <td>{{ $report->reporter->name }}</td>
                                    <td>{{ \Illuminate\Support\Str::limit($report->activity_description, 50) }}</td>
                                    <td class="text-center">
                                        @if($report->verified_by)
                                            <span class="badge bg-success">Verified</span>
                                        @else
                                            <span class="badge bg-warning">Pending</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('direktur.field-reports.show', $report) }}" class="btn btn-sm btn-info">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">Belum ada laporan</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const revenueCtx = document.getElementById('revenueChart').getContext('2d');
new Chart(revenueCtx, {
    type: 'line',
    data: {
        labels: {!! json_encode(array_column($monthlyRevenue, 'month')) !!},
        datasets: [{
            label: 'Pendapatan',
            data: {!! json_encode(array_column($monthlyRevenue, 'revenue')) !!},
            borderColor: '#198754',
            backgroundColor: 'rgba(25,135,84,0.1)',
            tension: 0.4, fill: true
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { callback: v => 'Rp ' + v.toLocaleString('id-ID') } } }
    }
});

const expenseCtx = document.getElementById('expenseChart').getContext('2d');
new Chart(expenseCtx, {
    type: 'line',
    data: {
        labels: {!! json_encode(array_column($monthlyExpenses, 'month')) !!},
        datasets: [{
            label: 'Pengeluaran',
            data: {!! json_encode(array_column($monthlyExpenses, 'expense')) !!},
            borderColor: '#dc3545',
            backgroundColor: 'rgba(220,53,69,0.1)',
            tension: 0.4, fill: true
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { callback: v => 'Rp ' + v.toLocaleString('id-ID') } } }
    }
});
</script>
@endpush