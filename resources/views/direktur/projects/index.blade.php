@extends('layouts.direktur')

@section('title', 'Daftar Proyek')
@section('page-title', 'Daftar Proyek')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="card-title mb-0">Semua Proyek</h5>
                <span class="badge bg-secondary">View Only</span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Nama Proyek</th>
                            <th>Dinas</th>         {{-- ⭐ klien → dinas --}}
                            <th>Nilai Kontrak</th>
                            <th>Progress</th>
                            <th>Status</th>
                            <th>Sisa Hari</th>      {{-- ⭐ BARU --}}
                            <th>Sisa Anggaran</th>  {{-- ⭐ BARU --}}
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($projects as $project)
                        @php
                            $sisaHari     = \Carbon\Carbon::today()->diffInDays($project->end_date, false);
                            $totalExpense = $project->expenses->where('approval_status', 'approved')->sum('amount');
                            $sisaAnggaran = $project->contract_value - $totalExpense;
                        @endphp
                        <tr>
                            <td><strong>{{ $project->project_code }}</strong></td>
                            <td>{{ $project->project_name }}</td>
                            <td>{{ $project->client_agency }}</td> {{-- ⭐ fix kolom --}}
                            <td>Rp {{ number_format($project->contract_value, 0, ',', '.') }}</td>
                            <td style="min-width:120px">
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
                            <td>
                                @if($sisaHari > 0)
                                    <span class="badge {{ $sisaHari <= 30 ? 'bg-danger' : ($sisaHari <= 90 ? 'bg-warning text-dark' : 'bg-success') }}">
                                        {{ $sisaHari }} hari
                                    </span>
                                @elseif($sisaHari == 0)
                                    <span class="badge bg-danger">Hari ini!</span>
                                @else
                                    <span class="badge bg-dark">Lewat {{ abs($sisaHari) }} hari</span>
                                @endif
                            </td>
                            <td>
                                <span class="{{ $sisaAnggaran >= 0 ? 'text-success' : 'text-danger' }} fw-bold">
                                    Rp {{ number_format($sisaAnggaran, 0, ',', '.') }}
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('direktur.projects.show', $project) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">Belum ada proyek</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection