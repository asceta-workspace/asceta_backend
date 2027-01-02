<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Shortlisted Nursing Officers who were shortlisted before the auto-send
     * deploy. They were emailed the CBT invitation manually on 2027-01-02
     * (Batch C, 10:30 AM, Thursday 7 January 2027).
     */
    private const EMAILED_IDS = [
        'RECRUIT/NONACAD/2026/00944',
        'RECRUIT/NONACAD/2026/00941',
        'RECRUIT/NONACAD/2026/00931',
        'RECRUIT/NONACAD/2026/00865',
        'RECRUIT/NONACAD/2026/00784',
        'RECRUIT/NONACAD/2026/00672',
        'RECRUIT/NONACAD/2026/00643',
        'RECRUIT/NONACAD/2026/00428',
        'RECRUIT/NONACAD/2026/00371',
        'RECRUIT/NONACAD/2026/00305',
        'RECRUIT/NONACAD/2026/00297',
        'RECRUIT/NONACAD/2026/00296',
        'RECRUIT/NONACAD/2026/00247',
        'RECRUIT/NONACAD/2026/00117',
        'RECRUIT/NONACAD/2026/00115',
        'RECRUIT/NONACAD/2026/00093',
        'RECRUIT/NONACAD/2026/00062',
        'RECRUIT/NONACAD/2026/00044',
        'RECRUIT/NONACAD/2026/00021',
        'RECRUIT/NONACAD/2026/00009',
    ];

    public function up(): void
    {
        DB::table('recruitment_applications')
            ->whereIn('application_id', self::EMAILED_IDS)
            ->whereNull('cbt_invitation_sent_at')
            ->update(['cbt_invitation_sent_at' => now()]);
    }

    public function down(): void
    {
        // Data-only backfill; nothing to reverse.
    }
};
