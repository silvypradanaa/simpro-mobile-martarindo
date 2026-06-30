<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('completed_project_docs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->onDelete('cascade');
            $table->enum('document_type', ['bast', 'tax_pph23', 'tax_pph_final', 'tax_ppn', 'invoice', 'receipt', 'final_photo', 'final_report', 'other']);
            $table->string('document_name', 200);
            $table->string('file_path');
            $table->date('upload_date');
            $table->text('notes')->nullable();
            $table->foreignId('uploaded_by')->constrained('users')->onDelete('restrict');
            $table->timestamps();
            
            $table->index('project_id');
            $table->index('document_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('completed_project_docs');
    }
};