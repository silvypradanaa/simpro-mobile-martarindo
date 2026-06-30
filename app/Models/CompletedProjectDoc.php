<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompletedProjectDoc extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'document_type',
        'document_name',
        'file_path',
        'upload_date',
        'uploaded_by',
        'notes',
    ];

    protected $casts = [
        'upload_date' => 'date',
    ];

    // Relationships
    public function project()
    {
        return $this->belongsTo(Project::class);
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

    // Helper: Get file extension
    public function getFileExtensionAttribute()
    {
        if (!$this->file_path) {
            return null;
        }
        return strtolower(pathinfo($this->file_path, PATHINFO_EXTENSION));
    }

    // Helper: Check if file is image
    public function isImage()
    {
        $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        return in_array($this->file_extension, $imageExtensions);
    }

    // Helper: Check if file is PDF
    public function isPdf()
    {
        return $this->file_extension === 'pdf';
    }

    // Helper: Get document type label
    public function getDocumentTypeLabel()
    {
        $labels = [
            'bast' => 'Berita Acara Serah Terima',
            'tax_pph23' => 'Pajak PPh 23',
            'tax_pph_final' => 'Pajak PPh Final',
            'tax_ppn' => 'Pajak PPN',
            'invoice' => 'Invoice',
            'receipt' => 'Kwitansi',
            'final_photo' => 'Foto Final',
            'final_report' => 'Laporan Akhir',
            'other' => 'Lainnya',
        ];
        
        return $labels[$this->document_type] ?? $this->document_type;
    }
}