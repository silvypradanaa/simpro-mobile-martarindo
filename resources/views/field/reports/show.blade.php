@extends('layouts.field')

@section('title', 'Detail Laporan')

@section('content')
<div class="container-fluid px-3 py-3">

    {{-- Header --}}
    <div class="d-flex align-items-center mb-3">
        <a href="{{ route('field.reports.index') }}" class="btn btn-sm btn-outline-secondary me-2">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h5 class="mb-0">Detail Laporan</h5>
            <small class="text-muted">{{ $report->report_date->format('d M Y') }}</small>
        </div>
        <div class="ms-auto">
            @if($report->verified_at)
                <span class="badge bg-success">✓ Terverifikasi</span>
            @else
                <span class="badge bg-warning">Pending</span>
            @endif
        </div>
    </div>

    {{-- Info Proyek --}}
    <div class="card mb-3">
        <div class="card-header bg-primary text-white">
            <h6 class="mb-0"><i class="bi bi-building"></i> Informasi Proyek</h6>
        </div>
        <div class="card-body">
            <table class="table table-sm table-borderless mb-0">
                <tr>
                    <td class="text-muted" width="40%">Proyek</td>
                    <td><strong>{{ $report->project->project_name }}</strong></td>
                </tr>
                <tr>
                    <td class="text-muted">Kode Proyek</td>
                    <td>{{ $report->project->project_code }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Tanggal Laporan</td>
                    <td>{{ $report->report_date->format('d M Y') }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Dilaporkan oleh</td>
                    <td>{{ auth()->user()->name }}</td>
                </tr>
            </table>
        </div>
    </div>

    {{-- Detail Lapangan --}}
    <div class="card mb-3">
        <div class="card-header">
            <h6 class="mb-0"><i class="bi bi-clipboard-data"></i> Detail Lapangan</h6>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-4 text-center">
                    <div class="p-2 border rounded">
                        <small class="text-muted d-block">Cuaca</small>
                        @if($report->weather === 'sunny')
                            <i class="bi bi-sun text-warning" style="font-size:1.5rem"></i>
                            <div class="small">Cerah</div>
                        @elseif($report->weather === 'rainy')
                            <i class="bi bi-cloud-rain text-primary" style="font-size:1.5rem"></i>
                            <div class="small">Hujan</div>
                        @else
                            <i class="bi bi-cloud text-secondary" style="font-size:1.5rem"></i>
                            <div class="small">Mendung</div>
                        @endif
                    </div>
                </div>
                <div class="col-4 text-center">
                    <div class="p-2 border rounded">
                        <small class="text-muted d-block">Pekerja</small>
                        <strong style="font-size:1.5rem">{{ $report->worker_count }}</strong>
                        <div class="small">orang</div>
                    </div>
                </div>
                <div class="col-4 text-center">
                    <div class="p-2 border rounded">
                        <small class="text-muted d-block">Progress</small>
                        <strong style="font-size:1.5rem">{{ $report->physical_progress_today }}%</strong>
                        <div class="small">hari ini</div>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label text-muted small">Deskripsi Aktivitas</label>
                <div class="p-3 bg-light rounded">
                    {{ $report->activity_description }}
                </div>
            </div>

            @if($report->problems)
            <div class="mb-3">
                <label class="form-label text-muted small">Kendala</label>
                <div class="p-3 bg-warning bg-opacity-10 rounded border border-warning">
                    <i class="bi bi-exclamation-triangle text-warning"></i>
                    {{ $report->problems }}
                </div>
            </div>
            @endif

            @if($report->latitude && $report->longitude)
            <div class="mb-0">
                <label class="form-label text-muted small">Lokasi GPS</label>
                <div class="p-2 bg-light rounded">
                    <i class="bi bi-geo-alt text-danger"></i>
                    {{ $report->latitude }}, {{ $report->longitude }}
                    <a href="https://maps.google.com/?q={{ $report->latitude }},{{ $report->longitude }}"
                       target="_blank" class="btn btn-sm btn-outline-primary ms-2">
                        <i class="bi bi-map"></i> Buka Maps
                    </a>
                </div>
            </div>
            @endif
        </div>
    </div>

    {{-- Foto Lapangan --}}
    @if($report->photos->count() > 0)
    <div class="card mb-3">
        <div class="card-header">
            <h6 class="mb-0">
                <i class="bi bi-images"></i> Foto Lapangan
                <span class="badge bg-secondary ms-1">{{ $report->photos->count() }}</span>
            </h6>
        </div>
        <div class="card-body">
            <div class="row g-2">
                @foreach($report->photos as $photo)
                <div class="col-6">
                    <div class="position-relative">
                        <img src="{{ Storage::url($photo->photo_path) }}"
                             class="img-fluid rounded w-100"
                             style="height:150px;object-fit:cover;cursor:pointer"
                             onclick="openPhoto('{{ Storage::url($photo->photo_path) }}')"
                             alt="Foto lapangan">
                        @if($photo->caption)
                        <div class="position-absolute bottom-0 start-0 end-0 p-1"
                             style="background:rgba(0,0,0,0.5);border-radius:0 0 4px 4px">
                            <small class="text-white">{{ $photo->caption }}</small>
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    {{-- Status Verifikasi --}}
    <div class="card mb-3">
        <div class="card-header">
            <h6 class="mb-0"><i class="bi bi-shield-check"></i> Status Verifikasi</h6>
        </div>
        <div class="card-body">
            @if($report->verified_at)
                <div class="alert alert-success mb-0">
                    <i class="bi bi-check-circle-fill"></i>
                    <strong>Laporan Terverifikasi</strong><br>
                    <small>
                        Diverifikasi oleh: <strong>{{ $report->verifier->name ?? 'Admin' }}</strong><br>
                        Pada: {{ \Carbon\Carbon::parse($report->verified_at)->format('d M Y H:i') }}
                    </small>
                    @if($report->notes)
                    <hr class="my-2">
                    <small><strong>Catatan Admin:</strong> {{ $report->notes }}</small>
                    @endif
                </div>
            @else
                <div class="alert alert-warning mb-0">
                    <i class="bi bi-hourglass-split"></i>
                    <strong>Menunggu Verifikasi</strong><br>
                    <small>Laporan ini sedang menunggu verifikasi dari admin.</small>
                </div>
            @endif
        </div>
    </div>

</div>

{{-- Modal Foto --}}
<div class="modal fade" id="photoModal" tabindex="-1">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content bg-dark">
            <div class="modal-header border-0">
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body d-flex align-items-center justify-content-center p-0">
                <img id="modalPhoto" src="" class="img-fluid" style="max-height:90vh">
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function openPhoto(url) {
    document.getElementById('modalPhoto').src = url;
    new bootstrap.Modal(document.getElementById('photoModal')).show();
}
</script>
@endpush

@endsection