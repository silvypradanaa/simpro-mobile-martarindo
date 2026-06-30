@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-12">
        <h2>Dashboard Admin</h2>
        
        <!-- 🔔 ALERT DOKUMEN EXPIRING -->
        @if($expiringDocuments->count() > 0 || $expiredDocuments->count() > 0)
        <div class="row mb-4">
            <div class="col-12">
                <!-- Dokumen Expiring Soon -->
                @if($expiringDocuments->count() > 0)
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <div class="d-flex align-items-start">
                        <i class="bi bi-exclamation-triangle-fill fs-4 me-3"></i>
                        <div class="flex-grow-1">
                            <h5 class="alert-heading mb-2">
                                ⚠️ Dokumen Segera Kadaluarsa ({{ $expiringDocuments->count() }})
                            </h5>
                            <p class="mb-2">Berikut dokumen yang akan kadaluarsa dalam 90 hari ke depan:</p>
                            <ul class="mb-2">
                                @foreach($expiringDocuments as $doc)
                                <li>
                                    <strong>{{ $doc->document_name }}</strong> 
                                    - {{ $doc->category->name ?? 'N/A' }}
                                    <span class="badge bg-warning text-dark ms-2">
                                        {{ \Carbon\Carbon::parse($doc->expiry_date)->diffForHumans() }}
                                        ({{ \Carbon\Carbon::parse($doc->expiry_date)->format('d M Y') }})
                                    </span>
                                </li>
                                @endforeach
                            </ul>
                            <a href="{{ route('admin.documents.index') }}?status=expiring_soon" class="btn btn-sm btn-warning">
                                <i class="bi bi-arrow-right-circle me-1"></i> Kelola Dokumen
                            </a>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif
                
                <!-- Dokumen Expired -->
                @if($expiredDocuments->count() > 0)
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <div class="d-flex align-items-start">
                        <i class="bi bi-x-circle-fill fs-4 me-3"></i>
                        <div class="flex-grow-1">
                            <h5 class="alert-heading mb-2">
                                ❌ Dokumen Sudah Kadaluarsa ({{ $expiredDocuments->count() }})
                            </h5>
                            <p class="mb-2">Berikut dokumen yang sudah melewati tanggal kadaluarsa:</p>
                            <ul class="mb-2">
                                @foreach($expiredDocuments as $doc)
                                <li>
                                    <strong>{{ $doc->document_name }}</strong> 
                                    - {{ $doc->category->name ?? 'N/A' }}
                                    <span class="badge bg-danger ms-2">
                                        Expired {{ \Carbon\Carbon::parse($doc->expiry_date)->diffForHumans() }}
                                        ({{ \Carbon\Carbon::parse($doc->expiry_date)->format('d M Y') }})
                                    </span>
                                </li>
                                @endforeach
                            </ul>
                            <a href="{{ route('admin.documents.index') }}?status=expired" class="btn btn-sm btn-danger">
                                <i class="bi bi-arrow-right-circle me-1"></i> Kelola Dokumen
                            </a>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif
            </div>
        </div>
        @endif
        <!-- END ALERT DOKUMEN EXPIRING -->

        <p class="text-muted">Selamat datang, {{ auth()->user()->name }}</p>
    </div>
</div>

<!-- Stat Cards -->
<div class="row mb-4 mt-3">
    <div class="col-md-3 mb-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="bi bi-folder-check" style="font-size: 2.5rem; color: #3498DB;"></i>
                <h3 class="mt-2 mb-0">{{ $totalProjects }}</h3>
                <small class="text-muted">Total Proyek</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="bi bi-graph-up-arrow" style="font-size: 2.5rem; color: #27AE60;"></i>
                <h3 class="mt-2 mb-0">{{ $activeProjects }}</h3>
                <small class="text-muted">Proyek Aktif</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="bi bi-people-fill" style="font-size: 2.5rem; color: #9B59B6;"></i>
                <h3 class="mt-2 mb-0">{{ $totalUsers }}</h3>
                <small class="text-muted">Total User</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="bi bi-clipboard-data-fill" style="font-size: 2.5rem; color: #E67E22;"></i>
                <h3 class="mt-2 mb-0">{{ $totalReports }}</h3>
                <small class="text-muted">Laporan Lapangan</small>
            </div>
        </div>
    </div>
</div>

<!-- 👇 TAMBAHAN BARU - Fund Requests Card -->
@if(isset($fundRequestStats) && $fundRequestStats['pending'] > 0)
<div class="row mb-4">
    <div class="col-12">
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <div class="d-flex align-items-start">
                <i class="bi bi-wallet2 fs-4 me-3"></i>
                <div class="flex-grow-1">
                    <h5 class="alert-heading mb-2">
                        💰 Pengajuan Dana Menunggu Review ({{ $fundRequestStats['pending'] }})
                    </h5>
                    <p class="mb-2">
                        Total dana yang perlu direview: 
                        <strong>Rp {{ number_format($fundRequestStats['total_pending_amount'], 0, ',', '.') }}</strong>
                    </p>
                    <a href="{{ route('admin.fund-requests.index') }}" class="btn btn-sm btn-warning">
                        <i class="bi bi-eye me-1"></i> Review Pengajuan Dana
                    </a>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
