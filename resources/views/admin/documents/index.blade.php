@extends('layouts.admin')

@section('title', 'Dokumen Perusahaan')

@section('content')
<div class="row">
    <div class="col-12">
        <h2>Dokumen Perusahaan</h2>
        <p class="text-muted">Kelola dokumen perizinan, pajak, sertifikat, dan legal perusahaan</p>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<!-- Alert Cards -->
<div class="row mb-3">
    @if($expiredCount > 0)
    <div class="col-md-6">
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-triangle-fill"></i> 
            <strong>{{ $expiredCount }} Dokumen Expired!</strong> 
            Segera perpanjang dokumen yang sudah kadaluarsa.
        </div>
    </div>
    @endif
    
    @if($expiringSoonCount > 0)
    <div class="col-md-6">
        <div class="alert alert-warning">
            <i class="bi bi-clock-fill"></i> 
            <strong>{{ $expiringSoonCount }} Dokumen Segera Kadaluarsa!</strong> 
            Dokumen akan expired dalam 90 hari.
        </div>
    </div>
    @endif
</div>

<!-- Filter -->
<div class="card mb-3">
    <div class="card-body">
        <form action="{{ route('admin.documents.index') }}" method="GET" class="row g-3">
            
        <div class="col-12">
                <div class="input-group">
                    <span class="input-group-text bg-white">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" 
                           class="form-control" 
                           name="search" 
                           value="{{ request('search') }}"
                           placeholder="Cari nama dokumen, nomor, atau tipe... (contoh: Silvy, KTP, 6303...)">
                    @if(request('search'))
                    <a href="{{ route('admin.documents.index', array_merge(request()->except('search'), [])) }}" 
                       class="btn btn-outline-secondary">
                        <i class="bi bi-x-lg"></i>
                    </a>
                    @endif
                </div>
            </div>
        
        <div class="col-md-4">
                <label for="category_id" class="form-label">Filter by Kategori</label>
                <select class="form-select" id="category_id" name="category_id" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->category_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label for="status" class="form-label">Filter by Status</label>
                <select class="form-select" id="status" name="status" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="expiring_soon" {{ request('status') === 'expiring_soon' ? 'selected' : '' }}>Segera Kadaluarsa</option>
                    <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>Expired</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">&nbsp;</label>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.documents.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Reset
                    </a>
                    <a href="{{ route('admin.documents.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Tambah Dokumen
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- List Dokumen -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
    <span>
        Daftar Dokumen ({{ $documents->count() }})
        @if(request('search'))
            <span class="badge bg-info ms-2">
                Hasil pencarian: "{{ request('search') }}"
            </span>
        @endif
    </span>
</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kategori</th>
                        <th>Nama Dokumen</th>
                        <th>Nomor</th>
                        <th>Tipe</th>
                        <th>Tanggal Terbit</th>
                        <th>Tanggal Expired</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($documents as $document)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <span class="badge bg-secondary">{{ $document->category->category_name }}</span>
                        </td>
                        <td>
                            <strong>{{ $document->document_name }}</strong>
                        </td>
                        <td>{{ $document->document_number }}</td>
                        <td>{{ $document->document_type }}</td>
                        <td>{{ $document->issue_date->format('d M Y') }}</td>
                        <td>
                            @if($document->expiry_date)
                                {{ $document->expiry_date->format('d M Y') }}
                                @if($document->days_until_expiry !== null)
                                    <br>
                                    @if($document->days_until_expiry < 0)
                                    <small class="text-danger">({{ abs($document->days_until_expiry) }} hari lalu)</small>
                                    @elseif($document->days_until_expiry == 0)
                                        <small class="text-danger">(Hari ini!)</small>
                                    @elseif($document->days_until_expiry <= 90)
                                        <small class="text-warning">({{ $document->days_until_expiry }} hari lagi)</small>
                                    @endif
                                @endif
                            @else
                                <span class="text-muted">Tidak ada batas waktu</span>
                            @endif
                        </td>
                        <td>
                            @if($document->isExpired())
                                <span class="badge bg-danger">Expired</span>
                            @elseif($document->isExpiringSoon())
                                <span class="badge bg-warning">Segera Kadaluarsa</span>
                            @else
                                <span class="badge bg-success">{{ ucfirst($document->status) }}</span>
                            @endif
                        </td>
                       <td>
    <a href="{{ route('admin.documents.show', $document) }}" 
       class="btn btn-sm btn-info text-white" title="Detail">
        <i class="bi bi-eye"></i>
    </a>
    {{-- ⭐ TAMBAH TOMBOL EDIT --}}
    <a href="{{ route('admin.documents.edit', $document) }}" 
       class="btn btn-sm btn-warning text-white" title="Edit">
        <i class="bi bi-pencil"></i>
    </a>
    <form action="{{ route('admin.documents.destroy', $document) }}" 
          method="POST" class="d-inline">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-sm btn-danger" 
                onclick="return confirm('Yakin ingin menghapus dokumen ini?')" title="Hapus">
            <i class="bi bi-trash"></i>
        </button>
    </form>
</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted">Belum ada dokumen</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection