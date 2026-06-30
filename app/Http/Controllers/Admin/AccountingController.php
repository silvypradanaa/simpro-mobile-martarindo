<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Expense;
use App\Models\Cash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class AccountingController extends Controller
{
    public function index(Request $request)
    {
        $year  = $request->input('year', date('Y'));
        $month = $request->input('month', null);

        // Summary Cards
        $totalIncome = Project::where(function($q) use ($year) {
                $q->whereYear('start_date', $year)
                  ->orWhereYear('end_date', $year)
                  ->orWhere(function($q2) use ($year) {
                      $q2->whereYear('start_date', '<=', $year)
                         ->whereYear('end_date', '>=', $year);
                  });
            })
            ->when($month, fn($q) => $q->where(function($q2) use ($month) {
                $q2->whereMonth('start_date', $month)
                   ->orWhereMonth('end_date', $month);
            }))
            ->sum('contract_value');

        $totalExpense = Expense::where('approval_status', 'approved')
            ->whereYear('expense_date', $year)
            ->when($month, fn($q) => $q->whereMonth('expense_date', $month))
            ->sum('amount');

        $profit = $totalIncome - $totalExpense;

        $cashIncome  = Cash::where('transaction_type', 'income')
            ->whereYear('transaction_date', $year)
            ->when($month, fn($q) => $q->whereMonth('transaction_date', $month))
            ->sum('amount');

        $cashExpense = Cash::where('transaction_type', 'expense')
            ->whereYear('transaction_date', $year)
            ->when($month, fn($q) => $q->whereMonth('transaction_date', $month))
            ->sum('amount');

        $cashBalance = $cashIncome - $cashExpense;

        // Chart 1: Trend Bulanan (Pendapatan Kas + Pengeluaran Proyek)
        $monthlyTrend = [];
        for ($m = 1; $m <= 12; $m++) {
            $monthName    = date('M', mktime(0, 0, 0, $m, 1));
            $expenseVal   = Expense::where('approval_status', 'approved')
                ->whereYear('expense_date', $year)
                ->whereMonth('expense_date', $m)
                ->sum('amount');
            $cashIncomeVal = Cash::where('transaction_type', 'income')
                ->whereYear('transaction_date', $year)
                ->whereMonth('transaction_date', $m)
                ->sum('amount');

            $monthlyTrend[] = [
                'month'      => $monthName,
                'expense'    => $expenseVal,
                'cash_income'=> $cashIncomeVal,
            ];
        }

        $trendMonths     = array_column($monthlyTrend, 'month');
        $trendExpense    = array_column($monthlyTrend, 'expense');
        $trendCashIncome = array_column($monthlyTrend, 'cash_income');

        // Chart 2: Nilai Kontrak vs Pengeluaran (Top 5)
        $projectAnalysis  = Project::withSum([
                'expenses' => fn($q) => $q->where('approval_status', 'approved')
            ], 'amount')
            ->where('contract_value', '>', 0)
            ->orderBy('contract_value', 'desc')
            ->take(5)
            ->get();

        $projectNames     = $projectAnalysis->pluck('project_name')->toArray();
        $projectContracts = $projectAnalysis->pluck('contract_value')->toArray();
        $projectExpenses  = $projectAnalysis->pluck('expenses_sum_amount')
            ->map(fn($v) => $v ?? 0)->toArray();

        // Chart 3: Komposisi Pengeluaran (filter by year/month)
        $expenseComposition = Expense::select('expense_category_id', DB::raw('SUM(amount) as total'))
            ->where('approval_status', 'approved')
            ->whereYear('expense_date', $year)
            ->when($month, fn($q) => $q->whereMonth('expense_date', $month))
            ->with('category')
            ->groupBy('expense_category_id')
            ->get();

        $expenseCategories = $expenseComposition->map(fn($e) => $e->category->category_name ?? 'Lainnya')->toArray();
        $expenseAmounts    = $expenseComposition->pluck('total')->toArray();

        // Chart 4: Kas Masuk vs Kas Keluar per bulan
        $cashTrend = [];
        for ($m = 1; $m <= 12; $m++) {
            $cashTrend[] = [
                'month'   => date('M', mktime(0, 0, 0, $m, 1)),
                'income'  => Cash::where('transaction_type', 'income')
                    ->whereYear('transaction_date', $year)
                    ->whereMonth('transaction_date', $m)
                    ->sum('amount'),
                'expense' => Cash::where('transaction_type', 'expense')
                    ->whereYear('transaction_date', $year)
                    ->whereMonth('transaction_date', $m)
                    ->sum('amount'),
            ];
        }
        $cashTrendMonths   = array_column($cashTrend, 'month');
        $cashTrendIncome   = array_column($cashTrend, 'income');
        $cashTrendExpense  = array_column($cashTrend, 'expense');

        // Table: Top 5 Proyek by Profit
        $topProjects = Project::withSum([
                'expenses' => fn($q) => $q->where('approval_status', 'approved')
            ], 'amount')
            ->where('contract_value', '>', 0)
            ->get()
            ->map(function($project) {
                $expense           = $project->expenses_sum_amount ?? 0;
                $project->profit   = $project->contract_value - $expense;
                $project->margin   = $project->contract_value > 0
                    ? ($project->profit / $project->contract_value) * 100
                    : 0;
                return $project;
            })
            ->sortByDesc('profit')
            ->take(5);

        $availableYears = range(date('Y'), date('Y') - 5);

        return view('admin.accounting.index', compact(
            'totalIncome', 'totalExpense', 'profit', 'cashBalance',
            'trendMonths', 'trendExpense', 'trendCashIncome',
            'projectNames', 'projectContracts', 'projectExpenses',
            'expenseCategories', 'expenseAmounts',
            'cashTrendMonths', 'cashTrendIncome', 'cashTrendExpense',
            'topProjects', 'year', 'month', 'availableYears'
        ));
    }

    public function generateProfitLossReport(Request $request)
    {
        $request->validate([
            'year'  => 'required|integer|min:2020',
            'month' => 'nullable|integer|min:1|max:12',
        ]);

        $year  = $request->year;
        $month = $request->month;

        if ($month) {
            $startDate  = \Carbon\Carbon::createFromDate($year, $month, 1)->startOfMonth();
            $endDate    = \Carbon\Carbon::createFromDate($year, $month, 1)->endOfMonth();
            $periodText = $startDate->locale('id')->isoFormat('MMMM YYYY');
        } else {
            $startDate  = \Carbon\Carbon::createFromDate($year, 1, 1)->startOfYear();
            $endDate    = \Carbon\Carbon::createFromDate($year, 12, 31)->endOfYear();
            $periodText = 'Tahun ' . $year;
        }

        $projects     = Project::whereBetween('start_date', [$startDate, $endDate])
            ->orWhereBetween('end_date', [$startDate, $endDate])
            ->orWhere(fn($q) => $q->where('start_date', '<=', $startDate)->where('end_date', '>=', $endDate))
            ->get();

        $totalRevenue    = $projects->sum('contract_value');
        $projectDetails  = [];

        foreach ($projects as $project) {
            $projectExpense    = Expense::where('project_id', $project->id)
                ->where('approval_status', 'approved')
                ->whereBetween('expense_date', [$startDate, $endDate])
                ->sum('amount');
            $projectDetails[]  = [
                'project' => $project,
                'revenue' => $project->contract_value,
                'expense' => $projectExpense,
                'profit'  => $project->contract_value - $projectExpense,
                'margin'  => $project->contract_value > 0
                    ? (($project->contract_value - $projectExpense) / $project->contract_value) * 100
                    : 0,
            ];
        }

        $totalExpense       = Expense::where('approval_status', 'approved')
            ->whereBetween('expense_date', [$startDate, $endDate])->sum('amount');
        $expenseByCategory  = Expense::where('approval_status', 'approved')
            ->whereBetween('expense_date', [$startDate, $endDate])
            ->join('expense_categories', 'expenses.expense_category_id', '=', 'expense_categories.id')
            ->select('expense_categories.category_name', DB::raw('SUM(expenses.amount) as total'))
            ->groupBy('expense_categories.category_name')
            ->get();

        $profitLoss    = $totalRevenue - $totalExpense;
        $profitMargin  = $totalRevenue > 0 ? ($profitLoss / $totalRevenue) * 100 : 0;

        $cashIncomeVal  = Cash::where('transaction_type', 'income')
            ->whereBetween('transaction_date', [$startDate, $endDate])->sum('amount');
        $cashExpenseVal = Cash::where('transaction_type', 'expense')
            ->whereBetween('transaction_date', [$startDate, $endDate])->sum('amount');
        $cashBalance    = $cashIncomeVal - $cashExpenseVal;

        $direktur = \App\Models\User::where('role', 'direktur')->first();

        $data = [
            'title'              => 'Laporan Laba/Rugi',
            'period'             => $periodText,
            'year'               => $year,
            'month'              => $month,
            'totalRevenue'       => $totalRevenue,
            'totalExpense'       => $totalExpense,
            'profitLoss'         => $profitLoss,
            'profitMargin'       => $profitMargin,
            'projectDetails'     => $projectDetails,
            'expenseByCategory'  => $expenseByCategory,
            'cashIncome'         => $cashIncomeVal,
            'cashExpense'        => $cashExpenseVal,
            'cashBalance'        => $cashBalance,
            'direktur'           => $direktur ? $direktur->name : null,
            'admin'              => auth()->user()->name,
            'adminRole'          => 'Admin',
        ];

        $pdf      = Pdf::loadView('pdf.profit-loss-report', $data);
        $pdf->setPaper('a4', 'portrait');
        $filename = 'Laporan_Laba_Rugi_' . ($month
            ? $year . '_' . str_pad($month, 2, '0', STR_PAD_LEFT)
            : $year) . '.pdf';

        return $pdf->download($filename);
    }
}