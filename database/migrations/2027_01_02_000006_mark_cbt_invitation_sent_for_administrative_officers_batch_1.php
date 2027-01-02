<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Administrative Officer II applicants from the 3-5 page credential list
     * that have already been sent the CBT invitation manually (Batch B,
     * 9:30 AM). The remainder are stamped once their sends complete.
     */
    private const EMAILED_IDS = [
        'RECRUIT/NONACAD/2026/00004',
        'RECRUIT/NONACAD/2026/00006',
        'RECRUIT/NONACAD/2026/00024',
        'RECRUIT/NONACAD/2026/00025',
        'RECRUIT/NONACAD/2026/00030',
        'RECRUIT/NONACAD/2026/00035',
        'RECRUIT/NONACAD/2026/00058',
        'RECRUIT/NONACAD/2026/00061',
        'RECRUIT/NONACAD/2026/00070',
        'RECRUIT/NONACAD/2026/00089',
        'RECRUIT/NONACAD/2026/00106',
        'RECRUIT/NONACAD/2026/00118',
        'RECRUIT/NONACAD/2026/00119',
        'RECRUIT/NONACAD/2026/00126',
        'RECRUIT/NONACAD/2026/00133',
        'RECRUIT/NONACAD/2026/00142',
        'RECRUIT/NONACAD/2026/00152',
        'RECRUIT/NONACAD/2026/00161',
        'RECRUIT/NONACAD/2026/00177',
        'RECRUIT/NONACAD/2026/00183',
        'RECRUIT/NONACAD/2026/00209',
        'RECRUIT/NONACAD/2026/00215',
        'RECRUIT/NONACAD/2026/00217',
        'RECRUIT/NONACAD/2026/00220',
        'RECRUIT/NONACAD/2026/00222',
        'RECRUIT/NONACAD/2026/00230',
        'RECRUIT/NONACAD/2026/00243',
        'RECRUIT/NONACAD/2026/00252',
        'RECRUIT/NONACAD/2026/00256',
        'RECRUIT/NONACAD/2026/00263',
        'RECRUIT/NONACAD/2026/00268',
        'RECRUIT/NONACAD/2026/00274',
        'RECRUIT/NONACAD/2026/00277',
        'RECRUIT/NONACAD/2026/00281',
        'RECRUIT/NONACAD/2026/00286',
        'RECRUIT/NONACAD/2026/00303',
        'RECRUIT/NONACAD/2026/00308',
        'RECRUIT/NONACAD/2026/00309',
        'RECRUIT/NONACAD/2026/00310',
        'RECRUIT/NONACAD/2026/00320',
        'RECRUIT/NONACAD/2026/00349',
        'RECRUIT/NONACAD/2026/00356',
        'RECRUIT/NONACAD/2026/00358',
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
