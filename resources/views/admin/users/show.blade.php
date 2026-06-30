@extends('layouts.admin')

@section('title', 'Detail User')

@section('content')
<div class="row">
    <div class="col-12">
        <h2>Detail User</h2>
        <p class="text-muted">Informasi lengkap user</p>
    </div>
</div>

<div class="card mt-3">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Informasi User</span>
        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-warning btn-sm">
            <i class="bi bi-pencil"></i> Edit
        </a>
    </div>
    <div class="card-body">
        <table class="table">
            <tr>
                <th width="200">Nama Lengkap</th>
                <td>{{ $user->name }}</td>
            </tr>
            <tr>
                <th>Username</th>
                <td>{{ $user->username }}</td>
            </tr>
            <tr>
                <th>Email</th>
                <td>{{ $user->email ?? '-' }}</td>
            </tr>
            <tr>
                <th>No HP</th>
                <td>{{ $user->phone ?? '-' }}</td>
            </tr>
            <tr>
                <th>Role</th>
                <td>
                    <span class="badge 
                        @if($user->role === 'admin') bg-danger
                        @elseif($user->role === 'direktur') bg-primary
                        @elseif($user->role === 'supervisor') bg-success
                        @else bg-warning
                        @endif">
                        {{ strtoupper($user->role) }}
                    </span>
                </td>
            </tr>
            <tr>
                <th>Status</th>
                <td>
                    @if($user->is_active)
                        <span class="badge bg-success">Aktif</span>
                    @else
                        <span class="badge bg-secondary">Nonaktif</span>
                    @endif
                </td>
            </tr>
            <tr>
                <th>Terdaftar Sejak</th>
                <td>{{ $user->created_at->format('d M Y H:i') }}</td>
            </tr>
        </table>
    </div>
</div>

<div class="card mt-3">
    <div class="card-header">
        Proyek yang Ditugaskan
    </div>
    <div class="card-body">
        @if($user->projects->count() > 0)
        <div class="table-responsive">
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Proyek</th>
                        <th>Status</th>
                        <th>Tanggal Ditugaskan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($user->projects as $project)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $project->project_name }}</td>
                        <td>
                            <span class="badge 
                                @if($project->status === 'planning') bg-secondary
                                @elseif($project->status === 'ongoing') bg-success
                                @elseif($project->status === 'completed') bg-primary
                                @else bg-dark
                                @endif">
                                {{ strtoupper($project->status) }}
                            </span>
                        </td>
                        <td>{{ $project->pivot->assigned_at ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <p class="text-muted">User ini belum ditugaskan ke proyek manapun.</p>
        @endif
    </div>
</div>

<div class="mt-3">
    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>
@endsection