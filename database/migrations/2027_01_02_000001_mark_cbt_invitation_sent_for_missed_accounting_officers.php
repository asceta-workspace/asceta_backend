<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Shortlisted Accounting Officers who moved to "shortlisted" between
     * 2027-01-01 19:47Z and 2027-01-02 05:50Z — before the auto-send deploy
     * landed. They were emailed the CBT invitation manually on 2027-01-02.
     */
    private const EMAILED_IDS = [
        'RECRUIT/NONACAD/2026/01093',
        'RECRUIT/NONACAD/2026/01147',
        'RECRUIT/NONACAD/2026/01137',
        'RECRUIT/NONACAD/2026/01123',
        'RECRUIT/NONACAD/2026/01095',
        'RECRUIT/NONACAD/2026/00841',
        'RECRUIT/NONACAD/2026/00833',
        'RECRUIT/NONACAD/2026/00819',
        'RECRUIT/NONACAD/2026/00804',
        'RECRUIT/NONACAD/2026/00789',
        'RECRUIT/NONACAD/2026/00781',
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
