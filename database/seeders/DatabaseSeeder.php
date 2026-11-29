<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'rudragadhiya1811@gmail.com'],
            [
                'name' => 'Rudra Gadhiya',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'student@college.com'],
            [
                'name' => 'Test Student',
                'password' => Hash::make('password123'),
                'role' => 'user',
            ]
        );
    }
}