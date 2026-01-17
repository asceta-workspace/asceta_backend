<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\News;
use App\Models\User;

class NewsSeeder extends Seeder
{

    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();

        if ($admin) {
            News::create([
                'title' => 'Welcome to ASCETA',
                'content' => 'We are delighted to announce the launch of our new website. Explore our courses and events.',
                'status' => 'published',
                'category' => 'General',
                'publish_date' => now(),
                'author_id' => $admin->id,
            ]);

            News::create([
                'title' => 'Admission is Open',
                'content' => 'Apply for the 2024/2025 academic session. Visit the admission portal to get started.',
                'status' => 'published',
                'category' => 'Admission',
                'publish_date' => now()->subDays(2),
                'author_id' => $admin->id,
            ]);
        }
    }
}
