<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExpenseCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_name',
        'description',
    ];
public function getNameAttribute()
    {
        return $this->category_name;
    }
    // Relationship
    public function expenses()
    {
        return $this->hasMany(Expense::class, 'expense_category_id');
    }
}