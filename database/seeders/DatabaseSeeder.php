<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash; // Pastikan ini di-import

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name'      => 'Admin Helpdesk',
            'username'  => 'admin',           // Username untuk login
            'email'     => 'admin@ptpn4.com', // Tetap isi email sebagai cadangan
            'password'  => Hash::make('admin123'), // Password di-enkripsi
        ]);
    }
}