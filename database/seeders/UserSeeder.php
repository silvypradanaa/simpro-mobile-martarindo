<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin System',
            'username' => 'admin',
            'email' => 'admin@martarindo.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'phone' => '081234567890',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Direktur Utama',
            'username' => 'direktur',
            'email' => 'direktur@martarindo.com',
            'password' => Hash::make('direktur123'),
            'role' => 'direktur',
            'phone' => '081234567891',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Supervisor Lapangan A',
            'username' => 'supervisor1',
            'email' => 'supervisor1@martarindo.com',
            'password' => Hash::make('supervisor123'),
            'role' => 'supervisor',
            'phone' => '081234567892',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Mandor Proyek B',
            'username' => 'mandor1',
            'password' => Hash::make('mandor123'),
            'role' => 'mandor',
            'phone' => '081234567893',
            'is_active' => true,
        ]);
    }
}