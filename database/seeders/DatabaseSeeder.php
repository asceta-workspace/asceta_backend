<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            NewsSeeder::class,
            EventSeeder::class,
            PageSeeder::class,
            CollegeSeeder::class,
            DepartmentSeeder::class,
        ]);

        // Run Filament Shield Command
        \Illuminate\Support\Facades\Artisan::call('shield:generate', [
            '--all' => true,
            '--option' => 'policies_and_permissions',
            '--panel' => 'admin',
            '--ignore-existing-policies' => true,
        ]);

        // Assign super_admin role to specific user
        $user = User::where('email', 'admin@asceta.edu.ng')->first();

        if ($user) {
            $role = \Spatie\Permission\Models\Role::firstOrCreate(
                ['name' => 'super_admin', 'guard_name' => 'web']
            );

            $user->assignRole($role);
        }
    }
}
