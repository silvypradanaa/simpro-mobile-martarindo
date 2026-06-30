<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ProjectController extends Controller
{
    // List semua proyek
    public function index()
    {
        $projects = Project::with('creator')->orderBy('created_at', 'desc')->get();
        // ⭐ Sinkronisasi progress dari laporan lapangan
    foreach ($projects as $project) {
        $totalProgress = $project->fieldReports()->sum('physical_progress_today');
        $syncedProgress = min($totalProgress, 100);
        if ($project->physical_progress != $syncedProgress) {
            $project->update(['physical_progress' => $syncedProgress]);
            $project->physical_progress = $syncedProgress;
        }
    }
        return view('admin.projects.index', compact('projects'));
    }

    

    // Form tambah proyek
    public function create()
    {
        $supervisors = User::whereIn('role', ['supervisor', 'mandor'])->where('is_active', true)->get();
        return view('admin.projects.create', compact('supervisors'));
    }

    // Simpan proyek baru
    public function store(Request $request)
    {
        $request->validate([
            'project_code' => 'required|string|max:50|unique:projects',
            'project_name' => 'required|string|max:200',
            'client_agency' => 'required|string|max:200',
            'year' => 'required|integer|min:2020|max:2100',
            'contract_value' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|in:planning,ongoing,completed,closed',
            'description' => 'nullable|string',
        ]);

        $project = Project::create([
            'project_code' => $request->project_code,
            'project_name' => $request->project_name,
            'client_agency' => $request->client_agency,
            'year' => $request->year,
            'contract_value' => $request->contract_value,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'status' => $request->status,
            'physical_progress' => 0,
            'description' => $request->description,
            'created_by' => auth()->id(),
        ]);

        // Assign supervisor/mandor ke proyek
        if ($request->has('supervisors')) {
            $syncData = [];
            foreach ($request->supervisors as $supervisorId) {
                $syncData[$supervisorId] = ['assigned_at' => now()];
            }
            $project->assignedUsers()->attach($syncData);
        }

        return redirect()->route('admin.projects.index')
                         ->with('success', 'Proyek berhasil ditambahkan!');
    }

   // Detail proyek
public function show(Project $project)
{
    $project->load('creator', 'assignedUsers', 'fieldReports.reporter', 'expenses.category');

    // ⭐ Kalkulasi tambahan
    $today          = \Carbon\Carbon::today();
    $sisaHari       = $today->diffInDays($project->end_date, false);
    $totalExpense   = $project->expenses->where('approval_status', 'approved')->sum('amount');
    $sisaAnggaran   = $project->contract_value - $totalExpense;

    // Progress waktu
    $totalDays      = $project->start_date->diffInDays($project->end_date);
    $elapsedDays    = $project->start_date->diffInDays($today);
    $timeProgress   = $totalDays > 0 ? min(round(($elapsedDays / $totalDays) * 100, 1), 100) : 0;

    // Expense per kategori
    $expenseByCategory = $project->expenses
        ->where('approval_status', 'approved')
        ->groupBy(fn($e) => $e->category->category_name ?? 'Lainnya')
        ->map(fn($items) => $items->sum('amount'));

    // Filter kategori dari request
    $filterCategory = request('category');
    $filteredExpenses = $filterCategory
        ? $project->expenses->filter(fn($e) => ($e->category->category_name ?? 'Lainnya') === $filterCategory)
        : $project->expenses;

    $filteredTotal = $filteredExpenses->where('approval_status', 'approved')->sum('amount');

    return view('admin.projects.show', compact(
        'project',
        'sisaHari',
        'totalExpense',
        'sisaAnggaran',
        'timeProgress',
        'expenseByCategory',
        'filterCategory',
        'filteredExpenses',
        'filteredTotal'
    ));
}
    // Form edit proyek
    public function edit(Project $project)
    {
        $supervisors = User::whereIn('role', ['supervisor', 'mandor'])->where('is_active', true)->get();
        $assignedSupervisors = $project->assignedUsers->pluck('id')->toArray();
        return view('admin.projects.edit', compact('project', 'supervisors', 'assignedSupervisors'));
    }

    // Update proyek
    public function update(Request $request, Project $project)
    {
        $request->validate([
            'project_code' => 'required|string|max:50|unique:projects,project_code,'.$project->id,
            'project_name' => 'required|string|max:200',
            'client_agency' => 'required|string|max:200',
            'year' => 'required|integer|min:2020|max:2100',
            'contract_value' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|in:planning,ongoing,completed,closed',
            'physical_progress' => 'required|numeric|min:0|max:100',
            'description' => 'nullable|string',
        ]);

        $project->update([
            'project_code' => $request->project_code,
            'project_name' => $request->project_name,
            'client_agency' => $request->client_agency,
            'year' => $request->year,
            'contract_value' => $request->contract_value,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'status' => $request->status,
            'physical_progress' => $request->physical_progress,
            'description' => $request->description,
        ]);

        // Sync supervisor/mandor
        if ($request->has('supervisors')) {
            $project->assignedUsers()->sync($request->supervisors);
        } else {
            $project->assignedUsers()->detach();
        }

        return redirect()->route('admin.projects.index')
                         ->with('success', 'Proyek berhasil diupdate!');
    }

    // Hapus proyek
    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()->route('admin.projects.index')
                         ->with('success', 'Proyek berhasil dihapus!');
    }
    
    // Timeline progress proyek
    public function timeline(Project $project)
    {
        $project->load(['creator', 'assignedUsers', 'fieldReports.reporter', 'fieldReports.photos']);
        
        // Get reports ordered by date
        $reports = $project->fieldReports()
                           ->with(['reporter', 'photos'])
                           ->orderBy('report_date', 'asc')
                           ->get();
        
        // Calculate cumulative progress
        $progressData = [];
        $cumulativeProgress = 0;
        
        foreach ($reports as $report) {
            $cumulativeProgress += $report->physical_progress_today;
            $progressData[] = [
                'date' => $report->report_date->format('Y-m-d'),
                'progress' => min($cumulativeProgress, 100), // Max 100%
                'daily' => $report->physical_progress_today,
            ];
        }
        
        return view('admin.projects.timeline', compact('project', 'reports', 'progressData'));
    }
    
    /**
     * 📄 Generate PDF Laporan Progress Proyek
     */
    public function generateProgressReport($id)
    {
        $project = Project::with(['creator', 'fieldReports.reporter', 'fieldReports.photos', 'expenses'])
            ->findOrFail($id);
        
        // Hitung total pengeluaran approved
        $totalExpense = $project->expenses()
            ->where('approval_status', 'approved')
            ->sum('amount');
        
        // Hitung durasi proyek
        $startDate = \Carbon\Carbon::parse($project->start_date);
        $endDate = \Carbon\Carbon::parse($project->end_date);
        $duration = $startDate->diffInDays($endDate);
        $elapsed = $startDate->diffInDays(\Carbon\Carbon::now());
        $remaining = max(0, $endDate->diffInDays(\Carbon\Carbon::now()));
        
        // Hitung progress waktu
        $timeProgress = $duration > 0 ? ($elapsed / $duration) * 100 : 0;
        
        // Status analisis
        if ($project->physical_progress >= $timeProgress) {
            $status_analysis = 'On Track';
        } elseif ($project->physical_progress < $timeProgress - 10) {
            $status_analysis = 'Delay';
        } else {
            $status_analysis = 'Need Attention';
        }
        
        // Ambil direktur (user pertama dengan role direktur)
        $direktur = User::where('role', 'direktur')->first();
        
        $data = [
            'title' => 'Laporan Progress Proyek',
            'project' => $project,
            'totalExpense' => $totalExpense,
            'duration' => $duration,
            'elapsed' => $elapsed,
            'remaining' => $remaining,
            'timeProgress' => round($timeProgress, 2),
            'status_analysis' => $status_analysis,
            'direktur' => $direktur ? $direktur->name : null,
            'admin' => auth()->user()->name,
            'adminRole' => 'Admin'
        ];
        
        $pdf = Pdf::loadView('pdf.project-progress', $data);
        $pdf->setPaper('a4', 'portrait');
        
        $filename = 'Laporan_Progress_' . str_replace(' ', '_', $project->project_name) . '_' . date('Ymd') . '.pdf';
        
        return $pdf->download($filename);
    }
    
    /**
     * 📄 Generate PDF Laporan Rekap Bulanan
     */
    public function generateMonthlyReport(Request $request)
    {
        $request->validate([
            'month' => 'required|date_format:Y-m',
        ]);
        
        $month = $request->month;
        $startDate = \Carbon\Carbon::parse($month)->startOfMonth();
        $endDate = \Carbon\Carbon::parse($month)->endOfMonth();
        
        // Query proyek yang aktif di bulan tersebut
        $projects = Project::with(['fieldReports', 'expenses'])
            ->where(function($query) use ($startDate, $endDate) {
                $query->whereBetween('start_date', [$startDate, $endDate])
                      ->orWhereBetween('end_date', [$startDate, $endDate])
                      ->orWhere(function($q) use ($startDate, $endDate) {
                          $q->where('start_date', '<=', $startDate)
                            ->where('end_date', '>=', $endDate);
                      });
            })
            ->orderBy('physical_progress', 'desc')
            ->get();
        
        // Summary data
        $totalProjects = $projects->count();
        $completedProjects = $projects->where('status', 'completed')->count();
        $ongoingProjects = $projects->whereIn('status', ['ongoing', 'planning'])->count();
        
        // Total laporan di bulan ini
        $totalReports = \App\Models\FieldReport::whereBetween('report_date', [$startDate, $endDate])->count();
        
        // Total pengeluaran approved di bulan ini
        $totalExpenses = \App\Models\Expense::where('approval_status', 'approved')
            ->whereBetween('expense_date', [$startDate, $endDate])
            ->sum('amount');
        
        // Proyek bermasalah (progress < 50% atau delay)
        $problemProjects = [];
        foreach ($projects as $project) {
            $projectStartDate = \Carbon\Carbon::parse($project->start_date);
            $projectEndDate = \Carbon\Carbon::parse($project->end_date);
            $duration = $projectStartDate->diffInDays($projectEndDate);
            $elapsed = $projectStartDate->diffInDays(\Carbon\Carbon::now());
            $timeProgress = $duration > 0 ? ($elapsed / $duration) * 100 : 0;
            
            if ($project->physical_progress < 50 || $project->physical_progress < $timeProgress - 10) {
                $problemProjects[] = $project;
            }
        }
        
        // Proyek selesai bulan ini
        $completedThisMonth = $projects->filter(function($project) use ($startDate, $endDate) {
            return $project->status == 'completed' && 
                   \Carbon\Carbon::parse($project->end_date)->between($startDate, $endDate);
        });
        
        // Ambil direktur
        $direktur = User::where('role', 'direktur')->first();
        
        $data = [
            'title' => 'Laporan Rekap Bulanan Proyek',
            'month' => \Carbon\Carbon::parse($month)->locale('id')->isoFormat('MMMM YYYY'),
            'period' => $startDate->format('d/m/Y') . ' - ' . $endDate->format('d/m/Y'),
            'projects' => $projects,
            'totalProjects' => $totalProjects,
            'completedProjects' => $completedProjects,
            'ongoingProjects' => $ongoingProjects,
            'totalReports' => $totalReports,
            'totalExpenses' => $totalExpenses,
            'problemProjects' => $problemProjects,
            'completedThisMonth' => $completedThisMonth,
            'direktur' => $direktur ? $direktur->name : null,
            'admin' => auth()->user()->name,
            'adminRole' => 'Admin'
        ];
        
        $pdf = Pdf::loadView('pdf.monthly-report', $data);
        $pdf->setPaper('a4', 'portrait');
        
        $filename = 'Laporan_Bulanan_' . date('Y_m', strtotime($month)) . '.pdf';
        
        return $pdf->download($filename);
    }
}