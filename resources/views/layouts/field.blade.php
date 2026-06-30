<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - SIMPRO Mobile</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Custom CSS -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    
    <style>
        /* Mobile-First Styles */
        body {
            padding-bottom: 70px; /* Space for bottom nav */
        }
        
        .mobile-header {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: white;
            border-bottom: 1px solid #e0e0e0;
            padding: 1rem;
        }
        
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: white;
            border-top: 1px solid #e0e0e0;
            padding: 0.5rem 0;
            z-index: 1000;
        }
        
        .bottom-nav .nav-item {
            flex: 1;
            text-align: center;
        }
        
        .bottom-nav .nav-link {
            display: flex;
            flex-direction: column;
            align-items: center;
            color: #7F8C8D;
            font-size: 0.75rem;
            padding: 0.5rem;
            position: relative;
        }
        
        .bottom-nav .nav-link.active {
            color: #2C3E50;
            font-weight: 600;
        }
        
        .bottom-nav .nav-link i {
            font-size: 1.5rem;
            margin-bottom: 0.25rem;
        }

        /* Badge in Bottom Nav */
        .bottom-nav .nav-link .badge {
            position: absolute;
            top: 2px;
            right: 10px;
            font-size: 0.6rem;
            padding: 2px 5px;
            border-radius: 10px;
        }

        .bottom-nav .nav-link .badge.bg-danger {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.7);
            }
            70% {
                box-shadow: 0 0 0 8px rgba(220, 53, 69, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(220, 53, 69, 0);
            }
        }
        
        /* Button Touch-Friendly */
        .btn {
            min-height: 44px;
            padding: 0.75rem 1rem;
        }
        
        .form-control,
        .form-select {
            min-height: 44px;
        }

        /* Card Styles */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            margin-bottom: 1rem;
        }

        .card:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <!-- Mobile Header -->
    <div class="mobile-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0">SIMPRO Mobile</h5>
                <small class="text-muted">{{ auth()->user()->name }}</small>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-success">{{ strtoupper(auth()->user()->role) }}</span>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container-fluid p-3">
        <!-- Flash Messages -->
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-x-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <strong>Terdapat kesalahan:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @yield('content')
    </div>
    
    <!-- Bottom Navigation -->
    <nav class="bottom-nav">
        <ul class="nav">
            <!-- Home -->
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('field.dashboard') ? 'active' : '' }}" 
                   href="{{ route('field.dashboard') }}">
                    <i class="bi bi-house-door"></i>
                    <span>Home</span>
                </a>
            </li>

            <!-- Laporan -->
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('field.reports.*') ? 'active' : '' }}" 
                   href="{{ route('field.reports.index') }}">
                    <i class="bi bi-clipboard-data"></i>
                    <span>Laporan</span>
                </a>
            </li>

            <!-- 👇 TAMBAHAN BARU - Pengajuan Dana -->
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('field.fund-requests.*') ? 'active' : '' }}" 
                   href="{{ route('field.fund-requests.index') }}">
                    <i class="bi bi-wallet2"></i>
                    <span>Dana</span>
                    @php
                        $newApprovedCount = \App\Models\FundRequest::where('requested_by', auth()->id())
                            ->where('status', 'approved')
                            ->where('approved_at', '>=', now()->subDays(7))
                            ->count();
                    @endphp
                    @if($newApprovedCount > 0)
                    <span class="badge bg-danger">{{ $newApprovedCount }}</span>
                    @endif
                </a>
            </li>

            <!-- Buat Laporan -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('field.reports.create') }}">
                    <i class="bi bi-plus-circle-fill"></i>
                    <span>Buat</span>
                </a>
            </li>

            <!-- Profil / Settings -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('field.profile') }}">
                    <i class="bi bi-person"></i>
                    <span>Profil</span>
                </a>
            </li>
        </ul>
    </nav>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    @stack('scripts')
</body>
</html>