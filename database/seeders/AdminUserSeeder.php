<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

/**
 * Idempotent super admin provisioning, safe to run on every deploy.
 *
 * Unlike UserSeeder (which creates the demo users and fails on a second run),
 * this only ensures the admin account and its role exist.
 */
class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@asceta.edu.ng');
        $password = env('ADMIN_PASSWORD', 'Asceta@111');

        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'first_name' => 'Admin',
                'last_name' => 'User',
                'password' => Hash::make($password),
                'phone' => '08012345678',
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        $role = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);

        if (! $user->hasRole($role)) {
            $user->assignRole($role);
        }

        $this->command?->info("Super admin ready: {$user->email}");
    }
}
