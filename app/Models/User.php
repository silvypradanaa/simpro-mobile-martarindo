<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'username',
        'password',
        'role',
        'phone',
        'avatar',
        'is_active',
        'approval_status',
        'approved_at',
        'approved_by',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
    ];

public function approver()
{
    return $this->belongsTo(User::class, 'approved_by');
}

// Scope untuk pending users
public function scopePending($query)
{
    return $query->where('approval_status', 'pending');
}

public function scopeApproved($query)
{
    return $query->where('approval_status', 'approved');
}

    // ========================================
    // RELATIONSHIPS
    // ========================================
    
    /**
     * User bisa ditugaskan ke banyak proyek (many-to-many)
     * Via tabel project_assignments
     */
    public function projects()
    {
        return $this->belongsToMany(Project::class, 'project_assignments')
                    ->withPivot('role', 'assigned_at')
                    ->withTimestamps();
    }

    /**
     * User bisa membuat banyak laporan lapangan (one-to-many)
     */
    public function fieldReports()
    {
        return $this->hasMany(FieldReport::class, 'reported_by');
    }

    /**
     * User (admin) bisa membuat banyak proyek (one-to-many)
     */
    public function createdProjects()
    {
        return $this->hasMany(Project::class, 'created_by');
    }

    /**
     * User (admin) bisa memverifikasi banyak laporan (one-to-many)
     */
    public function verifiedReports()
    {
        return $this->hasMany(FieldReport::class, 'verified_by');
    }

    /**
     * User bisa membuat banyak pengeluaran (one-to-many)
     */
    public function expenses()
    {
        return $this->hasMany(Expense::class, 'requested_by');
    }

    /**
     * User bisa meng-approve banyak pengeluaran (one-to-many)
     */
    public function approvedExpenses()
    {
        return $this->hasMany(Expense::class, 'approved_by');
    }

    public function fundRequests()
{
    return $this->hasMany(FundRequest::class, 'requested_by');
}

public function approvedFundRequests()
{
    return $this->hasMany(FundRequest::class, 'approved_by');
}

    

    // ========================================
    // HELPER METHODS (Optional)
    // ========================================
    
    /**
     * Cek apakah user adalah admin
     */
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    /**
     * Cek apakah user adalah direktur
     */
    public function isDirector()
    {
        return $this->role === 'direktur';
    }

    /**
     * Cek apakah user adalah supervisor
     */
    public function isSupervisor()
    {
        return $this->role === 'supervisor';
    }

    /**
     * Cek apakah user adalah mandor
     */
    public function isMandor()
    {
        return $this->role === 'mandor';
    }

    /**
     * Cek apakah user adalah field staff (supervisor atau mandor)
     */
    public function isFieldStaff()
    {
        return in_array($this->role, ['supervisor', 'mandor']);
    }

    
}