</div>
@endif

<!-- Row 1: Bar Chart & Pie Chart -->
<div class="row mb-4">
    <!-- Laporan per Proyek -->
    <div class="col-md-7 mb-3">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-bar-chart-fill"></i> Laporan per Proyek (Top 5)</span>
                <button class="btn btn-sm btn-primary" onclick="downloadChart('reportsPerProjectChart', 'Laporan_per_Proyek')">
                    <i class="bi bi-download"></i> Download
                </button>
            </div>
            <div class="card-body">
                <canvas id="reportsPerProjectChart" height="80"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Status Laporan -->
    <div class="col-md-5 mb-3">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-pie-chart-fill"></i> Status Laporan</span>
                <button class="btn btn-sm btn-primary" onclick="downloadChart('reportStatusChart', 'Status_Laporan')">
                    <i class="bi bi-download"></i> Download
                </button>
            </div>
            <div class="card-body">
                <canvas id="reportStatusChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Row 2: Progress Proyek & Pengeluaran -->
<div class="row mb-4">
    <!-- Progress Proyek -->
    <div class="col-md-7 mb-3">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-graph-up"></i> Progress Proyek (Top 5)</span>
                <button class="btn btn-sm btn-primary" onclick="downloadChart('projectProgressChart', 'Progress_Proyek')">
                    <i class="bi bi-download"></i> Download
                </button>
            </div>
            <div class="card-body">
                <canvas id="projectProgressChart" height="80"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Pengeluaran per Kategori -->
    <div class="col-md-5 mb-3">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-cash-coin"></i> Pengeluaran per Kategori</span>
                <button class="btn btn-sm btn-primary" onclick="downloadChart('expenseByCategoryChart', 'Pengeluaran_per_Kategori')">
                    <i class="bi bi-download"></i> Download
                </button>
            </div>
            <div class="card-body">
                <canvas id="expenseByCategoryChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Row 3: Trend Kas -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-wallet2"></i> Trend Kas Kantor (6 Bulan Terakhir)</span>
                <button class="btn btn-sm btn-primary" onclick="downloadChart('cashTrendChart', 'Trend_Kas_Kantor')">
                    <i class="bi bi-download"></i> Download
                </button>
            </div>
            <div class="card-body">
                <canvas id="cashTrendChart" height="60"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- 👇 TAMBAHAN BARU - Recent Fund Requests Section -->
@if(isset($recentFundRequests) && $recentFundRequests->count() > 0)
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-wallet2"></i>
                    Pengajuan Dana Terbaru
                </h5>
                @if($fundRequestStats['pending'] > 0)
                <span class="badge bg-warning">{{ $fundRequestStats['pending'] }} Pending</span>
                @endif
            </div>
            <div class="card-body">
                <!-- Summary Row -->
                <div class="row mb-3">
                    <div class="col-md-4">
                        <div class="text-center p-2 border rounded">
                            <small class="text-muted">Total Pengajuan</small>
                            <h4 class="mb-0">{{ $fundRequestStats['total'] }}</h4>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center p-2 border rounded bg-warning bg-opacity-10">
                            <small class="text-muted">Pending Review</small>
                            <h4 class="mb-0 text-warning">{{ $fundRequestStats['pending'] }}</h4>
                            <small>Rp {{ number_format($fundRequestStats['total_pending_amount'], 0, ',', '.') }}</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center p-2 border rounded bg-success bg-opacity-10">
                            <small class="text-muted">Approved</small>
                            <h4 class="mb-0 text-success">{{ $fundRequestStats['approved'] }}</h4>
                            <small>Rp {{ number_format($fundRequestStats['total_approved_amount'], 0, ',', '.') }}</small>
                        </div>
                    </div>
                </div>

                <!-- Fund Requests Table -->
                <div class="table-responsive">
                    <table class="table table-sm table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Pengaju</th>
                                <th>Proyek</th>
                                <th>Kategori</th>
                                <th class="text-end">Jumlah</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentFundRequests as $fundRequest)
                            <tr>
                                <td>{{ $fundRequest->request_date->format('d/m/Y') }}</td>
                                <td>
                                    {{ $fundRequest->requester->name }}
                                    <br>
                                    <small class="text-muted">{{ ucfirst($fundRequest->requester->role) }}</small>
                                </td>
                                <td>{{ \Illuminate\Support\Str::limit($fundRequest->project->project_name, 25) }}</td>
                                <td>
                                    <span class="badge bg-info">{{ $fundRequest->category->name }}</span>
                                </td>
                                <td class="text-end">
                                    <strong>Rp {{ number_format($fundRequest->amount, 0, ',', '.') }}</strong>
                                </td>
                                <td class="text-center">
                                   {!! $fundRequest->status_badge !!}
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.fund-requests.show', $fundRequest) }}" class="btn btn-sm btn-info">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="text-center mt-3">
                    <a href="{{ route('admin.fund-requests.index') }}" class="btn btn-primary">
                        <i class="bi bi-wallet2"></i> Lihat Semua Pengajuan Dana
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

