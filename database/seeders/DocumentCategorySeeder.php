<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DocumentCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['category_name' => 'Perizinan Usaha'],
            ['category_name' => 'Pajak'],
            ['category_name' => 'Sertifikat'],
            ['category_name' => 'Legal'],
            ['category_name' => 'Lainnya'],
        ];

        DB::table('document_categories')->insert($categories);
    }
}