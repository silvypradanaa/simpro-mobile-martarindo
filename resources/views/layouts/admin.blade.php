<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - SIMPRO Mobile</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Custom CSS -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    
    <style>
        /* Sidebar Styles - WHITE VERSION */
        .sidebar {
            min-height: 100vh;
            background-color: #ffffff;
            border-right: 1px solid #dee2e6;
            box-shadow: 2px 0 5px rgba(0,0,0,0.05);
        }

        .sidebar-header {
            padding: 1.5rem 1rem;
            background-color: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
        }

        .sidebar-header h5 {
            margin: 0;
            color: #2c3e50;
            font-weight: 600;
        }

        .sidebar-header small {
            color: #6c757d;
        }

        .sidebar .nav-link {
            color: #495057;
            padding: 12px 20px;
            margin: 5px 10px;
            border-radius: 8px;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.95rem;
        }

        .sidebar .nav-link:hover {
            background-color: #f8f9fa;
            color: #0d6efd;
        }

        .sidebar .nav-link.active {
            background-color: #e7f1ff;
            color: #0d6efd;
            font-weight: 600;
        }

        .sidebar .nav-link i {
            font-size: 1.1rem;
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        /* Badge in Sidebar */
        .sidebar .nav-link .badge {
            font-size: 0.7rem;
            padding: 3px 7px;
            border-radius: 10px;
            margin-left: 5px;
        }

        .sidebar .nav-link .badge.bg-danger {
            animation: pulse 2s infinite;
        }

        .sidebar .nav-link .badge.bg-warning {
            animation: pulse-warning 2s infinite;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.7);
            }
            70% {
                box-shadow: 0 0 0 10px rgba(220, 53, 69, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(220, 53, 69, 0);
            }
        }

        @keyframes pulse-warning {
            0% {
                box-shadow: 0 0 0 0 rgba(255, 193, 7, 0.7);
            }
            70% {
                box-shadow: 0 0 0 10px rgba(255, 193, 7, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(255, 193, 7, 0);
            }
        }

        /* Main Content */
        .main-content {
            padding: 20px;
            background-color: #f8f9fa;
            min-height: 100vh;
        }

        /* Card Styles */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            margin-bottom: 20px;
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            transition: all 0.3s;
        }

        /* Navbar Custom */
        .navbar-custom {
            background-color: #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            padding: 12px 20px;
        }

        /* Divider */
        .sidebar hr {
            border-top: 1px solid #dee2e6;
            margin: 10px 15px;
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <!-- Navbar -->
    @include('components.navbar')
    
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 col-lg-2 p-0 sidebar">
                <div class="sidebar-header">
                    <h5>
                        <i class="bi bi-building"></i>
                        SIMPRO Mobile
                    </h5>
                    <small>Admin Panel</small>
                </div>

                <nav class="nav flex-column mt-3">
                    <!-- Dashboard -->
                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" 
                       href="{{ route('admin.dashboard') }}">
                        <span>
                            <i class="bi bi-speedometer2"></i>
                            Dashboard
                        </span>
                    </a>

                    <!-- User Management -->
                    <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" 
                       href="{{ route('admin.users.index') }}">
                        <span>
                            <i class="bi bi-people"></i>
                            User Management
                        </span>
                        @php
                            $pendingUserCount = \App\Models\User::where('approval_status', 'pending')->count();
                        @endphp
                        @if($pendingUserCount > 0)
                        <span class="badge bg-warning">{{ $pendingUserCount }}</span>
                        @endif
                    </a>

                    <!-- Projects -->
                    <a class="nav-link {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}" 
                       href="{{ route('admin.projects.index') }}">
                        <span>
                            <i class="bi bi-folder"></i>
                            Proyek
                        </span>
                    </a>

                    <!-- Field Reports -->
                    <a class="nav-link {{ request()->routeIs('admin.field-reports.*') ? 'active' : '' }}" 
                       href="{{ route('admin.field-reports.index') }}">
                        <span>
                            <i class="bi bi-file-text"></i>
                            Laporan Lapangan
                        </span>
                        @php
                            $pendingReportCount = \App\Models\FieldReport::whereNull('verified_by')->count();
                        @endphp
                        @if($pendingReportCount > 0)
                        <span class="badge bg-info">{{ $pendingReportCount }}</span>
                        @endif
                    </a>

                    <!-- Expenses -->
                    <a class="nav-link {{ request()->routeIs('admin.expenses.*') ? 'active' : '' }}" 
                       href="{{ route('admin.expenses.index') }}">
                        <span>
                            <i class="bi bi-credit-card"></i>
                            Pengeluaran
                        </span>
                        @php
                            $pendingExpenseCount = \App\Models\Expense::where('approval_status', 'pending')->count();
                        @endphp
                        @if($pendingExpenseCount > 0)
                        <span class="badge bg-warning">{{ $pendingExpenseCount }}</span>
                        @endif
                    </a>

                    <!-- Fund Requests -->
                    <a class="nav-link {{ request()->routeIs('admin.fund-requests.*') ? 'active' : '' }}" 
                       href="{{ route('admin.fund-requests.index') }}">
                        <span>
                            <i class="bi bi-wallet2"></i>
                            Pengajuan Dana
                        </span>
                        @php
                            $pendingFundRequestCount = \App\Models\FundRequest::where('status', 'pending')->count();
                        @endphp
                        @if($pendingFundRequestCount > 0)
                        <span class="badge bg-danger">{{ $pendingFundRequestCount }}</span>
                        @endif
                    </a>

                    <!-- Cash -->
                    <a class="nav-link {{ request()->routeIs('admin.cash.*') ? 'active' : '' }}" 
                       href="{{ route('admin.cash.index') }}">
                        <span>
                            <i class="bi bi-cash-stack"></i>
                            Kas Kantor
                        </span>
                    </a>

                    <!-- Documents -->
<a class="nav-link {{ request()->routeIs('admin.documents.*') ? 'active' : '' }}" 
   href="{{ route('admin.documents.index') }}">
    <span>
        <i class="bi bi-file-earmark"></i>
        Dokumen
    </span>
    @php
    use Carbon\Carbon;
    $expiringDocsCount = \App\Models\Document::whereNotNull('expiry_date')
        ->whereDate('expiry_date', '>=', Carbon::today())
        ->whereDate('expiry_date', '<=', Carbon::today()->addDays(90))  
        ->count();
    
    $expiredDocsCount = \App\Models\Document::whereNotNull('expiry_date')
        ->whereDate('expiry_date', '<', Carbon::today())
        ->count();
    
    $totalDocAlerts = $expiringDocsCount + $expiredDocsCount;
    @endphp
    @if($expiredDocsCount > 0)
    <span class="badge bg-danger">{{ $expiredDocsCount }}</span>
    @elseif($expiringDocsCount > 0)
    <span class="badge bg-warning text-dark">{{ $expiringDocsCount }}</span>
    @endif
</a>

                    <!-- Completed Docs -->
                    <a class="nav-link {{ request()->routeIs('admin.completed-docs.*') ? 'active' : '' }}" 
                       href="{{ route('admin.completed-docs.index') }}">
                        <span>
                            <i class="bi bi-archive"></i>
                            Dokumen Selesai
                        </span>
                    </a>

                    <!-- Accounting -->
                    <a class="nav-link {{ request()->routeIs('admin.accounting.*') ? 'active' : '' }}" 
                       href="{{ route('admin.accounting.index') }}">
                        <span>
                            <i class="bi bi-calculator"></i>
                            Accounting
                        </span>
                    </a>

                    <!-- Performance -->
                    <a class="nav-link {{ request()->routeIs('admin.performance.*') ? 'active' : '' }}" 
                       href="{{ route('admin.performance.index') }}">
                        <span>
                            <i class="bi bi-graph-up"></i>
                            Kinerja
                        </span>
                    </a>

                    <hr>

                    <!-- Logout -->
                    <form method="POST" action="{{ route('logout') }}" class="px-3">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger w-100">
                            <i class="bi bi-box-arrow-right"></i>
                            Logout
                        </button>
                    </form>
                </nav>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-10 col-lg-10 main-content">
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
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    @stack('scripts')
</body>
</html>