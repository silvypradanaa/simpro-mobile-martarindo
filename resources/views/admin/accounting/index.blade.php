@extends('layouts.admin')

@section('title', 'Dashboard Akuntansi')

@section('content')
<div class="row">
    <div class="col-12">
        <h2>Dashboard Akuntansi</h2>
        <p class="text-muted">Analisis keuangan dan laporan akuntansi</p>
    </div>
</div>

{{-- Generate Report --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <h5 class="card-title mb-3">📄 Generate Laporan Laba/Rugi</h5>
        <form method="POST" action="{{ route('admin.accounting.generate-profit-loss-report') }}" target="_blank">
            @csrf
            <div class="row align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Tahun <span class="text-danger">*</span></label>
                    <select name="year" class="form-select" required>
                        @for($y = date('Y'); $y >= 2020; $y--)
                            <option value="{{ $y }}" {{ $y == date('Y') ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Bulan (Opsional)</label>
                    <select name="month" class="form-select">
                        <option value="">-- Laporan Tahunan --</option>
                        @for($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}">{{ date('F', mktime(0,0,0,$m,1)) }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-danger w-100">
                        <i class="bi bi-file-pdf"></i> Download Laporan Laba/Rugi
                    </button>
                </div>
            </div>
            <small class="text-muted">*Kosongkan bulan untuk laporan tahunan</small>
        </form>
    </div>
</div>

{{-- Filter Periode --}}
<div class="card mb-3">
    <div class="card-body">
        <form action="{{ route('admin.accounting.index') }}" method="GET" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Tahun</label>
                <select class="form-select" name="year" onchange="this.form.submit()">
                    @foreach($availableYears as $y)
                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Bulan (Opsional)</label>
                <select class="form-select" name="month" onchange="this.form.submit()">
                    <option value="">Semua Bulan</option>
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                            {{ date('F', mktime(0,0,0,$m,1)) }}
                        </option>
                    @endfor
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <a href="{{ route('admin.accounting.index') }}" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Reset Filter
                </a>
            </div>
        </form>
    </div>
</div>

{{-- Summary Cards --}}
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card text-center border-success">
            <div class="card-body">
                <i class="bi bi-arrow-down-circle-fill" style="font-size:2.5rem;color:#27AE60"></i>
                <h4 class="mt-2 mb-0 text-success">Rp {{ number_format($totalIncome, 0, ',', '.') }}</h4>
                <small class="text-muted">Total Pendapatan Proyek</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-center border-danger">
            <div class="card-body">
                <i class="bi bi-arrow-up-circle-fill" style="font-size:2.5rem;color:#E74C3C"></i>
                <h4 class="mt-2 mb-0 text-danger">Rp {{ number_format($totalExpense, 0, ',', '.') }}</h4>
                <small class="text-muted">Total Biaya Proyek</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-center {{ $profit >= 0 ? 'border-primary' : 'border-warning' }}">
            <div class="card-body">
                <i class="bi bi-graph-up-arrow" style="font-size:2.5rem;color:{{ $profit >= 0 ? '#3498DB' : '#F39C12' }}"></i>
                <h4 class="mt-2 mb-0 {{ $profit >= 0 ? 'text-primary' : 'text-warning' }}">
                    Rp {{ number_format($profit, 0, ',', '.') }}
                </h4>
                <small class="text-muted">Laba/Rugi Proyek</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-center border-info">
            <div class="card-body">
                <i class="bi bi-wallet2" style="font-size:2.5rem;color:#3498DB"></i>
                <h4 class="mt-2 mb-0 text-info">Rp {{ number_format($cashBalance, 0, ',', '.') }}</h4>
                <small class="text-muted">Saldo Kas Kantor</small>
            </div>
        </div>
    </div>
</div>

{{-- Row 1: Trend Pengeluaran & Komposisi --}}
<div class="row mb-4">
    <div class="col-md-8 mb-3">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-graph-up"></i> Trend Bulanan {{ $year }}</span>
                <button class="btn btn-sm btn-primary" onclick="downloadChart('trendChart', 'Trend_Bulanan_{{ $year }}')">
                    <i class="bi bi-download"></i> Download
                </button>
            </div>
            <div class="card-body">
                <canvas id="trendChart" height="80"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-pie-chart-fill"></i> Komposisi Pengeluaran</span>
                <button class="btn btn-sm btn-primary" onclick="downloadChart('compositionChart', 'Komposisi_Pengeluaran_{{ $year }}')">
                    <i class="bi bi-download"></i> Download
                </button>
            </div>
            <div class="card-body">
                <canvas id="compositionChart"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- Row 2: Kas Masuk vs Kas Keluar --}}
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-cash-stack"></i> Kas Masuk vs Kas Keluar {{ $year }}</span>
                <button class="btn btn-sm btn-primary" onclick="downloadChart('cashTrendChart', 'Kas_Masuk_Keluar_{{ $year }}')">
                    <i class="bi bi-download"></i> Download
                </button>
            </div>
            <div class="card-body">
                <canvas id="cashTrendChart" height="60"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- Row 3: Nilai Kontrak vs Pengeluaran --}}
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-bar-chart-fill"></i> Nilai Kontrak vs Pengeluaran (Top 5 Proyek)</span>
                <button class="btn btn-sm btn-primary" onclick="downloadChart('projectComparisonChart', 'Kontrak_vs_Pengeluaran')">
                    <i class="bi bi-download"></i> Download
                </button>
            </div>
            <div class="card-body">
                <canvas id="projectComparisonChart" height="60"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- Row 4: Top 5 Proyek by Profit --}}
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-list-ol"></i> Top 5 Proyek dengan Profit Terbesar
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Rank</th>
                                <th>Proyek</th>
                                <th>Nilai Kontrak</th>
                                <th>Total Pengeluaran</th>
                                <th>Laba Kotor</th>
                                <th>Margin (%)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topProjects as $project)
                            @php
                                $expense = $project->expenses_sum_amount ?? 0;
                                $revenue = $project->contract_value;
                                $profit  = $revenue - $expense;
                                $margin  = $revenue > 0 ? ($profit / $revenue) * 100 : 0;
                            @endphp
                            <tr>
                                <td><strong>{{ $loop->iteration }}</strong></td>
                                <td>
                                    <strong>{{ $project->project_name }}</strong><br>
                                    <small class="text-muted">{{ $project->project_code }}</small>
                                </td>
                                <td>Rp {{ number_format($revenue, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($expense, 0, ',', '.') }}</td>
                                <td>
                                    <strong class="{{ $profit >= 0 ? 'text-success' : 'text-danger' }}">
                                        Rp {{ number_format($profit, 0, ',', '.') }}
                                    </strong>
                                </td>
                                <td>
                                    <span class="badge {{ $margin >= 20 ? 'bg-success' : ($margin >= 10 ? 'bg-warning' : 'bg-danger') }}">
                                        {{ number_format($margin, 1) }}%
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">Belum ada data proyek</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>

// ========================================
// DOWNLOAD CHART AS JPG
// ========================================
function downloadChart(canvasId, filename) {
    const canvas    = document.getElementById(canvasId);
    const temp      = document.createElement('canvas');
    const ctx       = temp.getContext('2d');
    temp.width      = canvas.width;
    temp.height     = canvas.height;
    ctx.fillStyle   = '#ffffff';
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

// ========================================
// 1. TREND BULANAN (Pengeluaran + Kas Masuk)
// ========================================
new Chart(document.getElementById('trendChart').getContext('2d'), {
    type: 'line',
    data: {
        labels: {!! json_encode($trendMonths) !!},
        datasets: [
            {
                label: 'Pengeluaran Proyek',
                data: {!! json_encode($trendExpense) !!},
                borderColor: 'rgba(231,76,60,1)',
                backgroundColor: 'rgba(231,76,60,0.1)',
                borderWidth: 2, fill: true, tension: 0.4
            },
            {
                label: 'Kas Masuk',
                data: {!! json_encode($trendCashIncome) !!},
                borderColor: 'rgba(39,174,96,1)',
                backgroundColor: 'rgba(39,174,96,0.1)',
                borderWidth: 2, fill: true, tension: 0.4
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        scales: {
            y: {
                beginAtZero: true,
                ticks: { callback: v => 'Rp ' + (v/1000000).toFixed(0) + 'jt' }
            }
        },
        plugins: {
            tooltip: {
                callbacks: {
                    label: ctx => ctx.dataset.label + ': Rp ' + ctx.parsed.y.toLocaleString('id-ID')
                }
            }
        }
    }
});

// ========================================
// 2. KOMPOSISI PENGELUARAN (Doughnut)
// ========================================
new Chart(document.getElementById('compositionChart').getContext('2d'), {
    type: 'doughnut',
    data: {
        labels: {!! json_encode($expenseCategories) !!},
        datasets: [{
            data: {!! json_encode($expenseAmounts) !!},
            backgroundColor: [
                'rgba(231,76,60,0.7)', 'rgba(52,152,219,0.7)',
                'rgba(46,204,113,0.7)', 'rgba(155,89,182,0.7)',
                'rgba(241,196,15,0.7)', 'rgba(230,126,34,0.7)'
            ],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: { position: 'bottom' },
            tooltip: {
                callbacks: {
                    label: ctx => {
                        const total = ctx.dataset.data.reduce((a,b) => a+b, 0);
                        const pct   = ((ctx.parsed / total) * 100).toFixed(1);
                        return ctx.label + ': Rp ' + ctx.parsed.toLocaleString('id-ID') + ' (' + pct + '%)';
                    }
                }
            }
        }
    }
});

// ========================================
// 3. KAS MASUK VS KAS KELUAR (Bar)
// ========================================
new Chart(document.getElementById('cashTrendChart').getContext('2d'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($cashTrendMonths) !!},
        datasets: [
            {
                label: 'Kas Masuk',
                data: {!! json_encode($cashTrendIncome) !!},
                backgroundColor: 'rgba(39,174,96,0.7)',
                borderColor: 'rgba(39,174,96,1)',
                borderWidth: 1
            },
            {
                label: 'Kas Keluar',
                data: {!! json_encode($cashTrendExpense) !!},
                backgroundColor: 'rgba(231,76,60,0.7)',
                borderColor: 'rgba(231,76,60,1)',
                borderWidth: 1
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        scales: {
            y: {
                beginAtZero: true,
                ticks: { callback: v => 'Rp ' + (v/1000000).toFixed(0) + 'jt' }
            }
        },
        plugins: {
            tooltip: {
                callbacks: {
                    label: ctx => ctx.dataset.label + ': Rp ' + ctx.parsed.y.toLocaleString('id-ID')
                }
            }
        }
    }
});

// ========================================
// 4. NILAI KONTRAK VS PENGELUARAN (Bar)
// ========================================
new Chart(document.getElementById('projectComparisonChart').getContext('2d'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($projectNames) !!},
        datasets: [
            {
                label: 'Nilai Kontrak',
                data: {!! json_encode($projectContracts) !!},
                backgroundColor: 'rgba(39,174,96,0.7)',
                borderColor: 'rgba(39,174,96,1)',
                borderWidth: 1
            },
            {
                label: 'Total Pengeluaran',
                data: {!! json_encode($projectExpenses) !!},
                backgroundColor: 'rgba(231,76,60,0.7)',
                borderColor: 'rgba(231,76,60,1)',
                borderWidth: 1
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        scales: {
            y: {
                beginAtZero: true,
                ticks: { callback: v => 'Rp ' + (v/1000000).toFixed(0) + 'jt' }
            }
        },
        plugins: {
            tooltip: {
                callbacks: {
                    label: ctx => ctx.dataset.label + ': Rp ' + ctx.parsed.y.toLocaleString('id-ID')
                }
            }
        }
    }
});
</script>
@endpush