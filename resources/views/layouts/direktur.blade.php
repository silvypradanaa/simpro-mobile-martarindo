<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Direktur') - Martarindo</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #1e3c72 0%, #2a5298 100%);
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 12px 20px;
            margin: 5px 10px;
            border-radius: 8px;
            transition: all 0.3s;
        }
        .sidebar .nav-link:hover {
            background-color: rgba(255,255,255,0.1);
            color: #fff;
        }
        .sidebar .nav-link.active {
            background-color: rgba(255,255,255,0.2);
            color: #fff;
            font-weight: 600;
        }
        .sidebar .nav-link i {
            font-size: 1.2rem;
            margin-right: 10px;
        }
        .navbar {
            background-color: #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            transition: transform 0.2s;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        .stat-card {
            border-left: 4px solid;
            padding: 20px;
        }
        .stat-card.primary {
            border-left-color: #0d6efd;
        }
        .stat-card.success {
            border-left-color: #198754;
        }
        .stat-card.warning {
            border-left-color: #ffc107;
        }
        .stat-card.info {
            border-left-color: #0dcaf0;
        }
        .badge-view-only {
            background-color: #6c757d;
            font-size: 0.75rem;
            padding: 4px 8px;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar p-0">
                <div class="p-3 text-white">
                    <h4 class="mb-0">
                        <i class="bi bi-building"></i>
                        Martarindo
                    </h4>
                    <small class="text-white-50">Dashboard Direktur</small>
                </div>
                
                <nav class="nav flex-column mt-3">
                    <!-- Dashboard -->
                    <a class="nav-link {{ request()->routeIs('direktur.dashboard') ? 'active' : '' }}" 
                       href="{{ route('direktur.dashboard') }}">
                        <i class="bi bi-speedometer2"></i>
                        Dashboard
                    </a>
                    
                    <!-- Projects -->
                    <a class="nav-link {{ request()->routeIs('direktur.projects.*') ? 'active' : '' }}" 
                       href="{{ route('direktur.projects.index') }}">
                        <i class="bi bi-folder"></i>
                        Proyek
                        <span class="badge badge-view-only ms-2">View</span>
                    </a>
                    
                    <!-- Field Reports -->
                    <a class="nav-link {{ request()->routeIs('direktur.field-reports.*') ? 'active' : '' }}" 
                       href="{{ route('direktur.field-reports.index') }}">
                        <i class="bi bi-file-text"></i>
                        Laporan Lapangan
                        <span class="badge badge-view-only ms-2">View</span>
                    </a>
                    
                    <!-- Expenses -->
                    <a class="nav-link {{ request()->routeIs('direktur.expenses.*') ? 'active' : '' }}" 
                       href="{{ route('direktur.expenses.index') }}">
                        <i class="bi bi-credit-card"></i>
                        Pengeluaran
                        <span class="badge badge-view-only ms-2">View</span>
                    </a>
                    
                    <!-- Cash -->
                    <a class="nav-link {{ request()->routeIs('direktur.cash.*') ? 'active' : '' }}" 
                       href="{{ route('direktur.cash.index') }}">
                        <i class="bi bi-cash-stack"></i>
                        Kas Kantor
                        <span class="badge badge-view-only ms-2">View</span>
                    </a>
                    <a class="nav-link {{ request()->routeIs('direktur.fund-requests.*') ? 'active' : '' }}" 
   href="{{ route('direktur.fund-requests.index') }}">
    <i class="bi bi-wallet2"></i>
    Pengajuan Dana
    <span class="badge badge-view-only ms-2">View</span>
</a>
                    <hr class="text-white-50 mx-3">
                    
                    <!-- Logout -->
                    <form method="POST" action="{{ route('logout') }}" class="px-3">
                        @csrf
                        <button type="submit" class="btn btn-outline-light w-100">
                            <i class="bi bi-box-arrow-right"></i>
                            Logout
                        </button>
                    </form>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 p-0">
                <!-- Top Navbar -->
                <nav class="navbar navbar-expand-lg navbar-light bg-white px-4">
                    <div class="container-fluid">
                        <span class="navbar-brand mb-0 h1">@yield('page-title', 'Dashboard')</span>
                        
                        <div class="d-flex align-items-center">
                            <span class="me-3 text-muted">
                                <i class="bi bi-person-circle"></i>
                                {{ auth()->user()->name }}
                            </span>
                            <span class="badge bg-secondary">Direktur</span>
                        </div>
                    </div>
                </nav>

                <!-- Page Content -->
                <main class="p-4">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @yield('content')
                </main>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>