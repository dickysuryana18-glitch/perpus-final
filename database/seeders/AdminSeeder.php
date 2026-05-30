<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create default admin account
        Admin::firstOrCreate(
            ['email' => 'admin@perpustakaan.com'],
            [
                'nama' => 'Admin Perpustakaan',
                'password' => Hash::make('admin123'),
            ]
        );
    }
}
