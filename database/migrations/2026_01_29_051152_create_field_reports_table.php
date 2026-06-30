<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('field_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->onDelete('cascade');
            $table->foreignId('reported_by')->constrained('users')->onDelete('restrict');
            $table->date('report_date');
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->text('activity_description');
            $table->text('problems')->nullable();
            $table->integer('worker_count')->default(0);
            $table->enum('weather', ['sunny', 'rainy', 'cloudy'])->default('sunny');
            $table->decimal('physical_progress_today', 5, 2)->default(0);
            $table->foreignId('verified_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('verified_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->index('project_id');
            $table->index('reported_by');
            $table->index('report_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('field_reports');
    }
};