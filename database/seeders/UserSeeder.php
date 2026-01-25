<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{

    public function run(): void
    {
        // Admin User
        User::create([
            'first_name' => 'Admin',
            'last_name' => 'User',
            'email' => 'admin@asceta.edu.ng',
            'password' => Hash::make('Asceta@111'),
            'phone' => '08012345678',
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        // Student User
        User::create([
            'first_name' => 'Test',
            'last_name' => 'Student',
            'email' => 'student@test.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => '08012345678',
            'is_active' => true,
        ]);

        // Lecturer User
        User::create([
            'first_name' => 'Dr.',
            'last_name' => 'Lecturer',
            'email' => 'lecturer@test.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'phone' => '08012345678',
            'is_active' => true,
        ]);
    }
}
