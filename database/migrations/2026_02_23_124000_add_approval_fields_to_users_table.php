<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Tambah kolom untuk approval system
            $table->enum('approval_status', ['pending', 'approved', 'rejected'])
                  ->default('pending')
                  ->after('role');
            
            $table->timestamp('approved_at')->nullable()->after('approval_status');
            
            $table->unsignedBigInteger('approved_by')->nullable()->after('approved_at');
            
            // Foreign key ke tabel users sendiri
            $table->foreign('approved_by')
                  ->references('id')
                  ->on('users')
                  ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Hapus foreign key dulu
            $table->dropForeign(['approved_by']);
            
            // Hapus kolom
            $table->dropColumn(['approval_status', 'approved_at', 'approved_by']);
        });
    }
};