@extends('layouts.admin')

@section('title', 'Detail Proyek')

@section('content')
<div class="row">
    <div class="col-12">
        <h2>Detail Proyek</h2>
        <p class="text-muted">{{ $project->project_name }}</p>
    </div>
</div>

<div class="row">
    {{-- Kolom Kiri --}}
    <div class="col-md-8">

        {{-- Info Proyek --}}
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Informasi Proyek</span>
                @if($project->status === 'planning')
                    <span class="badge bg-secondary">PLANNING</span>
                @elseif($project->status === 'ongoing')
                    <span class="badge bg-success">ONGOING</span>
                @elseif($project->status === 'completed')
                    <span class="badge bg-primary">COMPLETED</span>
                @else
                    <span class="badge bg-dark">CLOSED</span>
                @endif
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="200">Kode Proyek</th>
                        <td><strong>{{ $project->project_code }}</strong></td>
                    </tr>
                    <tr>
                        <th>Nama Proyek</th>
                        <td>{{ $project->project_name }}</td>
                    </tr>
                    <tr>
                        <th>Dinas/Klien</th>
                        <td>{{ $project->client_agency }}</td>
                    </tr>
                    <tr>
                        <th>Tahun Anggaran</th>
                        <td>{{ $project->year }}</td>
                    </tr>
                    <tr>
                        <th>Nilai Kontrak</th>
                        <td>
                            <h5 class="mb-0 text-primary">
                                Rp {{ number_format($project->contract_value, 0, ',', '.') }}
                            </h5>
                        </td>
                    </tr>
                    <tr>
                        <th>Tanggal Mulai</th>
                        <td>{{ $project->start_date->format('d F Y') }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Selesai</th>
                        <td>{{ $project->end_date->format('d F Y') }}</td>
                    </tr>
                    <tr>
                        <th>Durasi</th>
                        <td>{{ $project->start_date->diffInDays($project->end_date) }} hari</td>
                    </tr>
                    <tr>
                        <th>Sisa Hari</th>
                        <td>
                            @if(in_array($project->status, ['completed','closed']))
                                <span class="badge bg-secondary">Proyek Selesai</span>
                            @elseif($sisaHari < 0)
                                <span class="badge bg-danger">Lewat {{ abs($sisaHari) }} hari</span>
                            @elseif($sisaHari == 0)
                                <span class="badge bg-danger">Hari ini deadline!</span>
                            @elseif($sisaHari <= 7)
                                <span class="badge bg-danger">{{ $sisaHari }} hari lagi ⚠️</span>
                            @elseif($sisaHari <= 30)
                                <span class="badge bg-warning text-dark">{{ $sisaHari }} hari lagi</span>
                            @else
                                <span class="badge bg-success">{{ $sisaHari }} hari lagi</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Progress Fisik</th>
                        <td>
                            <div class="progress" style="height:25px">
                                <div class="progress-bar bg-success" role="progressbar"
                                     style="width:{{ $project->physical_progress }}%">
                                    {{ $project->physical_progress }}%
                                </div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <th>Progress Waktu</th>
                        <td>
                            <div class="progress" style="height:25px">
                                <div class="progress-bar bg-info" role="progressbar"
                                     style="width:{{ $timeProgress }}%">
                                    {{ $timeProgress }}%
                                </div>
                            </div>
                            <small class="mt-1 d-block">
                                @if($project->physical_progress >= $timeProgress)
                                    <span class="text-success">✅ On Track</span>
                                @elseif($project->physical_progress < $timeProgress - 10)
                                    <span class="text-danger">⚠️ Delay</span>
                                @else
                                    <span class="text-warning">⚡ Perlu Perhatian</span>
                                @endif
                            </small>
                        </td>
                    </tr>
                    <tr>
                        <th>Total Pengeluaran</th>
                        <td>
                            <strong class="text-danger">
                                Rp {{ number_format($totalExpense, 0, ',', '.') }}
                            </strong>
                            <small class="text-muted d-block">dari approved expenses</small>
                        </td>
                    </tr>
                    <tr>
                        <th>Sisa Anggaran</th>
                        <td>
                            <strong class="{{ $sisaAnggaran >= 0 ? 'text-success' : 'text-danger' }} fs-5">
                                Rp {{ number_format($sisaAnggaran, 0, ',', '.') }}
                            </strong>
                            @if($sisaAnggaran < 0)
                                <span class="badge bg-danger ms-1">Over Budget!</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Dibuat Oleh</th>
                        <td>{{ $project->creator->name }}</td>
                    </tr>
                </table>

                @if($project->description)
                <div class="mt-3">
                    <strong>Deskripsi:</strong>
                    <p>{{ $project->description }}</p>
                </div>
                @endif
            </div>
        </div>

        {{-- Team --}}
        <div class="card mb-3">
            <div class="card-header">
                Team yang Ditugaskan ({{ $project->assignedUsers->count() }})
            </div>
            <div class="card-body">
                @if($project->assignedUsers->count() > 0)
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Role</th>
                                <th>Ditugaskan Sejak</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($project->assignedUsers as $user)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $user->name }}</td>
                                <td><span class="badge bg-secondary">{{ strtoupper($user->role) }}</span></td>
                                <td>{{ $user->pivot->assigned_at ?? '-' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <p class="text-muted mb-0">Belum ada team yang ditugaskan</p>
                @endif
            </div>
        </div>

        {{-- Laporan Lapangan --}}
        <div class="card mb-3">
            <div class="card-header">
                Laporan Lapangan Terbaru ({{ $project->fieldReports->count() }})
            </div>
            <div class="card-body">
                @if($project->fieldReports->count() > 0)
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Dilaporkan Oleh</th>
                                <th>Progress Hari Ini</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($project->fieldReports->sortByDesc('report_date')->take(5) as $report)
                            <tr>
                                <td>{{ $report->report_date->format('d M Y') }}</td>
                                <td>{{ $report->reporter->name }}</td>
                                <td>{{ $report->physical_progress_today }}%</td>
                                <td>
                                    @if($report->verified_at)
                                        <span class="badge bg-success">Verified</span>
                                    @else
                                        <span class="badge bg-warning">Pending</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($project->fieldReports->count() > 5)
                <a href="{{ route('admin.projects.timeline', $project) }}"
                   class="btn btn-sm btn-outline-primary mt-2">
                    Lihat Semua Laporan
                </a>
                @endif
                @else
                <p class="text-muted mb-0">Belum ada laporan lapangan</p>
                @endif
            </div>
        </div>

        {{-- Pengeluaran --}}
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Pengeluaran Proyek ({{ $project->expenses->count() }})</span>
                @if($filterCategory)
                    <span class="badge bg-info">Filter: {{ $filterCategory }}</span>
                @endif
            </div>
            <div class="card-body">

                {{-- Filter Kategori --}}
                <form action="{{ route('admin.projects.show', $project) }}" method="GET" class="row g-2 mb-3">
                    <div class="col-md-5">
                        <select class="form-select form-select-sm" name="category" onchange="this.form.submit()">
                            <option value="">Semua Kategori</option>
                            @foreach($expenseByCategory->keys() as $cat)
                                <option value="{{ $cat }}" {{ $filterCategory === $cat ? 'selected' : '' }}>
                                    {{ $cat }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @if($filterCategory)
                    <div class="col-md-3">
                        <a href="{{ route('admin.projects.show', $project) }}"
                           class="btn btn-sm btn-secondary">
                            <i class="bi bi-x-circle"></i> Reset
                        </a>
                    </div>
                    @endif
                </form>

                {{-- Total --}}
                @if($filterCategory)
                <div class="alert alert-info py-2 mb-3">
                    <strong>Total {{ $filterCategory }}:</strong>
                    Rp {{ number_format($filteredTotal, 0, ',', '.') }}
                </div>
                @else
                <div class="alert alert-info py-2 mb-3">
                    <strong>Total Approved:</strong>
                    Rp {{ number_format($totalExpense, 0, ',', '.') }}
                    @if($expenseByCategory->count() > 0)
                    <hr class="my-2">
                    <div class="row g-1">
                        @foreach($expenseByCategory as $cat => $amt)
                        <div class="col-md-6">
                            <small>{{ $cat }}: <strong>Rp {{ number_format($amt, 0, ',', '.') }}</strong></small>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
                @endif

                @if($filteredExpenses->count() > 0)
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Kategori</th>
                                <th>Deskripsi</th>
                                <th>Nominal</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($filteredExpenses->take(10) as $expense)
                            <tr>
                                <td>{{ $expense->expense_date->format('d M Y') }}</td>
                                <td>
                                    <span class="badge bg-info">
                                        {{ $expense->category->category_name ?? '-' }}
                                    </span>
                                </td>
                                <td>{{ \Illuminate\Support\Str::limit($expense->description, 35) }}</td>
                                <td>Rp {{ number_format($expense->amount, 0, ',', '.') }}</td>
                                <td>
                                    @if($expense->approval_status === 'approved')
                                        <span class="badge bg-success">Approved</span>
                                    @elseif($expense->approval_status === 'rejected')
                                        <span class="badge bg-danger">Rejected</span>
                                    @else
                                        <span class="badge bg-warning">Pending</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.expenses.show', $expense) }}"
                                       class="btn btn-sm btn-info text-white">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($filteredExpenses->count() > 10)
                <small class="text-muted">
                    Menampilkan 10 dari {{ $filteredExpenses->count() }} pengeluaran
                </small>
                @endif
                @else
                <p class="text-muted mb-0">Belum ada pengeluaran</p>
                @endif
            </div>
        </div>

    </div>

    {{-- Kolom Kanan: Sidebar --}}
    <div class="col-md-4">

        {{-- Quick Actions --}}
        <div class="card mb-3">
            <div class="card-header">Quick Actions</div>
            <div class="card-body d-grid gap-2">
                <a href="{{ route('admin.projects.edit', $project) }}" class="btn btn-warning">
                    <i class="bi bi-pencil"></i> Edit Proyek
                </a>
                <a href="{{ route('admin.projects.timeline', $project) }}" class="btn btn-success">
                    <i class="bi bi-clock-history"></i> Timeline Progress
                </a>
                <a href="{{ route('admin.field-reports.index', ['project_id' => $project->id]) }}"
                   class="btn btn-info text-white">
                    <i class="bi bi-clipboard-data"></i> Lihat Laporan
                </a>
                <a href="{{ route('admin.expenses.index', ['project_id' => $project->id]) }}"
                   class="btn btn-primary">
                    <i class="bi bi-cash-coin"></i> Lihat Pengeluaran
                </a>
                <a href="{{ route('admin.projects.report-progress', $project->id) }}"
                   class="btn btn-danger" target="_blank">
                    <i class="bi bi-file-pdf"></i> Download Laporan Progress
                </a>
            </div>
        </div>

        {{-- Statistik --}}
        <div class="card mb-3">
            <div class="card-header">Statistik</div>
            <div class="card-body">
                <div class="mb-3">
                    <small class="text-muted">Total Laporan</small>
                    <h4>{{ $project->fieldReports->count() }}</h4>
                </div>
                <div class="mb-3">
                    <small class="text-muted">Total Item Pengeluaran</small>
                    <h4>{{ $project->expenses->count() }}</h4>
                </div>
                <div class="mb-3">
                    <small class="text-muted">Team Members</small>
                    <h4>{{ $project->assignedUsers->count() }}</h4>
                </div>
                <div class="mb-0">
                    <small class="text-muted">Sisa Anggaran</small>
                    <h4 class="{{ $sisaAnggaran >= 0 ? 'text-success' : 'text-danger' }}">
                        Rp {{ number_format($sisaAnggaran, 0, ',', '.') }}
                    </h4>
                </div>
            </div>
        </div>

        {{-- Kembali --}}
        <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary w-100">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>

    </div>
</div>
@endsection