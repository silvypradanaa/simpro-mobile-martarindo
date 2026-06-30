<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_code',
        'project_name',
        'client_agency',
        'year',
        'contract_value',
        'revenue_received',
        'start_date',
        'end_date',
        'status',
        'physical_progress',
        'contract_file',
        'description',
        'created_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'contract_value' => 'decimal:2',
        'physical_progress' => 'decimal:2',
    ];

    // ========================================
    // RELATIONSHIPS
    // ========================================
    
    /**
     * Project dibuat oleh admin (one-to-many inverse)
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Project punya banyak user yang ditugaskan (many-to-many)
     * Via tabel project_assignments
     */
    public function assignedUsers()
    {
        return $this->belongsToMany(User::class, 'project_assignments')
                    ->withPivot('role', 'assigned_at')
                    ->withTimestamps();
    }

    /**
     * Project punya banyak laporan lapangan (one-to-many)
     */
    public function fieldReports()
    {
        return $this->hasMany(FieldReport::class);
    }

    /**
     * Project punya banyak pengeluaran (one-to-many)
     */
    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    /**
     * Project punya banyak dokumen selesai (one-to-many)
     */
    public function completedDocs()
    {
        return $this->hasMany(CompletedProjectDoc::class);
    }

    public function fundRequests()
{
    return $this->hasMany(FundRequest::class);
}

    // ========================================
    // HELPER METHODS (Optional)
    // ========================================
    
    /**
     * Get total pengeluaran yang sudah approved
     */
    public function getTotalApprovedExpensesAttribute()
    {
        return $this->expenses()->where('approval_status', 'approved')->sum('amount');
    }

    /**
     * Get persentase pengeluaran dari nilai kontrak
     */
    public function getExpensePercentageAttribute()
    {
        if ($this->contract_value == 0) {
            return 0;
        }
        return ($this->total_approved_expenses / $this->contract_value) * 100;
    }

    /**
     * Check apakah proyek sudah selesai
     */
    public function isCompleted()
    {
        return in_array($this->status, ['completed', 'closed']);
    }

    /**
     * Check apakah proyek sedang berjalan
     */
    public function isOngoing()
    {
        return $this->status === 'ongoing';
    }

    /**
     * Get jumlah hari tersisa
     */
    public function getDaysRemainingAttribute()
    {
        if ($this->end_date) {
            return now()->diffInDays($this->end_date, false);
        }
        return null;
    }
}