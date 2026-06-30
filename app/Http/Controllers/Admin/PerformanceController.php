<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FieldReport;
use App\Models\Project;
use App\Models\User;
use App\Models\Expense;
use App\Models\FundRequest;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PerformanceController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->input('period', 'this_month');
        $year   = $request->input('year', date('Y'));
        $range  = $this->getDateRange($period, $year);

        // === KPI CARDS ===
        $totalReports = FieldReport::whereBetween('created_at', [$range['start'], $range['end']])->count();

        $verifiedReports = FieldReport::whereBetween('created_at', [$range['start'], $range['end']])
            ->whereNotNull('verified_by')
            ->whereNotNull('verified_at')
            ->count();

        $verifiedPercentage = $totalReports > 0
            ? round(($verifiedReports / $totalReports) * 100, 1)
            : 0;

        $avgResponseTime = FieldReport::whereBetween('created_at', [$range['start'], $range['end']])
            ->whereNotNull('verified_at')
            ->selectRaw('AVG(TIMESTAMPDIFF(HOUR, created_at, verified_at)) as avg_hours')
            ->value('avg_hours');
        $avgResponseTime = $avgResponseTime ? round($avgResponseTime, 1) : 0;

        $activeUsers = FieldReport::whereBetween('created_at', [$range['start'], $range['end']])
            ->distinct('reported_by')
            ->count('reported_by');

        // Total pengeluaran periode
        $totalExpensePeriod = Expense::where('approval_status', 'approved')
            ->whereBetween('expense_date', [$range['start'], $range['end']])
            ->sum('amount');

        // Total fund request periode
        $totalFundRequest = FundRequest::whereBetween('request_date', [$range['start'], $range['end']])
            ->count();
        $totalFundApproved = FundRequest::where('status', 'approved')
            ->whereBetween('request_date', [$range['start'], $range['end']])
            ->sum('amount');

        // === CHART 1: Produktivitas per User (Top 10) ===
        $userProductivity = FieldReport::whereBetween('created_at', [$range['start'], $range['end']])
            ->select('reported_by', DB::raw('COUNT(*) as total'))
            ->with('reporter:id,name,role')
            ->groupBy('reported_by')
            ->orderByDesc('total')
            ->limit(10)
            ->get()
            ->filter(fn($r) => $r->reporter !== null); // filter user terhapus

        $userNames          = $userProductivity->map(fn($r) => $r->reporter->name)->values()->toArray();
        $userReportCounts   = $userProductivity->pluck('total')->values()->toArray();

        // === CHART 2: Trend Laporan + Verifikasi 6 Bulan ===
        $trendReports = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $total = FieldReport::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->count();
            $verified = FieldReport::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->whereNotNull('verified_at')
                ->count();
            $trendReports[] = [
                'month'    => $month->format('M Y'),
                'count'    => $total,
                'verified' => $verified,
            ];
        }

        // === CHART 3: Proyek by Status ===
        $projectsByStatus = Project::select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->get();

        // === CHART 4: Progress Distribution ===
        $progressDistribution = [
            '0-25%'   => Project::whereBetween('physical_progress', [0, 25])->count(),
            '26-50%'  => Project::whereBetween('physical_progress', [26, 50])->count(),
            '51-75%'  => Project::whereBetween('physical_progress', [51, 75])->count(),
            '76-100%' => Project::whereBetween('physical_progress', [76, 100])->count(),
        ];

        // === CHART 5: Pengeluaran per Proyek (Top 5) ===
        $expensePerProject = Expense::select('project_id', DB::raw('SUM(amount) as total'))
            ->where('approval_status', 'approved')
            ->whereBetween('expense_date', [$range['start'], $range['end']])
            ->with('project:id,project_name')
            ->groupBy('project_id')
            ->orderByDesc('total')
            ->limit(5)
            ->get()
            ->filter(fn($e) => $e->project !== null);

        $expenseProjectNames  = $expensePerProject->map(fn($e) => $e->project->project_name)->values()->toArray();
        $expenseProjectTotals = $expensePerProject->pluck('total')->values()->toArray();

        // === CHART 6: Fund Request Status ===
        $fundRequestByStatus = FundRequest::select('status', DB::raw('COUNT(*) as total'))
            ->whereBetween('request_date', [$range['start'], $range['end']])
            ->groupBy('status')
            ->get();

        $fundStatusLabels = $fundRequestByStatus->pluck('status')->map(fn($s) => ucfirst($s))->toArray();
        $fundStatusTotals = $fundRequestByStatus->pluck('total')->toArray();

        // === TABLE 1: Top 5 Performers ===
        $topPerformers = FieldReport::whereBetween('created_at', [$range['start'], $range['end']])
            ->select('reported_by', DB::raw('COUNT(*) as total_reports'))
            ->with('reporter:id,name,role')
            ->groupBy('reported_by')
            ->orderByDesc('total_reports')
            ->limit(5)
            ->get()
            ->filter(fn($r) => $r->reporter !== null);

        // === TABLE 2: Proyek Alert ===
        $projectAlerts = Project::where(function($q) {
                $q->whereDate('end_date', '<=', Carbon::now()->addDays(7))
                  ->whereDate('end_date', '>=', Carbon::now());
            })
            ->orWhere(function($q) {
                $q->where('physical_progress', '<', 50)
                  ->whereDate('start_date', '<=', Carbon::now()->subDays(30));
            })
            ->where('status', 'ongoing')
            ->orderBy('end_date', 'asc')
            ->limit(10)
            ->get();

        return view('admin.performance.index', compact(
            'totalReports', 'verifiedPercentage', 'avgResponseTime', 'activeUsers',
            'totalExpensePeriod', 'totalFundRequest', 'totalFundApproved',
            'userNames', 'userReportCounts',
            'trendReports',
            'projectsByStatus',
            'progressDistribution',
            'expenseProjectNames', 'expenseProjectTotals',
            'fundStatusLabels', 'fundStatusTotals',
            'topPerformers', 'projectAlerts',
            'period', 'year'
        ));
    }

    private function getDateRange($period, $year)
    {
        $now = Carbon::now();
        return match($period) {
            'this_month' => ['start' => $now->copy()->startOfMonth(),       'end' => $now->copy()->endOfMonth()],
            '3_months'   => ['start' => $now->copy()->subMonths(3)->startOfMonth(), 'end' => $now->copy()->endOfMonth()],
            '6_months'   => ['start' => $now->copy()->subMonths(6)->startOfMonth(), 'end' => $now->copy()->endOfMonth()],
            'this_year'  => ['start' => Carbon::createFromDate($year, 1, 1)->startOfYear(), 'end' => Carbon::createFromDate($year, 12, 31)->endOfYear()],
            default      => ['start' => $now->copy()->startOfMonth(), 'end' => $now->copy()->endOfMonth()],
        };
    }
}