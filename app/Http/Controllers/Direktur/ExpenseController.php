<?php

namespace App\Http\Controllers\Direktur;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\Project;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $query = Expense::with(['category', 'project'])
            ->orderBy('expense_date', 'desc');

        // ⭐ Filter by proyek
        if ($request->project_id) {
            $query->where('project_id', $request->project_id);
        }

        $expenses = $query->paginate(20);
        $projects = Project::orderBy('project_name')->get();

        // ⭐ Total pengeluaran per proyek
        $totalPerProyek = Expense::with('project')
            ->selectRaw('project_id, SUM(amount) as total')
            ->where('approval_status', 'approved')
            ->when($request->project_id, fn($q) => $q->where('project_id', $request->project_id))
            ->groupBy('project_id')
            ->get();

        return view('direktur.expenses.index', compact('expenses', 'projects', 'totalPerProyek'));
    }

    public function show(Expense $expense)
    {
        $expense->load(['category', 'project']);
        return view('direktur.expenses.show', compact('expense'));
    }
}