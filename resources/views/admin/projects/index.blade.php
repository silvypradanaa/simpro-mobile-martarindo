@extends('layouts.admin')

@section('title', 'Manajemen Proyek')

@section('content')
<div class="row">
    <div class="col-12">
        <h2>Manajemen Proyek</h2>
        <p class="text-muted">Kelola semua proyek perusahaan</p>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

{{-- Generate Report --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <h5 class="card-title mb-3">📄 Generate Laporan Bulanan</h5>
        <form method="POST" action="{{ route('admin.projects.generate-monthly-report') }}" target="_blank">
            @csrf
            <div class="row align-items-end">
                <div class="col-md-6">
                    <label class="form-label">Pilih Bulan & Tahun</label>
                    <input type="month" name="month" class="form-control" value="{{ date('Y-m') }}" required>
                </div>
                <div class="col-md-6">
                    <button type="submit" class="btn btn-danger w-100">
                        <i class="bi bi-file-pdf"></i> Download Laporan Bulanan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card mt-3">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Daftar Proyek</span>
        <a href="{{ route('admin.projects.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle"></i> Tambah Proyek
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Proyek</th>
                        <th>Dinas/Klien</th>
                        <th>Tahun</th>
                        <th>Nilai Kontrak</th>
                        <th>Tgl Mulai</th>
                        <th>Tgl Selesai</th>
                        <th>Sisa Hari</th>
                        <th>Status</th>
                        <th>Progress</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($projects as $project)
                    @php
                        $sisaHari = \Carbon\Carbon::today()->diffInDays($project->end_date, false);
                    @endphp
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $project->project_code }}</strong></td>
                        <td>{{ $project->project_name }}</td>
                        <td>{{ $project->client_agency }}</td>
                        <td>{{ $project->year }}</td>
                        <td>Rp {{ number_format($project->contract_value, 0, ',', '.') }}</td>
                        <td>{{ $project->start_date->format('d/m/Y') }}</td>
                        <td>{{ $project->end_date->format('d/m/Y') }}</td>
                        <td>
                            @if(in_array($project->status, ['completed','closed']))
                                <span class="badge bg-secondary">Selesai</span>
                            @elseif($sisaHari < 0)
                                <span class="badge bg-danger">Lewat {{ abs($sisaHari) }} hari</span>
                            @elseif($sisaHari <= 7)
                                <span class="badge bg-danger">{{ $sisaHari }} hari lagi</span>
                            @elseif($sisaHari <= 30)
                                <span class="badge bg-warning text-dark">{{ $sisaHari }} hari lagi</span>
                            @else
                                <span class="badge bg-success">{{ $sisaHari }} hari lagi</span>
                            @endif
                        </td>
                        <td>
                            @if($project->status === 'planning')
                                <span class="badge bg-secondary">PLANNING</span>
                            @elseif($project->status === 'ongoing')
                                <span class="badge bg-success">ONGOING</span>
                            @elseif($project->status === 'completed')
                                <span class="badge bg-primary">COMPLETED</span>
                            @else
                                <span class="badge bg-dark">CLOSED</span>
                            @endif
                        </td>
                        <td style="min-width:120px">
                            <div class="progress" style="height:20px">
                                <div class="progress-bar
                                    @if($project->physical_progress >= 75) bg-success
                                    @elseif($project->physical_progress >= 50) bg-info
                                    @elseif($project->physical_progress >= 25) bg-warning
                                    @else bg-danger @endif"
                                    role="progressbar"
                                    style="width:{{ $project->physical_progress }}%">
                                    {{ $project->physical_progress }}%
                                </div>
                            </div>
                        </td>
                        <td style="min-width:170px">
                            <a href="{{ route('admin.projects.show', $project) }}"
                               class="btn btn-sm btn-info text-white" title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('admin.projects.timeline', $project) }}"
                               class="btn btn-sm btn-success" title="Timeline">
                                <i class="bi bi-clock-history"></i>
                            </a>
                            <a href="{{ route('admin.projects.edit', $project) }}"
                               class="btn btn-sm btn-warning" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Yakin ingin menghapus proyek ini?')"
                                        title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="12" class="text-center text-muted">Belum ada proyek</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection