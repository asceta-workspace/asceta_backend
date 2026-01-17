<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Event;
use App\Models\User;

class EventSeeder extends Seeder
{

    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();

        if ($admin) {
            Event::create([
                'title' => 'Matriculation Ceremony',
                'description' => 'The annual matriculation ceremony for fresh students.',
                'event_date' => now()->addWeeks(2),
                'location' => 'School Auditorium',
                'created_by_id' => $admin->id,
            ]);
        }
    }
}
