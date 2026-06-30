<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FieldReportPhoto extends Model
{
    use HasFactory;

    protected $fillable = [
        'field_report_id',
        'photo_path',
        'caption',
        'upload_order',
    ];

    // Relationship
    public function fieldReport()
    {
        return $this->belongsTo(FieldReport::class);
    }
    
    // Accessor untuk URL foto
    public function getPhotoUrlAttribute()
    {
        return asset('storage/' . $this->photo_path);
    }
}