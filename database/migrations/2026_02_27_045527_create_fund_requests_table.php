<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fund_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->onDelete('cascade');
            $table->foreignId('requested_by')->constrained('users')->onDelete('cascade');
            $table->decimal('amount', 15, 2);
            $table->foreignId('category_id')->constrained('expense_categories')->onDelete('cascade');
            $table->text('description');
            $table->string('receipt_path')->nullable();
            $table->date('request_date');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('approved_at')->nullable();
            $table->string('transfer_proof_path')->nullable();
            $table->date('transfer_date')->nullable();
            $table->string('bank_account')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->unsignedBigInteger('expense_id')->nullable();           
            $table->text('notes')->nullable();
            $table->timestamps();
            
            // Indexes
            $table->index('status');
            $table->index('request_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fund_requests');
    }
};