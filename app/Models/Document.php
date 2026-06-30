<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'document_number',
        'document_name',
        'document_type',
        'issue_date',
        'expiry_date',
        'status',
        'file_path',
        'notes',
        'uploaded_by',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'expiry_date' => 'date',
    ];

    // Relationships
    public function category()
    {
        return $this->belongsTo(DocumentCategory::class, 'category_id');
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    // Accessor for document URL
    public function getDocumentUrlAttribute()
    {
        return $this->file_path ? asset('storage/' . $this->file_path) : null;
    }

    // Helper: Check if document is expired
    public function isExpired()
    {
        if (!$this->expiry_date) {
            return false;
        }
        return $this->expiry_date->isPast();
    }

    // Helper: Check if document will expire soon (within 30 days)
    public function isExpiringSoon()
    {
        if (!$this->expiry_date) {
            return false;
        }
        return $this->expiry_date->isFuture() && 
               $this->expiry_date->diffInDays(now()) <= 90;
    }

    // Helper: Get days until expiry
    public function getDaysUntilExpiryAttribute()
    {
        if (!$this->expiry_date) {
            return null;
        }
        return now()->diffInDays($this->expiry_date, false);
    }
}