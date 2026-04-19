<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Akun Admin
        User::create([
            'name' => 'Muhammad Rendy Krisna',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Akun Kasir
        User::create([
            'name' => 'Staff Kasir Giffari',
            'email' => 'kasir@giffari.com',
            'password' => Hash::make('password123'),
            'role' => 'kasir',
        ]);
    }
}