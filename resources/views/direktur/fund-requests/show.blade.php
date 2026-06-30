@extends('layouts.direktur')

@section('title', 'Detail Pengajuan Dana')
@section('page-title', 'Detail Pengajuan Dana')

@section('content')
<div class="container-fluid">

    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('direktur.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('direktur.fund-requests.index') }}">Pengajuan Dana</a></li>
            <li class="breadcrumb-item active">#{{ $fundRequest->id }}</li>
        </ol>
    </nav>

    {{-- Header Card --}}
    <div class="card mb-3">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-wallet2"></i> Pengajuan Dana #{{ $fundRequest->id }}
            </h5>
            <div>
                {!! $fundRequest->status_badge !!}
                @if($fundRequest->status !== 'waiting_director')
                    <span class="badge bg-secondary ms-1">View Only</span>
                @endif
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                {{-- Kolom Kiri --}}
                <div class="col-md-6">
                    <table class="table table-borderless table-sm">
                        <tr>
                            <th width="40%">Pengaju:</th>
                            <td>{{ $fundRequest->requester->name }}
                                <span class="badge bg-secondary ms-1">{{ ucfirst($fundRequest->requester->role) }}</span>
                            </td>
                        </tr>
                        <tr>
                            <th>Proyek:</th>
                            <td>{{ $fundRequest->project->project_name }}</td>
                        </tr>
                        <tr>
                            <th>Kategori:</th>
                            <td>
                                <span class="badge bg-info">{{ $fundRequest->category->category_name }}</span>
                                @if($fundRequest->isSalaryCategory())
                                    <span class="badge bg-warning text-dark ms-1">💰 Upah/Gaji</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Jumlah:</th>
                            <td>
                                <strong class="text-success fs-5">
                                    Rp {{ number_format($fundRequest->amount, 0, ',', '.') }}
                                </strong>
                                @if($fundRequest->amount > 500000)
                                    <span class="badge bg-danger ms-1">⚠️ >500rb</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Tanggal Ajuan:</th>
                            <td>{{ $fundRequest->request_date->format('d M Y') }}</td>
                        </tr>
                    </table>
                </div>

                {{-- Kolom Kanan --}}
                <div class="col-md-6">
                    <table class="table table-borderless table-sm">
                        <tr>
                            <th width="40%">Keperluan:</th>
                            <td>{{ $fundRequest->description }}</td>
                        </tr>
                        @if($fundRequest->notes)
                        <tr>
                            <th>Catatan Admin:</th>
                            <td>{{ $fundRequest->notes }}</td>
                        </tr>
                        @endif
                        @if($fundRequest->status === 'rejected' && $fundRequest->director_notes)
                        <tr>
                            <th>Alasan Tolak:</th>
                            <td class="text-danger">{{ $fundRequest->director_notes }}</td>
                        </tr>
                        @endif
                        @if(in_array($fundRequest->status, ['director_approved', 'approved', 'waiting_proof', 'completed']) && $fundRequest->director_notes)
                        <tr>
                            <th>Catatan Direktur:</th>
                            <td class="text-primary">{{ $fundRequest->director_notes }}</td>
                        </tr>
                        @endif
                    </table>
                </div>
            </div>

            {{-- File Nota dari Mandor --}}
            @if($fundRequest->receipt_path)
            <hr>
            <h6><i class="bi bi-paperclip"></i> File/Nota dari Mandor:</h6>
            <a href="{{ Storage::url($fundRequest->receipt_path) }}" target="_blank"
               class="btn btn-sm btn-outline-primary">
                <i class="bi bi-eye"></i> Lihat File
            </a>
            @endif
        </div>
    </div>

    {{-- Timeline Status --}}
    <div class="card mb-3">
        <div class="card-header">
            <h6 class="mb-0"><i class="bi bi-clock-history"></i> Timeline Proses</h6>
        </div>
        <div class="card-body">
            <div class="d-flex flex-wrap gap-2">
                {{-- Step 1 --}}
                <div class="text-center p-2 border rounded {{ in_array($fundRequest->status, ['pending','waiting_director','director_approved','approved','waiting_proof','completed']) ? 'border-success bg-success bg-opacity-10' : 'border-secondary' }}" style="min-width:120px">
                    <i class="bi bi-send {{ in_array($fundRequest->status, ['pending','waiting_director','director_approved','approved','waiting_proof','completed']) ? 'text-success' : 'text-muted' }}"></i>
                    <div class="small fw-bold mt-1">Diajukan</div>
                    <div class="small text-muted">{{ $fundRequest->request_date->format('d M Y') }}</div>
                </div>

                <div class="d-flex align-items-center text-muted">→</div>

                {{-- Step 2 --}}
                <div class="text-center p-2 border rounded {{ in_array($fundRequest->status, ['waiting_director','director_approved','approved','waiting_proof','completed']) ? 'border-primary bg-primary bg-opacity-10' : 'border-secondary' }}" style="min-width:120px">
                    <i class="bi bi-person-check {{ in_array($fundRequest->status, ['waiting_director','director_approved','approved','waiting_proof','completed']) ? 'text-primary' : 'text-muted' }}"></i>
                    <div class="small fw-bold mt-1">Review Admin</div>
                    <div class="small text-muted">Forward ke Direktur</div>
                </div>

                <div class="d-flex align-items-center text-muted">→</div>

                {{-- Step 3 --}}
                <div class="text-center p-2 border rounded {{ in_array($fundRequest->status, ['director_approved','approved','waiting_proof','completed']) ? 'border-success bg-success bg-opacity-10' : ($fundRequest->status === 'waiting_director' ? 'border-warning bg-warning bg-opacity-10' : 'border-secondary') }}" style="min-width:120px">
                    <i class="bi bi-building {{ in_array($fundRequest->status, ['director_approved','approved','waiting_proof','completed']) ? 'text-success' : ($fundRequest->status === 'waiting_director' ? 'text-warning' : 'text-muted') }}"></i>
                    <div class="small fw-bold mt-1">Direktur</div>
                    <div class="small text-muted">
                        @if($fundRequest->director_approved_at)
                            {{ $fundRequest->director_approved_at->format('d M Y') }}
                        @else
                            {{ $fundRequest->status === 'waiting_director' ? 'Menunggu...' : '-' }}
                        @endif
                    </div>
                </div>

                <div class="d-flex align-items-center text-muted">→</div>

                {{-- Step 4 --}}
                <div class="text-center p-2 border rounded {{ in_array($fundRequest->status, ['approved','waiting_proof','completed']) ? 'border-success bg-success bg-opacity-10' : 'border-secondary' }}" style="min-width:120px">
                    <i class="bi bi-cash-coin {{ in_array($fundRequest->status, ['approved','waiting_proof','completed']) ? 'text-success' : 'text-muted' }}"></i>
                    <div class="small fw-bold mt-1">Transfer</div>
                    <div class="small text-muted">
                        @if($fundRequest->transfer_date)
                            {{ $fundRequest->transfer_date->format('d M Y') }}
                        @else
                            -
                        @endif
                    </div>
                </div>

                <div class="d-flex align-items-center text-muted">→</div>

                {{-- Step 5 --}}
                <div class="text-center p-2 border rounded {{ $fundRequest->status === 'completed' ? 'border-success bg-success bg-opacity-10' : ($fundRequest->status === 'waiting_proof' ? 'border-warning bg-warning bg-opacity-10' : 'border-secondary') }}" style="min-width:120px">
                    <i class="bi bi-patch-check {{ $fundRequest->status === 'completed' ? 'text-success' : ($fundRequest->status === 'waiting_proof' ? 'text-warning' : 'text-muted') }}"></i>
                    <div class="small fw-bold mt-1">Selesai</div>
                    <div class="small text-muted">
                        @if($fundRequest->completed_at)
                            {{ $fundRequest->completed_at->format('d M Y') }}
                        @else
                            -
                        @endif
                    </div>
                </div>
            </div>

            {{-- Rejected --}}
            @if($fundRequest->status === 'rejected')
            <div class="alert alert-danger mt-3 mb-0">
                <i class="bi bi-x-circle-fill"></i>
                <strong>Ditolak</strong> — {{ $fundRequest->director_notes ?? $fundRequest->rejection_reason ?? '-' }}
            </div>
            @endif
        </div>
    </div>

    {{-- Form Approve/Reject — hanya muncul jika waiting_director --}}
    @if($fundRequest->status === 'waiting_director')
    <div class="row">
        {{-- Approve --}}
        <div class="col-md-6 mb-3">
            <div class="card border-success">
                <div class="card-header bg-success text-white">
                    <h6 class="mb-0"><i class="bi bi-check-circle"></i> Setujui Pengajuan</h6>
                </div>
                <div class="card-body">
                   <form action="{{ route('direktur.fund-requests.approve', $fundRequest) }}" 
      method="POST" enctype="multipart/form-data">
    @csrf
    <p class="text-muted small mb-3">
        Dengan menyetujui, admin akan diberitahu via WA untuk memproses transfer.
    </p>
    <div class="mb-3">
        <label class="form-label">Catatan (Opsional)</label>
        <textarea name="director_notes" class="form-control" rows="2"
                  placeholder="Catatan untuk admin..."></textarea>
    </div>

    <hr>
    <div class="alert alert-info py-2">
        <i class="bi bi-info-circle"></i>
        <small>Jika Anda sudah transfer, upload buktinya. Admin tinggal teruskan ke mandor.</small>
    </div>

    <div class="mb-3">
        <label class="form-label">Upload Bukti Transfer (Opsional)</label>
        <input type="file" name="director_transfer_proof" class="form-control"
               accept=".jpg,.jpeg,.png,.pdf"
               onchange="document.getElementById('showTFDate').style.display = this.files.length ? 'block' : 'none'">
        <small class="text-muted">Format: JPG, PNG, PDF | Max: 2MB</small>
    </div>

    <div class="mb-3" id="showTFDate" style="display:none">
        <label class="form-label">Tanggal Transfer</label>
        <input type="date" name="director_transfer_date" class="form-control"
               value="{{ date('Y-m-d') }}">
    </div>

    <button type="submit" class="btn btn-success w-100"
            onclick="return confirm('Yakin menyetujui pengajuan dana ini?')">
        <i class="bi bi-check-circle"></i> Setujui Pengajuan
    </button>
</form>
                </div>
            </div>
        </div>

        {{-- Reject --}}
        <div class="col-md-6 mb-3">
            <div class="card border-danger">
                <div class="card-header bg-danger text-white">
                    <h6 class="mb-0"><i class="bi bi-x-circle"></i> Tolak Pengajuan</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('direktur.fund-requests.reject', $fundRequest) }}" method="POST">
                        @csrf
                        <p class="text-muted small mb-3">
                            Penolakan akan diberitahu ke admin dan mandor via WA.
                        </p>
                        <div class="mb-3">
                            <label class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                            <textarea name="director_notes" class="form-control" rows="3"
                                      placeholder="Jelaskan alasan penolakan..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-danger w-100"
                                onclick="return confirm('Yakin menolak pengajuan dana ini?')">
                            <i class="bi bi-x-circle"></i> Tolak Pengajuan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif

    <a href="{{ route('direktur.fund-requests.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>

</div>
@endsection