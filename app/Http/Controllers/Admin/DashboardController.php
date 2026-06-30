<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\User;
use App\Models\FieldReport;
use App\Models\Expense;
use App\Models\Cash;
use App\Models\Document;
use App\Models\FundRequest;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Basic Stats
        $totalProjects = Project::count();
        $activeProjects = Project::where('status', 'ongoing')->count();
        $totalUsers = User::count();
        $totalReports = FieldReport::count();
        
        // 👇 TAMBAHAN BARU - Fund Requests Statistics
        $fundRequestStats = [
            'total' => FundRequest::count(),
            'pending' => FundRequest::where('status', 'pending')->count(),
            'approved' => FundRequest::where('status', 'approved')->count(),
            'rejected' => FundRequest::where('status', 'rejected')->count(),
            'total_pending_amount' => FundRequest::where('status', 'pending')->sum('amount'),
            'total_approved_amount' => FundRequest::where('status', 'approved')->sum('amount'),
        ];$fundRequestStats = [
    'total'   => FundRequest::count(),
    'pending' => FundRequest::where('status', 'pending')->count(),
    'waiting_director' => FundRequest::where('status', 'waiting_director')->count(),
    'director_approved' => FundRequest::where('status', 'director_approved')->count(),

    // ⭐ approved = semua yang sudah disetujui (approved + waiting_proof + completed)
    'approved' => FundRequest::whereIn('status', ['approved', 'waiting_proof', 'completed'])->count(),
    'waiting_proof' => FundRequest::where('status', 'waiting_proof')->count(),
    'completed' => FundRequest::where('status', 'completed')->count(),
    'rejected' => FundRequest::where('status', 'rejected')->count(),

    'total_pending_amount'  => FundRequest::where('status', 'pending')->sum('amount'),
    'total_approved_amount' => FundRequest::whereIn('status', ['approved', 'waiting_proof', 'completed'])->sum('amount'),
];
        
        // Chart Data: Laporan per Proyek (Bar Chart)
        $reportsPerProject = Project::withCount('fieldReports')
            ->orderBy('field_reports_count', 'desc')
            ->take(5)
            ->get();
        
        $projectNames = $reportsPerProject->pluck('project_name')->toArray();
        $reportCounts = $reportsPerProject->pluck('field_reports_count')->toArray();
        
        // Chart Data: Status Laporan (Pie Chart)
        $verifiedReports = FieldReport::whereNotNull('verified_at')->count();
        $pendingReports = FieldReport::whereNull('verified_at')->count();
        
        // Chart Data: Pengeluaran per Kategori (Doughnut Chart)
        $expensesByCategory = Expense::select('expense_category_id', DB::raw('SUM(amount) as total'))
            ->where('approval_status', 'approved')
            ->with('category')
            ->groupBy('expense_category_id')
            ->get();
        
        $expenseCategories = $expensesByCategory->pluck('category.name')->toArray();
        $expenseAmounts = $expensesByCategory->pluck('total')->toArray();
        
        // Chart Data: Trend Kas (Line Chart) - Last 6 months
        $cashTrend = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $monthName = $month->format('M Y');
            
            $income = Cash::where('transaction_type', 'income')
                ->whereYear('transaction_date', $month->year)
                ->whereMonth('transaction_date', $month->month)
                ->sum('amount');
            
            $expense = Cash::where('transaction_type', 'expense')
                ->whereYear('transaction_date', $month->year)
                ->whereMonth('transaction_date', $month->month)
                ->sum('amount');
            
            $cashTrend[] = [
                'month' => $monthName,
                'income' => $income,
                'expense' => $expense,
            ];
        }
        
        $cashMonths = array_column($cashTrend, 'month');
        $cashIncome = array_column($cashTrend, 'income');
        $cashExpense = array_column($cashTrend, 'expense');
        
        // Chart Data: Progress Proyek (Line Chart)
        $projectProgress = Project::where('status', '!=', 'closed')
            ->orderBy('physical_progress', 'desc')
            ->take(5)
            ->get();
        
        $progressProjectNames = $projectProgress->pluck('project_name')->toArray();
        $progressValues = $projectProgress->pluck('physical_progress')->toArray();
        
        // 🔔 Dokumen Expiring (< 90 hari)
        $expiringDocuments = Document::with('category')
         ->whereNotNull('expiry_date')
        ->whereDate('expiry_date', '>=', Carbon::today())
        ->whereDate('expiry_date', '<=', Carbon::today()->addDays(90))
        ->orderBy('expiry_date', 'asc')
        ->get();
        
        // 🔔 Dokumen Expired
        $expiredDocuments = Document::with('category')
        ->whereNotNull('expiry_date')
        ->whereDate('expiry_date', '<', Carbon::today())
        ->orderBy('expiry_date', 'desc')
        ->get();
        
        // 👇 TAMBAHAN BARU - Recent Fund Requests (last 10)
        $recentFundRequests = FundRequest::with(['project', 'requester', 'category'])
            ->orderBy('request_date', 'desc')
            ->take(10)
            ->get();
        
        // 👇 TAMBAHAN BARU - Pending Approvals Summary
        $pendingApprovals = [
            'users' => User::where('approval_status', 'pending')->count(),
            'expenses' => Expense::where('approval_status', 'pending')->count(),
            'fund_requests' => FundRequest::where('status', 'pending')->count(),
            'field_reports' => FieldReport::whereNull('verified_by')->count(),
        ];

        return view('admin.dashboard', compact(
            'totalProjects',
            'activeProjects',
            'totalUsers',
            'totalReports',
            'projectNames',
            'reportCounts',
            'verifiedReports',
            'pendingReports',
            'expenseCategories',
            'expenseAmounts',
            'cashMonths',
            'cashIncome',
            'cashExpense',
            'progressProjectNames',
            'progressValues',
            'expiringDocuments',
            'expiredDocuments',
            'fundRequestStats',         // 👈 BARU
            'recentFundRequests',        // 👈 BARU
            'pendingApprovals'// 👈 BARU
        ));
    }
}