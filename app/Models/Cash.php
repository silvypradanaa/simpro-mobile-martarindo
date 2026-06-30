<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cash extends Model
{
    use HasFactory;

    protected $table = 'cash';

    protected $fillable = [
        'transaction_date',
        'transaction_type',
        'category',
        'description',
        'amount',
        'receipt_file',
        'recorded_by',
    ];

    protected $casts = [
        'transaction_date' => 'date',
        'amount' => 'decimal:2',
    ];

    // Relationship
    public function recorder()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    // Accessor for receipt URL
    public function getReceiptUrlAttribute()
    {
        return $this->receipt_file ? asset('storage/' . $this->receipt_file) : null;
    }

    // Helper: Get saldo kas saat ini
    public static function getCurrentBalance()
    {
        $pemasukan = self::where('transaction_type', 'income')->sum('amount');
        $pengeluaran = self::where('transaction_type', 'expense')->sum('amount');
        return $pemasukan - $pengeluaran;
    }
}