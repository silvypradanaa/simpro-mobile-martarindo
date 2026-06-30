<?php

namespace App\Http\Controllers\Direktur;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\User;
use App\Models\Expense;
use App\Models\FieldReport;
use App\Models\FundRequest;
use App\Models\Document;
use App\Models\Cash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class ExecutiveSummaryController extends Controller
{
    public function download(Request $request)
    {
        $today      = Carbon::today();
        $startMonth = Carbon::now()->startOfMonth();
        $endMonth   = Carbon::now()->endOfMonth();
        $monthName  = Carbon::now()->locale('id')->isoFormat('MMMM YYYY');

        // ==========================================
        // HALAMAN 1 — SNAPSHOT PERUSAHAAN
        // ==========================================
        $snapshot = [
            'total_projects'     => Project::count(),
            'ongoing'            => Project::where('status', 'ongoing')->count(),
            'planning'           => Project::where('status', 'planning')->count(),
            'completed'          => Project::where('status', 'completed')->count(),
            'total_sdm'          => User::whereIn('role', ['supervisor', 'mandor'])->where('is_active', true)->count(),
        ];

        $kasMasukBulan  = Cash::where('transaction_type', 'income')
            ->whereBetween('transaction_date', [$startMonth, $endMonth])->sum('amount');
        $kasKeluarBulan = Cash::where('transaction_type', 'expense')
            ->whereBetween('transaction_date', [$startMonth, $endMonth])->sum('amount');

        $financial = [
            'total_contract'   => Project::sum('contract_value'),
            'total_expense'    => Expense::where('approval_status', 'approved')->sum('amount'),
            'kas_masuk_bulan'  => $kasMasukBulan,
            'kas_keluar_bulan' => $kasKeluarBulan,
            'saldo_kas_bulan'  => $kasMasukBulan - $kasKeluarBulan,
            'saldo_kas_total'  => Cash::where('transaction_type', 'income')->sum('amount')
                                - Cash::where('transaction_type', 'expense')->sum('amount'),
        ];
        $financial['estimasi_laba'] = $financial['total_contract'] - $financial['total_expense'];

        // ==========================================
        // HALAMAN 2 — STATUS PROYEK AKTIF
        // ==========================================
        $activeProjects = Project::whereIn('status', ['ongoing', 'planning'])
            ->orderBy('end_date', 'asc')
            ->get()
            ->map(function ($p) use ($today) {
                $totalExpense = $p->expenses()->where('approval_status', 'approved')->sum('amount');
                $totalDays    = $p->start_date->diffInDays($p->end_date);
                $elapsed      = $p->start_date->diffInDays($today);
                $timeProgress = $totalDays > 0 ? min(round(($elapsed / $totalDays) * 100, 1), 100) : 0;

                if ($p->physical_progress >= $timeProgress) {
                    $analysis = 'On Track';
                } elseif ($p->physical_progress < $timeProgress - 10) {
                    $analysis = 'Delay';
                } else {
                    $analysis = 'Perlu Perhatian';
                }

                $p->info_sisa_hari     = $today->diffInDays($p->end_date, false);
                $p->info_total_expense = $totalExpense;
                $p->info_sisa_anggaran = $p->contract_value - $totalExpense;
                $p->info_time_progress = $timeProgress;
                $p->info_analysis      = $analysis;
                return $p;
            });

        // ==========================================
        // HALAMAN 3 — PENGELUARAN PER KATEGORI & ARUS KAS
        // ==========================================
        $expenseByCategory = Expense::where('approval_status', 'approved')
            ->join('expense_categories', 'expenses.expense_category_id', '=', 'expense_categories.id')
            ->select('expense_categories.category_name', DB::raw('SUM(expenses.amount) as total'))
            ->groupBy('expense_categories.category_name')
            ->orderByDesc('total')
            ->get();

        $cashFlow = [];
        for ($i = 5; $i >= 0; $i--) {
            $m = Carbon::now()->subMonths($i);
            $masuk  = Cash::where('transaction_type', 'income')
                ->whereYear('transaction_date', $m->year)
                ->whereMonth('transaction_date', $m->month)->sum('amount');
            $keluar = Cash::where('transaction_type', 'expense')
                ->whereYear('transaction_date', $m->year)
                ->whereMonth('transaction_date', $m->month)->sum('amount');
            $cashFlow[] = [
                'bulan'  => $m->locale('id')->isoFormat('MMM YYYY'),
                'masuk'  => $masuk,
                'keluar' => $keluar,
                'saldo'  => $masuk - $keluar,
            ];
        }

        // ==========================================
        // HALAMAN 4 — SDM & LAPANGAN (BULAN INI)
        // ==========================================
        $teamPerformance = FieldReport::whereBetween('report_date', [$startMonth, $endMonth])
            ->select('reported_by',
                DB::raw('COUNT(*) as total_reports'),
                DB::raw('SUM(CASE WHEN verified_at IS NOT NULL THEN 1 ELSE 0 END) as verified_reports'),
                DB::raw('COUNT(DISTINCT project_id) as total_projects'))
            ->with('reporter:id,name,role')
            ->groupBy('reported_by')
            ->orderByDesc('total_reports')
            ->get()
            ->filter(fn($r) => $r->reporter !== null);

        $reportRecap = [
            'total'      => FieldReport::whereBetween('report_date', [$startMonth, $endMonth])->count(),
            'verified'   => FieldReport::whereBetween('report_date', [$startMonth, $endMonth])->whereNotNull('verified_at')->count(),
            'avg_worker' => round(FieldReport::whereBetween('report_date', [$startMonth, $endMonth])->avg('worker_count') ?? 0, 1),
        ];
        $reportRecap['pending'] = $reportRecap['total'] - $reportRecap['verified'];
        $reportRecap['verified_rate'] = $reportRecap['total'] > 0
            ? round(($reportRecap['verified'] / $reportRecap['total']) * 100, 1) : 0;

        $weatherRecap = FieldReport::whereBetween('report_date', [$startMonth, $endMonth])
            ->select('weather', DB::raw('COUNT(*) as total'))
            ->groupBy('weather')
            ->pluck('total', 'weather');

        // ==========================================
        // HALAMAN 5 — PENGAJUAN DANA & DOKUMEN
        // ==========================================
        $fundRecap = [
            'total'           => FundRequest::whereBetween('request_date', [$startMonth, $endMonth])->count(),
            'approved_count'  => FundRequest::whereIn('status', ['approved', 'waiting_proof', 'completed'])
                                    ->whereBetween('request_date', [$startMonth, $endMonth])->count(),
            'approved_amount' => FundRequest::whereIn('status', ['approved', 'waiting_proof', 'completed'])
                                    ->whereBetween('request_date', [$startMonth, $endMonth])->sum('amount'),
            'pending_count'   => FundRequest::whereIn('status', ['pending', 'waiting_director', 'director_approved'])
                                    ->whereBetween('request_date', [$startMonth, $endMonth])->count(),
            'pending_amount'  => FundRequest::whereIn('status', ['pending', 'waiting_director', 'director_approved'])
                                    ->whereBetween('request_date', [$startMonth, $endMonth])->sum('amount'),
            'rejected_count'  => FundRequest::where('status', 'rejected')
                                    ->whereBetween('request_date', [$startMonth, $endMonth])->count(),
            'rejected_amount' => FundRequest::where('status', 'rejected')
                                    ->whereBetween('request_date', [$startMonth, $endMonth])->sum('amount'),
        ];

        $docRecap = [
            'total'    => Document::count(),
            'expired'  => Document::whereNotNull('expiry_date')->whereDate('expiry_date', '<', $today)->count(),
            'expiring' => Document::whereNotNull('expiry_date')
                            ->whereDate('expiry_date', '>=', $today)
                            ->whereDate('expiry_date', '<=', $today->copy()->addDays(90))->count(),
        ];
        $docRecap['active'] = $docRecap['total'] - $docRecap['expired'];

        $docAttention = Document::whereNotNull('expiry_date')
            ->whereDate('expiry_date', '<=', $today->copy()->addDays(90))
            ->orderBy('expiry_date', 'asc')
            ->get();

        // ==========================================
        // GENERATE PDF
        // ==========================================
        $data = compact(
            'monthName', 'snapshot', 'financial',
            'activeProjects', 'expenseByCategory', 'cashFlow',
            'teamPerformance', 'reportRecap', 'weatherRecap',
            'fundRecap', 'docRecap', 'docAttention'
        );
        $data['generated_by'] = auth()->user()->name;
        $data['generated_at'] = Carbon::now();

        $pdf = Pdf::loadView('pdf.executive-summary', $data);
        $pdf->setPaper('A4', 'portrait');

        return $pdf->download('Executive_Summary_' . date('Y_m') . '.pdf');
    }
}