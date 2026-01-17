<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Page;

class PageSeeder extends Seeder
{

    public function run(): void
    {
        Page::create([
            'slug' => 'about-us',
            'title' => 'About Us',
            'content' => 'ASCETA is a leading institution...',
            'meta_description' => 'Learn more about ASCETA',
        ]);

        Page::create([
            'slug' => 'contact',
            'title' => 'Contact Us',
            'content' => 'Reach us at contact@asceta.edu.ng...',
            'meta_description' => 'Contact ASCETA',
        ]);
    }
}
