<?php

namespace App\Http\Controllers\Direktur;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\FieldReport;
use App\Models\Expense;
use App\Models\Cash;
use App\Models\User;
use App\Models\Document;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProjects     = Project::count();
        $ongoingProjects   = Project::whereIn('status', ['ongoing', 'planning'])->count();
        $completedProjects = Project::where('status', 'completed')->count();
        $totalFieldReports = FieldReport::count();

        $totalRevenue    = Project::sum('contract_value');
        $totalExpenses   = Expense::where('approval_status', 'approved')->sum('amount');
        $pendingExpenses = Expense::where('approval_status', 'pending')->sum('amount');

        // ⭐ Saldo kas BULAN BERJALAN saja
        $currentMonth     = Carbon::now()->month;
        $currentYear      = Carbon::now()->year;
        $currentMonthName = Carbon::now()->locale('id')->isoFormat('MMMM YYYY');

        $cashIncome  = Cash::where('transaction_type', 'income')
            ->whereMonth('transaction_date', $currentMonth)
            ->whereYear('transaction_date', $currentYear)
            ->sum('amount');

        $cashExpense = Cash::where('transaction_type', 'expense')
            ->whereMonth('transaction_date', $currentMonth)
            ->whereYear('transaction_date', $currentYear)
            ->sum('amount');

        $cashBalance = $cashIncome - $cashExpense;

        // ⭐ Notif dokumen expired & expiring
        $expiringDocuments = Document::with('category')
            ->whereNotNull('expiry_date')
            ->whereDate('expiry_date', '>=', Carbon::today())
            ->whereDate('expiry_date', '<=', Carbon::today()->addDays(90))
            ->orderBy('expiry_date', 'asc')
            ->get();

        $expiredDocuments = Document::with('category')
            ->whereNotNull('expiry_date')
            ->whereDate('expiry_date', '<', Carbon::today())
            ->orderBy('expiry_date', 'desc')
            ->get();

        $recentReports = FieldReport::with(['project', 'reporter'])
            ->orderBy('report_date', 'desc')
            ->take(10)
            ->get();

        $monthlyRevenue = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $monthlyRevenue[] = [
                'month'   => $month->format('M Y'),
                'revenue' => Project::whereYear('start_date', $month->year)
                    ->whereMonth('start_date', $month->month)
                    ->sum('contract_value'),
            ];
        }

        $monthlyExpenses = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $monthlyExpenses[] = [
                'month'   => $month->format('M Y'),
                'expense' => Expense::where('approval_status', 'approved')
                    ->whereYear('expense_date', $month->year)
                    ->whereMonth('expense_date', $month->month)
                    ->sum('amount'),
            ];
        }

        $projectProgress = Project::whereIn('status', ['ongoing', 'planning'])
            ->select('id', 'project_name', 'physical_progress', 'start_date', 'end_date')
            ->orderBy('physical_progress', 'desc')
            ->take(10)
            ->get();

        $teamPerformance = User::whereIn('role', ['supervisor', 'mandor'])
            ->withCount('fieldReports')
            ->orderBy('field_reports_count', 'desc')
            ->take(10)
            ->get();

        return view('direktur.dashboard', compact(
            'totalProjects', 'ongoingProjects', 'completedProjects', 'totalFieldReports',
            'totalRevenue', 'totalExpenses', 'pendingExpenses',
            'cashIncome', 'cashExpense', 'cashBalance', 'currentMonthName',
            'expiringDocuments', 'expiredDocuments',
            'recentReports', 'monthlyRevenue', 'monthlyExpenses',
            'projectProgress', 'teamPerformance'
        ));
    }
}