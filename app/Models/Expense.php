<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'expense_category_id',
        'expense_date',
        'description',
        'amount',
        'receipt_file',
        'requested_by',
        'approved_by',
        'approval_status',
        'approval_date',
        'approval_notes',
    ];

    protected $casts = [
        'expense_date' => 'date',
        'approval_date' => 'datetime',
        'amount' => 'decimal:2',
    ];

    // Relationships
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function category()
    {
        return $this->belongsTo(ExpenseCategory::class, 'expense_category_id');
    }

    public function requester()
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function fundRequest()
{
    return $this->hasOne(FundRequest::class);
}

    // Accessor for receipt URL
    public function getReceiptUrlAttribute()
    {
        return $this->receipt_file ? asset('storage/' . $this->receipt_file) : null;
    }
}