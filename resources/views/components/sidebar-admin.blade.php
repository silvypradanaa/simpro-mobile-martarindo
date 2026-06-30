<div class="sidebar-header">
    <h5>Menu Utama</h5>
</div>

<ul class="nav flex-column">
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" 
           href="{{ route('admin.dashboard') }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}" 
           href="{{ route('admin.projects.index') }}">
            <i class="bi bi-folder"></i> Manajemen Proyek
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.field-reports.*') ? 'active' : '' }}" 
   href="{{ route('admin.field-reports.index') }}">
    <i class="bi bi-geo-alt-fill"></i> Laporan Lapangan
</a>
    </li>
    <li class="nav-item">
       <a class="nav-link {{ request()->routeIs('admin.expenses.*') ? 'active' : '' }}" 
   href="{{ route('admin.expenses.index') }}">
    <i class="bi bi-cash-coin"></i> Pengeluaran Proyek
</a>
    </li>
    <li class="nav-item">
       <a class="nav-link {{ request()->routeIs('admin.cash.*') ? 'active' : '' }}" 
   href="{{ route('admin.cash.index') }}">
    <i class="bi bi-wallet2"></i> Kas Kantor
</a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.documents.*') ? 'active' : '' }}" 
   href="{{ route('admin.documents.index') }}">
    <i class="bi bi-file-earmark-text"></i> Dokumen Perusahaan
    @php
            $expiring = \App\Models\Document::whereNotNull('expiry_date')
                ->whereDate('expiry_date', '>', \Carbon\Carbon::now())
                ->whereDate('expiry_date', '<=', \Carbon\Carbon::now()->addDays(30))
                ->count();
            $expired = \App\Models\Document::whereNotNull('expiry_date')
                ->whereDate('expiry_date', '<', \Carbon\Carbon::now())
                ->count();
            $total = $expiring + $expired;
        @endphp
        
        @if($total > 0)
            <span class="badge bg-danger rounded-pill ms-auto">{{ $total }}</span>
        @endif
    </a>
</a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.completed-docs.*') ? 'active' : '' }}" 
   href="{{ route('admin.completed-docs.index') }}">
    <i class="bi bi-file-earmark-check"></i> Dokumen Selesai
</a>
    </li>
</ul>

<!-- ANALISIS -->
<div class="sidebar-section-title">ANALISIS</div>

<a class="nav-link {{ request()->routeIs('admin.accounting.*') ? 'active' : '' }}" 
   href="{{ route('admin.accounting.index') }}">
    <i class="bi bi-graph-up-arrow"></i> Akuntansi
</a>
    </li>
    <li class="nav-item">
         <a class="nav-link {{ request()->routeIs('admin.performance.*') ? 'active' : '' }}" 
       href="{{ route('admin.performance.index') }}">
        <i class="bi bi-graph-up me-2"></i>
        Analisis Kinerja
    </a>
    </li>
</ul>

<div class="sidebar-header mt-4">
    <h5>Pengaturan</h5>
</div>

<!-- User Management -->
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" 
       href="{{ route('admin.users.index') }}">
        <i class="bi bi-people me-2"></i>
        Manajemen User
        
        @php
            $pendingCount = \App\Models\User::where('approval_status', 'pending')->count();
        @endphp
        
        @if($pendingCount > 0)
            <span class="badge bg-danger rounded-pill ms-auto">{{ $pendingCount }}</span>
        @endif
    </a>
</li>

