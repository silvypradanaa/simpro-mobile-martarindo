<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('field_report_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('field_report_id')->constrained('field_reports')->onDelete('cascade');
            $table->string('photo_path');
            $table->string('caption', 200)->nullable();
            $table->integer('upload_order')->default(1);
            $table->timestamps();
            
            $table->index('field_report_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('field_report_photos');
    }
};