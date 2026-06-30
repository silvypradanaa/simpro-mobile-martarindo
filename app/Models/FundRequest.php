<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FundRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'requested_by',
        'category_id',
        'amount',
        'description',
        'notes',
        'request_date',
        'status',
        'receipt_path',
        'director_transfer_proof',
        'director_transfer_date',

        // Multilevel approval
        'approved_by',
        'approved_at',
        'rejection_reason',
        'transfer_proof_path',
        'transfer_date',
        'bank_account',
        'expense_id',

        // Direktur
        'director_approval_status',
        'director_approved_by',
        'director_approved_at',
        'director_notes',

        // Flag admin
        'requires_director',
        'requires_proof',
        'admin_note_to_field',

        // Bukti mandor
        'proof_file',
        'proof_uploaded_at',
        'proof_notes',

        // Form TTD upah
        'salary_form_file',
        'salary_form_uploaded_at',

        // Selesai
        'completed_at',
        'completed_by',
    ];

    protected $casts = [
        'request_date'           => 'datetime',
        'approved_at'            => 'datetime',
        'director_approved_at'   => 'datetime',
        'proof_uploaded_at'      => 'datetime',
        'salary_form_uploaded_at'=> 'datetime',
        'completed_at'           => 'datetime',
        'requires_director'      => 'boolean',
        'requires_proof'         => 'boolean',
        'amount'                 => 'decimal:2',
        'transfer_date'          => 'date',
        'director_transfer_date' => 'date',
    ];

    // ========================================
    // RELATIONSHIPS
    // ========================================

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function requester()
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    // alias untuk field layout
    public function reporter()
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function directorApprover()
    {
        return $this->belongsTo(User::class, 'director_approved_by');
    }

    public function completedBy()
    {
        return $this->belongsTo(User::class, 'completed_by');
    }

    public function category()
    {
        return $this->belongsTo(ExpenseCategory::class, 'category_id');
    }

    public function expense()
    {
        return $this->belongsTo(Expense::class);
    }

    // ========================================
    // SCOPES
    // ========================================

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeWaitingDirector($query)
    {
        return $query->where('status', 'waiting_director');
    }

    public function scopeDirectorApproved($query)
    {
        return $query->where('status', 'director_approved');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeWaitingProof($query)
    {
        return $query->where('status', 'waiting_proof');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    // ========================================
    // HELPERS
    // ========================================

    // Cek apakah kategori ini adalah upah/gaji
    public function isSalaryCategory(): bool
    {
        if (!$this->category) return false;
        $salaryKeywords = ['upah', 'gaji', 'honor', 'tunjangan'];
        foreach ($salaryKeywords as $keyword) {
            if (str_contains(strtolower($this->category->category_name), $keyword)) {
                return true;
            }
        }
        return false;
    }

    // Cek apakah perlu approval direktur
    public function needsDirectorApproval(): bool
    {
        return $this->amount > 500000 || $this->isSalaryCategory();
    }

    // Cek apakah mandor perlu upload bukti
    public function needsProofFromField(): bool
    {
        return $this->requires_proof && 
               in_array($this->status, ['approved', 'waiting_proof']) &&
               !$this->proof_file;
    }

    // Cek apakah sudah upload bukti
    public function hasProof(): bool
    {
        return !empty($this->proof_file);
    }

    // Cek apakah ada form TTD
    public function hasSalaryForm(): bool
    {
        return !empty($this->salary_form_file);
    }

    // Status badge HTML
    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'pending'           => '<span class="badge bg-warning text-dark">⏳ Pending</span>',
            'waiting_director'  => '<span class="badge bg-primary">🔄 Menunggu Direktur</span>',
            'director_approved' => '<span class="badge bg-info">✅ Direktur ACC</span>',
            'approved'          => '<span class="badge bg-success">💰 Disetujui</span>',
            'waiting_proof'     => '<span class="badge bg-orange" style="background:#fd7e14!important;color:white">📎 Menunggu Bukti</span>',
            'completed'         => '<span class="badge bg-success" style="background:#198754!important">🏁 Selesai</span>',
            'rejected'          => '<span class="badge bg-danger">❌ Ditolak</span>',
            default             => '<span class="badge bg-secondary">' . $this->status . '</span>',
        };
    }

    // Label status teks
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending'           => 'Pending',
            'waiting_director'  => 'Menunggu Direktur',
            'director_approved' => 'Direktur ACC',
            'approved'          => 'Disetujui',
            'waiting_proof'     => 'Menunggu Bukti',
            'completed'         => 'Selesai',
            'rejected'          => 'Ditolak',
            default             => $this->status,
        };
    }
}