<nav class="navbar navbar-expand-lg navbar-custom">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
            <i class="bi bi-building"></i> SIMPRO Mobile
        </a>
        
        <div class="ms-auto d-flex align-items-center">
            <span class="text-muted me-3" style="font-size: 0.875rem;">
                {{ auth()->user()->name }}
                <span class="badge bg-secondary">{{ strtoupper(auth()->user()->role) }}</span>
            </span>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </div>
    </div>
</nav>