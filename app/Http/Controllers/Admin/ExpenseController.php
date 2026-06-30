<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class ExpenseController extends Controller
{
    // List pengeluaran
    public function index(Request $request)
    {
        $query = Expense::with(['project', 'category', 'requester', 'approver']);
        
        // Filter by project
        if ($request->has('project_id') && $request->project_id != '') {
            $query->where('project_id', $request->project_id);
        }
        
        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('approval_status', $request->status);
        }
        
        $expenses = $query->orderBy('expense_date', 'desc')->get();
        $projects = Project::all();
        
        // Calculate totals
        $totalPending = Expense::where('approval_status', 'pending')->sum('amount');
        $totalApproved = Expense::where('approval_status', 'approved')->sum('amount');
        $totalRejected = Expense::where('approval_status', 'rejected')->sum('amount');
        
        return view('admin.expenses.index', compact('expenses', 'projects', 'totalPending', 'totalApproved', 'totalRejected'));
   
        }
    
    // Form create
    public function create()
    {
        $projects = Project::where('status', '!=', 'closed')->get();
        $categories = ExpenseCategory::all();
        return view('admin.expenses.create', compact('projects', 'categories'));
    }
    
    // Store
    public function store(Request $request)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'expense_category_id' => 'required|exists:expense_categories,id',
            'expense_date' => 'required|date',
            'description' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'receipt_file' => 'nullable|image|mimes:jpeg,png,jpg,pdf|max:5120',
        ]);
        
        $data = [
            'project_id' => $request->project_id,
            'expense_category_id' => $request->expense_category_id,
            'expense_date' => $request->expense_date,
            'description' => $request->description,
            'amount' => $request->amount,
            'requested_by' => auth()->id(),
            'approval_status' => 'pending',
        ];
        
        // Upload receipt
        if ($request->hasFile('receipt_file')) {
            $path = $request->file('receipt_file')->store('receipts', 'public');
            $data['receipt_file'] = $path;
        }
        
        Expense::create($data);
        
        return redirect()->route('admin.expenses.index')
                         ->with('success', 'Pengeluaran berhasil ditambahkan!');
    }
    
    // Detail
    public function show(Expense $expense)
    {
        $expense->load(['project', 'category', 'requester', 'approver']);
        return view('admin.expenses.show', compact('expense'));
    }
    
    // Approve
    public function approve(Request $request, Expense $expense)
    {
        $expense->update([
            'approval_status' => 'approved',
            'approved_by' => auth()->id(),
            'approval_date' => now(),
            'approval_notes' => $request->approval_notes,
        ]);
        
        return redirect()->route('admin.expenses.index')
                         ->with('success', 'Pengeluaran berhasil disetujui!');
    }
    
    // Reject
    public function reject(Request $request, Expense $expense)
    {
        $request->validate([
            'approval_notes' => 'required|string',
        ]);
        
        $expense->update([
            'approval_status' => 'rejected',
            'approved_by' => auth()->id(),
            'approval_date' => now(),
            'approval_notes' => $request->approval_notes,
        ]);
        
        return redirect()->route('admin.expenses.index')
                         ->with('success', 'Pengeluaran ditolak!');
    }
    
    // Delete
    public function destroy(Expense $expense)
    {
        // Delete receipt file
        if ($expense->receipt_file) {
            Storage::disk('public')->delete($expense->receipt_file);
        }
        
        $expense->delete();
        
        return redirect()->route('admin.expenses.index')
                         ->with('success', 'Pengeluaran berhasil dihapus!');
    }

// ... existing methods ...

/**
 * 📄 Generate PDF Laporan Pengeluaran Proyek
 */
public function generateExpenseReport(Request $request)
{
    $request->validate([
        'project_id' => 'required|exists:projects,id',
        'start_date' => 'nullable|date',
        'end_date' => 'nullable|date|after_or_equal:start_date',
    ]);
    
    $projectId = $request->project_id;
    $project = \App\Models\Project::findOrFail($projectId);
    
    $startDate = $request->start_date ? \Carbon\Carbon::parse($request->start_date) : null;
    $endDate = $request->end_date ? \Carbon\Carbon::parse($request->end_date) : null;
    
    // Query expenses
    $query = \App\Models\Expense::with(['category', 'project'])
        ->where('project_id', $projectId);
    
    if ($startDate && $endDate) {
        $query->whereBetween('expense_date', [$startDate, $endDate]);
        $periodText = $startDate->format('d/m/Y') . ' - ' . $endDate->format('d/m/Y');
    } else {
        $periodText = 'Semua Periode';
    }
    
    $expenses = $query->orderBy('expense_date', 'desc')->get();
    
    // Summary by status
    $totalAll = $expenses->sum('amount');
    $totalApproved = $expenses->where('approval_status', 'approved')->sum('amount');
    $totalPending = $expenses->where('approval_status', 'pending')->sum('amount');
    $totalRejected = $expenses->where('approval_status', 'rejected')->sum('amount');
    
    // Summary by category (approved only)
    $byCategory = $expenses->where('approval_status', 'approved')
        ->groupBy('category.category_name')
        ->map(function($items) {
            return $items->sum('amount');
        });
    
    // Ambil direktur
    $direktur = \App\Models\User::where('role', 'direktur')->first();
    
    $data = [
        'title' => 'Laporan Pengeluaran Proyek',
        'project' => $project,
        'period' => $periodText,
        'expenses' => $expenses,
        'totalAll' => $totalAll,
        'totalApproved' => $totalApproved,
        'totalPending' => $totalPending,
        'totalRejected' => $totalRejected,
        'byCategory' => $byCategory,
        'direktur' => $direktur ? $direktur->name : null,
        'admin' => auth()->user()->name,
        'adminRole' => 'Admin'
    ];
    
    $pdf = Pdf::loadView('pdf.expense-report', $data);
    $pdf->setPaper('a4', 'portrait');
    
    $filename = 'Laporan_Pengeluaran_' . str_replace(' ', '_', $project->project_name) . '_' . date('Ymd') . '.pdf';
    
    return $pdf->download($filename);
}
}