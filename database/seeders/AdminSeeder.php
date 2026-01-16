<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'username' => 'admin',
                'email' => 'admin@example.com',
                'password' => Hash::make('admin123'), // ganti dengan password aman
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'admin2@example.com'],
            [
                'username' => 'admin2',
                'email' => 'admin2@example.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );
    }
}
