<?php

namespace App\Http\Controllers\Direktur;

use App\Http\Controllers\Controller;
use App\Models\Cash;
use Illuminate\Http\Request;

class CashController extends Controller
{
    public function index()
    {
        $transactions = Cash::orderBy('transaction_date', 'desc')->paginate(20);
        
        // Summary
        $totalIncome = Cash::where('transaction_type', 'income')->sum('amount');
        $totalExpense = Cash::where('transaction_type', 'expense')->sum('amount');
        $balance = $totalIncome - $totalExpense;
        
        return view('direktur.cash.index', compact('transactions', 'totalIncome', 'totalExpense', 'balance'));
    }

    public function show(Cash $cash)
    {
        return view('direktur.cash.show', compact('cash'));
    }
}