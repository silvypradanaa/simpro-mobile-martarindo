<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ExpenseCategorySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('expense_categories')->insert([
            [
                'category_name' => 'BBM',
                'description' => 'Bahan Bakar Minyak',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'category_name' => 'Material',
                'description' => 'Material Bangunan (semen, pasir, batu, dll)',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'category_name' => 'Upah Pekerja',
                'description' => 'Upah harian pekerja',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'category_name' => 'Alat Berat',
                'description' => 'Sewa alat berat',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'category_name' => 'Konsumsi',
                'description' => 'Konsumsi pekerja',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'category_name' => 'Lain-lain',
                'description' => 'Pengeluaran lainnya',
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);
    }
}