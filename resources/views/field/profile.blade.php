@extends('layouts.field')

@section('title', 'Profil Saya')

@section('content')
<div class="container-fluid px-3 py-3">

    <div class="d-flex align-items-center mb-3">
        <a href="{{ route('field.dashboard') }}" class="btn btn-sm btn-outline-secondary me-2">
            <i class="bi bi-arrow-left"></i>
        </a>
        <h5 class="mb-0">Profil Saya</h5>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- Info Card --}}
    <div class="card mb-3">
        <div class="card-body text-center py-4">
            <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center mb-3"
                 style="width:80px;height:80px;font-size:2rem;">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <h5 class="mb-1">{{ $user->name }}</h5>
            <span class="badge bg-primary">{{ ucfirst($user->role) }}</span>
            <p class="text-muted mt-2 mb-0">{{ $user->email }}</p>
        </div>
    </div>

    {{-- Form Edit Profil --}}
    <div class="card mb-3">
        <div class="card-header bg-primary text-white">
            <h6 class="mb-0"><i class="bi bi-person-circle"></i> Edit Profil</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('field.profile.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                           name="name" value="{{ old('name', $user->name) }}" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" value="{{ $user->email }}" disabled>
                    <small class="text-muted">Email tidak dapat diubah</small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nomor HP</label>
                    <input type="text" class="form-control @error('phone') is-invalid @enderror"
                           name="phone" value="{{ old('phone', $user->phone) }}"
                           placeholder="Contoh: 08123456789">
                    @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    <small class="text-muted">Nomor HP digunakan untuk notifikasi WhatsApp</small>
                </div>

                <hr>
                <h6 class="text-muted mb-3">Ganti Password <small>(Opsional)</small></h6>

                <div class="mb-3">
                    <label class="form-label">Password Lama</label>
                    <input type="password" class="form-control @error('current_password') is-invalid @enderror"
                           name="current_password" placeholder="Isi jika ingin ganti password">
                    @error('current_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Password Baru</label>
                    <input type="password" class="form-control @error('new_password') is-invalid @enderror"
                           name="new_password" placeholder="Minimal 6 karakter">
                    @error('new_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Konfirmasi Password Baru</label>
                    <input type="password" class="form-control"
                           name="new_password_confirmation" placeholder="Ulangi password baru">
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Info Akun --}}
    <div class="card">
        <div class="card-header">
            <h6 class="mb-0"><i class="bi bi-info-circle"></i> Info Akun</h6>
        </div>
        <div class="card-body">
            <table class="table table-sm table-borderless mb-0">
                <tr>
                    <td class="text-muted" width="40%">Username</td>
                    <td><strong>{{ $user->username }}</strong></td>
                </tr>
                <tr>
                    <td class="text-muted">Role</td>
                    <td><span class="badge bg-primary">{{ ucfirst($user->role) }}</span></td>
                </tr>
                <tr>
                    <td class="text-muted">Status</td>
                    <td><span class="badge bg-success">Aktif</span></td>
                </tr>
                <tr>
                    <td class="text-muted">Bergabung</td>
                    <td>{{ $user->created_at->format('d M Y') }}</td>
                </tr>
            </table>
        </div>
    </div>

</div>
@endsection