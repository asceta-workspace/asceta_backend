<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const KEY = 'recruitment_cbt_position_schedule';

    /**
     * Batches already used for the shortlisted applicants emailed manually:
     * Administrative Officer II → Batch B, 9:30 AM
     * Nursing Officer → Batch C, 10:30 AM
     * Future shortlists for these positions use the same schedule automatically.
     */
    private const SCHEDULE = [
        'Administrative Officer II' => ['batch' => 'Batch B', 'time' => '9:30 AM'],
        'Nursing Officer' => ['batch' => 'Batch C', 'time' => '10:30 AM'],
    ];

    public function up(): void
    {
        $exists = DB::table('settings')->where('key', self::KEY)->exists();

        if ($exists) {
            return;
        }

        DB::table('settings')->insert([
            'key' => self::KEY,
            'value' => json_encode(self::SCHEDULE),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        // Data-only backfill; nothing to reverse.
    }
};
