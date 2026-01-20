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
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Student User
        User::create([
            'first_name' => 'Test',
            'last_name' => 'Student',
            'email' => 'student@test.com',
            'password' => Hash::make('password'),
            'role' => 'student',
            'student_id' => 'ASC/2023/001',
            'phone' => '08012345678',
            'department' => 'Computer Science',
            'is_active' => true,
        ]);

        // Lecturer User
        User::create([
            'first_name' => 'Dr.',
            'last_name' => 'Lecturer',
            'email' => 'lecturer@test.com',
            'password' => Hash::make('password'),
            'role' => 'lecturer',
            'staff_id' => 'STAFF/001',
            'department' => 'Computer Science',
            'is_active' => true,
        ]);
    }
}