@endsection

@push('scripts')
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
// ========================================
// FUNCTION: DOWNLOAD CHART AS JPG
// ========================================
function downloadChart(canvasId, filename) {
    const canvas = document.getElementById(canvasId);
    
    // Create a temporary canvas with white background
    const tempCanvas = document.createElement('canvas');
    const tempCtx = tempCanvas.getContext('2d');
    
    tempCanvas.width = canvas.width;
    tempCanvas.height = canvas.height;
    
    // Fill white background
    tempCtx.fillStyle = '#ffffff';
    tempCtx.fillRect(0, 0, tempCanvas.width, tempCanvas.height);
    
    // Draw the chart on top
    tempCtx.drawImage(canvas, 0, 0);
    
    // Convert to JPG and download
    tempCanvas.toBlob(function(blob) {
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = filename + '_' + new Date().toISOString().slice(0,10) + '.jpg';
        link.click();
        URL.revokeObjectURL(url);
    }, 'image/jpeg', 0.95);
}

// ========================================
// 1. LAPORAN PER PROYEK (Bar Chart)
// ========================================
const reportsPerProjectCtx = document.getElementById('reportsPerProjectChart').getContext('2d');
new Chart(reportsPerProjectCtx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($projectNames) !!},
        datasets: [{
            label: 'Jumlah Laporan',
            data: {!! json_encode($reportCounts) !!},
            backgroundColor: 'rgba(52, 152, 219, 0.7)',
            borderColor: 'rgba(52, 152, 219, 1)',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        }
    }
});

// ========================================
// 2. STATUS LAPORAN (Pie Chart)
// ========================================
const reportStatusCtx = document.getElementById('reportStatusChart').getContext('2d');
new Chart(reportStatusCtx, {
    type: 'pie',
    data: {
        labels: ['Terverifikasi', 'Pending'],
        datasets: [{
            data: [{{ $verifiedReports }}, {{ $pendingReports }}],
            backgroundColor: [
                'rgba(39, 174, 96, 0.7)',
                'rgba(241, 196, 15, 0.7)'
            ],
            borderColor: [
                'rgba(39, 174, 96, 1)',
                'rgba(241, 196, 15, 1)'
            ],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});

// ========================================
// 3. PROGRESS PROYEK (Line Chart)
// ========================================
const projectProgressCtx = document.getElementById('projectProgressChart').getContext('2d');
new Chart(projectProgressCtx, {
    type: 'line',
    data: {
        labels: {!! json_encode($progressProjectNames) !!},
        datasets: [{
            label: 'Progress (%)',
            data: {!! json_encode($progressValues) !!},
            borderColor: 'rgba(39, 174, 96, 1)',
            backgroundColor: 'rgba(39, 174, 96, 0.1)',
            borderWidth: 2,
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        scales: {
            y: {
                beginAtZero: true,
                max: 100,
                ticks: {
                    callback: function(value) {
                        return value + '%';
                    }
                }
            }
        }
    }
});

// ========================================
// 4. PENGELUARAN PER KATEGORI (Doughnut)
// ========================================
const expenseByCategoryCtx = document.getElementById('expenseByCategoryChart').getContext('2d');
new Chart(expenseByCategoryCtx, {
    type: 'doughnut',
    data: {
        labels: {!! json_encode($expenseCategories) !!},
        datasets: [{
            data: {!! json_encode($expenseAmounts) !!},
            backgroundColor: [
                'rgba(231, 76, 60, 0.7)',
                'rgba(52, 152, 219, 0.7)',
                'rgba(46, 204, 113, 0.7)',
                'rgba(155, 89, 182, 0.7)',
                'rgba(241, 196, 15, 0.7)',
                'rgba(230, 126, 34, 0.7)'
            ],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});

// ========================================
// 5. TREND KAS (Line Chart)
// ========================================
const cashTrendCtx = document.getElementById('cashTrendChart').getContext('2d');
new Chart(cashTrendCtx, {
    type: 'line',
    data: {
        labels: {!! json_encode($cashMonths) !!},
        datasets: [
            {
                label: 'Pemasukan',
                data: {!! json_encode($cashIncome) !!},
                borderColor: 'rgba(39, 174, 96, 1)',
                backgroundColor: 'rgba(39, 174, 96, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.4
            },
            {
                label: 'Pengeluaran',
                data: {!! json_encode($cashExpense) !!},
                borderColor: 'rgba(231, 76, 60, 1)',
                backgroundColor: 'rgba(231, 76, 60, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.4
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return 'Rp ' + value.toLocaleString('id-ID');
                    }
                }
            }
        },
        plugins: {
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return context.dataset.label + ': Rp ' + context.parsed.y.toLocaleString('id-ID');
                    }
                }
            }
        }
    }
});
</script>
@endpush