@extends('layouts.admin')

@section('title', 'Analisis Kinerja')

@section('content')
<div class="container-fluid py-4">

    {{-- Header + Filter --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">📊 Analisis Kinerja</h2>
            <p class="text-muted mb-0">Analisis produktivitas dan performa sistem</p>
        </div>
        <form method="GET" action="{{ route('admin.performance.index') }}" class="d-flex gap-2">
            <select name="period" class="form-select" onchange="this.form.submit()">
                <option value="this_month" {{ $period == 'this_month' ? 'selected' : '' }}>Bulan Ini</option>
                <option value="3_months"   {{ $period == '3_months'   ? 'selected' : '' }}>3 Bulan Terakhir</option>
                <option value="6_months"   {{ $period == '6_months'   ? 'selected' : '' }}>6 Bulan Terakhir</option>
                <option value="this_year"  {{ $period == 'this_year'  ? 'selected' : '' }}>Tahun Ini</option>
            </select>
            @if($period == 'this_year')
            <select name="year" class="form-select" onchange="this.form.submit()" style="width:120px">
                @for($y = date('Y'); $y >= 2020; $y--)
                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
            @endif
        </form>
    </div>

    {{-- KPI Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-md-2">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1 small">Total Laporan</p>
                    <h3 class="fw-bold mb-0 text-primary">{{ number_format($totalReports) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1 small">Verified Rate</p>
                    <h3 class="fw-bold mb-0 text-success">{{ $verifiedPercentage }}%</h3>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1 small">Avg Response</p>
                    <h3 class="fw-bold mb-0 text-warning">{{ $avgResponseTime }} jam</h3>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1 small">User Aktif</p>
                    <h3 class="fw-bold mb-0 text-info">{{ $activeUsers }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1 small">Pengeluaran</p>
                    <h5 class="fw-bold mb-0 text-danger">
                        Rp {{ number_format($totalExpensePeriod, 0, ',', '.') }}
                    </h5>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1 small">Dana Approved</p>
                    <h5 class="fw-bold mb-0 text-success">
                        Rp {{ number_format($totalFundApproved, 0, ',', '.') }}
                    </h5>
                    <small class="text-muted">{{ $totalFundRequest }} pengajuan</small>
                </div>
            </div>
        </div>
    </div>

    {{-- Row 1: Produktivitas + Status Proyek --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between">
                    <h5 class="mb-0">📈 Produktivitas per User</h5>
                    <button class="btn btn-sm btn-outline-primary" onclick="downloadChart('userProductivityChart','Produktivitas_User')">
                        <i class="bi bi-download"></i> Download
                    </button>
                </div>
                <div class="card-body">
                    <canvas id="userProductivityChart" height="100"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between">
                    <h5 class="mb-0">🎯 Status Proyek</h5>
                    <button class="btn btn-sm btn-outline-primary" onclick="downloadChart('projectStatusChart','Status_Proyek')">
                        <i class="bi bi-download"></i> Download
                    </button>
                </div>
                <div class="card-body">
                    <canvas id="projectStatusChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Row 2: Trend Laporan + Progress Distribution --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between">
                    <h5 class="mb-0">📊 Trend Laporan & Verifikasi (6 Bulan)</h5>
                    <button class="btn btn-sm btn-outline-primary" onclick="downloadChart('trendReportsChart','Trend_Laporan')">
                        <i class="bi bi-download"></i> Download
                    </button>
                </div>
                <div class="card-body">
                    <canvas id="trendReportsChart" height="100"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between">
                    <h5 class="mb-0">📊 Progress Proyek</h5>
                    <button class="btn btn-sm btn-outline-primary" onclick="downloadChart('progressChart','Progress_Proyek')">
                        <i class="bi bi-download"></i> Download
                    </button>
                </div>
                <div class="card-body">
                    <canvas id="progressChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Row 3: Pengeluaran per Proyek + Fund Request Status --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between">
                    <h5 class="mb-0">💰 Pengeluaran per Proyek (Top 5)</h5>
                    <button class="btn btn-sm btn-outline-primary" onclick="downloadChart('expenseProjectChart','Pengeluaran_Proyek')">
                        <i class="bi bi-download"></i> Download
                    </button>
                </div>
                <div class="card-body">
                    <canvas id="expenseProjectChart" height="80"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between">
                    <h5 class="mb-0">💵 Status Pengajuan Dana</h5>
                    <button class="btn btn-sm btn-outline-primary" onclick="downloadChart('fundRequestChart','Status_Dana')">
                        <i class="bi bi-download"></i> Download
                    </button>
                </div>
                <div class="card-body">
                    <canvas id="fundRequestChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Row 4: Top Performers + Proyek Alert --}}
    <div class="row g-3">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">🏆 Top 5 Performers</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="px-4">Rank</th>
                                    <th>User</th>
                                    <th>Role</th>
                                    <th class="text-end px-4">Laporan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($topPerformers as $index => $performer)
                                <tr>
                                    <td class="px-4">
                                        @if($index == 0)
                                            <span class="badge bg-warning text-dark">🥇 1</span>
                                        @elseif($index == 1)
                                            <span class="badge bg-secondary">🥈 2</span>
                                        @elseif($index == 2)
                                            <span class="badge bg-secondary">🥉 3</span>
                                        @else
                                            <span class="badge bg-light text-dark">{{ $index + 1 }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $performer->reporter->name }}</td>
                                    <td><span class="badge bg-primary">{{ ucfirst($performer->reporter->role) }}</span></td>
                                    <td class="text-end px-4 fw-bold">{{ $performer->total_reports }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">Tidak ada data</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">⚠️ Proyek Alert</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="px-4">Proyek</th>
                                    <th>Progress</th>
                                    <th>Deadline</th>
                                    <th class="px-4">Alert</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($projectAlerts as $project)
                                @php
                                    $sisaHari = \Carbon\Carbon::today()->diffInDays($project->end_date, false);
                                @endphp
                                <tr>
                                    <td class="px-4">
                                        <div class="fw-medium">{{ \Illuminate\Support\Str::limit($project->project_name, 25) }}</div>
                                        <small class="text-muted">{{ $project->client_agency }}</small>
                                    </td>
                                    <td>
                                        <div class="progress" style="height:16px;width:80px">
                                            <div class="progress-bar {{ $project->physical_progress < 50 ? 'bg-danger' : 'bg-warning' }}"
                                                 style="width:{{ $project->physical_progress }}%">
                                                {{ $project->physical_progress }}%
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <small>{{ \Carbon\Carbon::parse($project->end_date)->format('d M Y') }}</small>
                                        <br>
                                        <small class="{{ $sisaHari <= 7 ? 'text-danger fw-bold' : 'text-muted' }}">
                                            {{ $sisaHari > 0 ? $sisaHari . ' hari lagi' : 'Lewat ' . abs($sisaHari) . ' hari' }}
                                        </small>
                                    </td>
                                    <td class="px-4">
                                        @if($sisaHari <= 7 && $sisaHari >= 0)
                                            <span class="badge bg-danger">⏰ Deadline!</span>
                                        @elseif($project->physical_progress < 50)
                                            <span class="badge bg-warning text-dark">📉 Progress Rendah</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">
                                        ✅ Tidak ada proyek yang memerlukan perhatian
                                    </td>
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

function downloadChart(canvasId, filename) {
    const canvas = document.getElementById(canvasId);
    const temp   = document.createElement('canvas');
    const ctx    = temp.getContext('2d');
    temp.width   = canvas.width;
    temp.height  = canvas.height;
    ctx.fillStyle = '#ffffff';
    ctx.fillRect(0, 0, temp.width, temp.height);
    ctx.drawImage(canvas, 0, 0);
    temp.toBlob(blob => {
        const url  = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href  = url;
        link.download = filename + '_' + new Date().toISOString().slice(0,10) + '.jpg';
        link.click();
        URL.revokeObjectURL(url);
    }, 'image/jpeg', 0.95);
}

// 1. Produktivitas per User
new Chart(document.getElementById('userProductivityChart'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($userNames) !!},
        datasets: [{
            label: 'Jumlah Laporan',
            data: {!! json_encode($userReportCounts) !!},
            backgroundColor: 'rgba(54,162,235,0.6)',
            borderColor: 'rgba(54,162,235,1)',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
    }
});

// 2. Status Proyek
new Chart(document.getElementById('projectStatusChart'), {
    type: 'doughnut',
    data: {
        labels: {!! json_encode($projectsByStatus->pluck('status')->map(fn($s) => ucfirst($s))->toArray()) !!},
        datasets: [{
            data: {!! json_encode($projectsByStatus->pluck('total')->toArray()) !!},
            backgroundColor: [
                'rgba(255,206,86,0.7)',
                'rgba(54,162,235,0.7)',
                'rgba(75,192,192,0.7)',
                'rgba(153,102,255,0.7)'
            ]
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } }
    }
});

// 3. Trend Laporan & Verifikasi
new Chart(document.getElementById('trendReportsChart'), {
    type: 'line',
    data: {
        labels: {!! json_encode(collect($trendReports)->pluck('month')->toArray()) !!},
        datasets: [
            {
                label: 'Total Laporan',
                data: {!! json_encode(collect($trendReports)->pluck('count')->toArray()) !!},
                borderColor: 'rgba(54,162,235,1)',
                backgroundColor: 'rgba(54,162,235,0.1)',
                tension: 0.4, fill: true, borderWidth: 2
            },
            {
                label: 'Terverifikasi',
                data: {!! json_encode(collect($trendReports)->pluck('verified')->toArray()) !!},
                borderColor: 'rgba(75,192,192,1)',
                backgroundColor: 'rgba(75,192,192,0.1)',
                tension: 0.4, fill: true, borderWidth: 2
            }
        ]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'top' } },
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
    }
});

// 4. Progress Distribution
new Chart(document.getElementById('progressChart'), {
    type: 'doughnut',
    data: {
        labels: ['0-25%', '26-50%', '51-75%', '76-100%'],
        datasets: [{
            data: {!! json_encode(array_values($progressDistribution)) !!},
            backgroundColor: [
                'rgba(255,99,132,0.7)',
                'rgba(255,206,86,0.7)',
                'rgba(54,162,235,0.7)',
                'rgba(75,192,192,0.7)'
            ]
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } }
    }
});

// 5. Pengeluaran per Proyek
new Chart(document.getElementById('expenseProjectChart'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($expenseProjectNames) !!},
        datasets: [{
            label: 'Total Pengeluaran',
            data: {!! json_encode($expenseProjectTotals) !!},
            backgroundColor: 'rgba(231,76,60,0.6)',
            borderColor: 'rgba(231,76,60,1)',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: {
                beginAtZero: true,
                ticks: { callback: v => 'Rp ' + (v/1000000).toFixed(0) + 'jt' }
            }
        },
        plugins: {
            tooltip: {
                callbacks: {
                    label: ctx => 'Rp ' + ctx.parsed.y.toLocaleString('id-ID')
                }
            }
        }
    }
});

// 6. Fund Request Status
new Chart(document.getElementById('fundRequestChart'), {
    type: 'doughnut',
    data: {
        labels: {!! json_encode($fundStatusLabels) !!},
        datasets: [{
            data: {!! json_encode($fundStatusTotals) !!},
            backgroundColor: [
                'rgba(255,206,86,0.7)',
                'rgba(75,192,192,0.7)',
                'rgba(255,99,132,0.7)'
            ]
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } }
    }
});
</script>
@endpush