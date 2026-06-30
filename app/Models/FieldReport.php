<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FieldReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'reported_by',
        'report_date',
        'latitude',
        'longitude',
        'activity_description',
        'problems',
        'worker_count',
        'weather',
        'physical_progress_today',
        'verified_by',
        'verified_at',
        'notes',
    ];

    protected $casts = [
        'report_date' => 'date',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'physical_progress_today' => 'decimal:2',
        'verified_at' => 'datetime',
    ];

    // ===== RELATIONSHIPS =====
    
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function reporter()
    {
        return $this->belongsTo(User::class, 'reported_by');
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function photos()
    {
        return $this->hasMany(FieldReportPhoto::class);
    }
}