<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Update semua user existing yang belum punya approval_status
        DB::table('users')
            ->whereNull('approval_status')
            ->orWhere('approval_status', '')
            ->update([
                'approval_status' => 'approved',
                'is_active' => 1,
                'approved_at' => now()
            ]);
        
        // Khusus untuk admin, direktur, pastikan approved
        DB::table('users')
            ->whereIn('role', ['admin', 'direktur'])
            ->update([
                'approval_status' => 'approved',
                'is_active' => 1,
                'approved_at' => now()
            ]);
    }

    public function down(): void
    {
        // Tidak perlu rollback
    }
};