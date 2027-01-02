<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Shortlisted Administrative Officers (II) who were shortlisted before the
     * auto-send deploy. They were emailed the CBT invitation manually on
     * 2027-01-02 (Batch B, 9:30 AM, Thursday 7 January 2027).
     */
    private const EMAILED_IDS = [
        'RECRUIT/NONACAD/2026/01233',
        'RECRUIT/NONACAD/2026/01232',
        'RECRUIT/NONACAD/2026/01227',
        'RECRUIT/NONACAD/2026/01226',
        'RECRUIT/NONACAD/2026/01224',
        'RECRUIT/NONACAD/2026/01220',
        'RECRUIT/NONACAD/2026/01219',
        'RECRUIT/NONACAD/2026/01217',
        'RECRUIT/NONACAD/2026/01215',
        'RECRUIT/NONACAD/2026/01214',
        'RECRUIT/NONACAD/2026/01210',
        'RECRUIT/NONACAD/2026/01208',
        'RECRUIT/NONACAD/2026/01207',
        'RECRUIT/NONACAD/2026/01202',
        'RECRUIT/NONACAD/2026/01198',
        'RECRUIT/NONACAD/2026/01197',
        'RECRUIT/NONACAD/2026/01195',
        'RECRUIT/NONACAD/2026/01191',
        'RECRUIT/NONACAD/2026/01187',
        'RECRUIT/NONACAD/2026/01185',
        'RECRUIT/NONACAD/2026/01184',
        'RECRUIT/NONACAD/2026/01182',
        'RECRUIT/NONACAD/2026/01180',
        'RECRUIT/NONACAD/2026/01175',
        'RECRUIT/NONACAD/2026/01174',
        'RECRUIT/NONACAD/2026/01173',
        'RECRUIT/NONACAD/2026/01171',
        'RECRUIT/NONACAD/2026/01169',
        'RECRUIT/NONACAD/2026/01166',
        'RECRUIT/NONACAD/2026/01165',
        'RECRUIT/NONACAD/2026/01162',
        'RECRUIT/NONACAD/2026/01159',
        'RECRUIT/NONACAD/2026/01158',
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
