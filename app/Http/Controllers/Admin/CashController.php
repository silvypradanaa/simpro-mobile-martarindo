<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class CashController extends Controller
{
    // List mutasi kas
    public function index(Request $request)
    {
        $query = Cash::with('recorder');
        
        // Filter by type
        if ($request->has('type') && $request->type != '') {
            $query->where('transaction_type', $request->type);
        }
        
        // Filter by date range
        if ($request->has('date_from') && $request->date_from != '') {
            $query->whereDate('transaction_date', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to != '') {
            $query->whereDate('transaction_date', '<=', $request->date_to);
        }
        
        $transactions = $query->orderBy('transaction_date', 'desc')->get();
        
        // Calculate summary
        $totalIncome = Cash::where('transaction_type', 'income')->sum('amount');
        $totalExpense = Cash::where('transaction_type', 'expense')->sum('amount');
        $currentBalance = $totalIncome - $totalExpense;
        
        return view('admin.cash.index', compact('transactions', 'totalIncome', 'totalExpense', 'currentBalance'));
    }
    
    // Form create
    public function create()
    {
        return view('admin.cash.create');
    }
    
    // Store
    public function store(Request $request)
    {
        $request->validate([
            'transaction_date' => 'required|date',
            'transaction_type' => 'required|in:income,expense',
            'category' => 'required|string|max:100',
            'description' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'receipt_file' => 'nullable|image|mimes:jpeg,png,jpg,pdf|max:5120',
        ]);
        
        $data = [
            'transaction_date' => $request->transaction_date,
            'transaction_type' => $request->transaction_type,
            'category' => $request->category,
            'description' => $request->description,
            'amount' => $request->amount,
            'recorded_by' => auth()->id(),
        ];
        
        // Upload receipt
        if ($request->hasFile('receipt_file')) {
            $path = $request->file('receipt_file')->store('cash_receipts', 'public');
            $data['receipt_file'] = $path;
        }
        
        Cash::create($data);
        
        return redirect()->route('admin.cash.index')
                         ->with('success', 'Transaksi kas berhasil dicatat!');
    }
    
    // Detail
    public function show(Cash $cash)
    {
        $cash->load('recorder');
        return view('admin.cash.show', compact('cash'));
    }
    
    // Delete
    public function destroy(Cash $cash)
    {
        // Delete receipt file
        if ($cash->receipt_file) {
            Storage::disk('public')->delete($cash->receipt_file);
        }
        
        $cash->delete();
        
        return redirect()->route('admin.cash.index')
                         ->with('success', 'Transaksi kas berhasil dihapus!');
    }
   
// ... existing methods ...

/**
 * 📄 Generate PDF Laporan Kas Kantor
 */
public function generateCashReport(Request $request)
{
    $request->validate([
        'start_date' => 'required|date',
        'end_date' => 'required|date|after_or_equal:start_date',
    ]);
    
    $startDate = \Carbon\Carbon::parse($request->start_date);
    $endDate = \Carbon\Carbon::parse($request->end_date);
    
    // Saldo awal (sebelum start_date)
    $saldoAwalIncome = \App\Models\Cash::where('transaction_type', 'income')
        ->where('transaction_date', '<', $startDate)
        ->sum('amount');
    $saldoAwalExpense = \App\Models\Cash::where('transaction_type', 'expense')
        ->where('transaction_date', '<', $startDate)
        ->sum('amount');
    $saldoAwal = $saldoAwalIncome - $saldoAwalExpense;
    
    // Transaksi dalam periode
    $transactions = \App\Models\Cash::whereBetween('transaction_date', [$startDate, $endDate])
        ->orderBy('transaction_date', 'asc')
        ->orderBy('created_at', 'asc')
        ->get();
    
    // Summary
    $totalIncome = $transactions->where('transaction_type', 'income')->sum('amount');
    $totalExpense = $transactions->where('transaction_type', 'expense')->sum('amount');
    $saldoAkhir = $saldoAwal + $totalIncome - $totalExpense;
    
    // Ambil direktur
    $direktur = \App\Models\User::where('role', 'direktur')->first();
    
    $data = [
        'title' => 'Laporan Kas Kantor',
        'period' => $startDate->format('d/m/Y') . ' - ' . $endDate->format('d/m/Y'),
        'periodText' => $startDate->locale('id')->isoFormat('D MMMM YYYY') . ' - ' . $endDate->locale('id')->isoFormat('D MMMM YYYY'),
        'saldoAwal' => $saldoAwal,
        'transactions' => $transactions,
        'totalIncome' => $totalIncome,
        'totalExpense' => $totalExpense,
        'saldoAkhir' => $saldoAkhir,
        'direktur' => $direktur ? $direktur->name : null,
        'admin' => auth()->user()->name,
        'adminRole' => 'Admin'
    ];
    
    $pdf = Pdf::loadView('pdf.cash-report', $data);
    $pdf->setPaper('a4', 'portrait');
    
    $filename = 'Laporan_Kas_' . $startDate->format('Ymd') . '_' . $endDate->format('Ymd') . '.pdf';
    
    return $pdf->download($filename);
}
}