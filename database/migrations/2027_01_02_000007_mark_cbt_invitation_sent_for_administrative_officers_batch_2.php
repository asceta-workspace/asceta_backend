<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Administrative Officer II applicants from the 3-5 page credential list
     * whose CBT invitation (Batch B, 9:30 AM) was sent by the retry run.
     */
    private const EMAILED_IDS = [
        'RECRUIT/NONACAD/2026/00366',
        'RECRUIT/NONACAD/2026/00367',
        'RECRUIT/NONACAD/2026/00377',
        'RECRUIT/NONACAD/2026/00386',
        'RECRUIT/NONACAD/2026/00392',
        'RECRUIT/NONACAD/2026/00393',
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
        // Stamps reflect invitations that were actually delivered.
    }
};
