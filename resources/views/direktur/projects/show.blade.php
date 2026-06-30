@extends('layouts.direktur')

@section('title', 'Detail Proyek')
@section('page-title', 'Detail Proyek')

@section('content')
<div class="container-fluid">
    
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('direktur.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('direktur.projects.index') }}">Proyek</a></li>
            <li class="breadcrumb-item active">{{ $project->project_name }}</li>
        </ol>
    </nav>

    <!-- Project Info Card -->
    <div class="card mb-3">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">
                <i class="bi bi-folder"></i>
                {{ $project->project_name }}
                <span class="badge bg-light text-dark ms-2">{{ $project->project_code }}</span>
            </h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                   <table class="table table-borderless table-sm">
    <tr>
        <th width="40%">Dinas:</th>
        <td>{{ $project->client_agency }}</td>  {{-- ⭐ fix --}}
    </tr>
    <tr>
        <th>Tahun:</th>
        <td>{{ $project->year }}</td>            {{-- ⭐ tambah --}}
    </tr>
    <tr>
        <th>Nilai Kontrak:</th>
        <td><strong class="text-success">Rp {{ number_format($project->contract_value, 0, ',', '.') }}</strong></td>
    </tr>
    <tr>
        <th>Tanggal Mulai:</th>
        <td>{{ \Carbon\Carbon::parse($project->start_date)->format('d F Y') }}</td>
    </tr>
    <tr>
        <th>Tanggal Selesai:</th>
        <td>{{ \Carbon\Carbon::parse($project->end_date)->format('d F Y') }}</td>
    </tr>
    <tr>
        <th>Sisa Hari:</th>
        <td>
            @php $sisaHari = \Carbon\Carbon::today()->diffInDays($project->end_date, false); @endphp
            @if($sisaHari > 0)
                <span class="badge {{ $sisaHari <= 30 ? 'bg-danger' : 'bg-success' }}">
                    {{ $sisaHari }} hari lagi
                </span>
            @elseif($sisaHari == 0)
                <span class="badge bg-danger">Hari ini!</span>
            @else
                <span class="badge bg-dark">Lewat {{ abs($sisaHari) }} hari</span>
            @endif
        </td>
    </tr>
    <tr>
        <th>Sisa Anggaran:</th>
        <td>
            @php
                $totalExpense = $project->expenses->where('approval_status', 'approved')->sum('amount');
                $sisaAnggaran = $project->contract_value - $totalExpense;
            @endphp
            <strong class="{{ $sisaAnggaran >= 0 ? 'text-success' : 'text-danger' }}">
                Rp {{ number_format($sisaAnggaran, 0, ',', '.') }}
            </strong>
        </td>
    </tr>
</table>
                </div>
                <div class="col-md-6">
                    <table class="table table-borderless table-sm">
                        <tr>
                            <th width="40%">Status:</th>
                            <td>
                                @if($project->status == 'planning')
                                    <span class="badge bg-secondary">Planning</span>
                                @elseif($project->status == 'ongoing')
                                    <span class="badge bg-primary">Ongoing</span>
                                @elseif($project->status == 'completed')
                                    <span class="badge bg-success">Completed</span>
                                @else
                                    <span class="badge bg-dark">Closed</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Progress Fisik:</th>
                            <td>
                                <div class="progress" style="height: 25px;">
                                    <div class="progress-bar bg-success" role="progressbar" 
                                         style="width: {{ $project->physical_progress }}%">
                                        {{ $project->physical_progress }}%
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th>Progress Keuangan:</th>
                            <td>
                                <div class="progress" style="height: 25px;">
                                    <div class="progress-bar bg-info" role="progressbar" 
                                         style="width: {{ $project->financial_progress }}%">
                                        {{ $project->financial_progress }}%
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th>Dibuat Oleh:</th>
                            <td>{{ $project->creator->name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Dibuat:</th>
                            <td>{{ $project->created_at->format('d F Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            @if($project->description)
            <div class="mt-3">
                <h6>Deskripsi:</h6>
                <p class="text-muted">{{ $project->description }}</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Statistics Row -->
    <div class="row mb-3">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <h6 class="text-muted">Total Laporan</h6>
                    <h3 class="text-primary">{{ $project->fieldReports->count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <h6 class="text-muted">Total Pengeluaran</h6>
                    <h3 class="text-danger">Rp {{ number_format($project->expenses->sum('amount'), 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <h6 class="text-muted">Tim Assigned</h6>
                    <h3 class="text-info">{{ $project->assignedUsers->count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <h6 class="text-muted">Durasi (Hari)</h6>
                    <h3 class="text-secondary">
                        {{ \Carbon\Carbon::parse($project->start_date)->diffInDays(\Carbon\Carbon::parse($project->end_date)) }}
                    </h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Field Reports -->
    <div class="card mb-3">
        <div class="card-header">
            <h6 class="mb-0">Laporan Lapangan Terbaru</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm table-hover">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Pelapor</th>
                            <th>Aktivitas</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($project->fieldReports->take(10) as $report)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($report->report_date)->format('d/m/Y') }}</td>
                            <td>{{ $report->reporter->name }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($report->activity_description, 50) }}</td>
                            <td>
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
                            <td colspan="5" class="text-center text-muted">Belum ada laporan</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recent Expenses -->
    <div class="card">
        <div class="card-header">
            <h6 class="mb-0">Pengeluaran Terbaru</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm table-hover">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Kategori</th>
                            <th>Deskripsi</th>
                            <th>Jumlah</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($project->expenses->take(10) as $expense)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($expense->expense_date)->format('d/m/Y') }}</td>
                            <td>{{ $expense->category->name ?? '-' }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($expense->description, 40) }}</td>
                            <td>Rp {{ number_format($expense->amount, 0, ',', '.') }}</td>
                            <td>
                                @if($expense->approval_status == 'approved')
                                    <span class="badge bg-success">Approved</span>
                                @elseif($expense->approval_status == 'rejected')
                                    <span class="badge bg-danger">Rejected</span>
                                @else
                                    <span class="badge bg-warning">Pending</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('direktur.expenses.show', $expense) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">Belum ada pengeluaran</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection