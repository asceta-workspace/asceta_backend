<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * These shortlisted applicants were emailed the CBT invitation by hand
     * before the automatic send existed. Mark them so the system does not
     * invite them a second time.
     */
    private const ALREADY_INVITED = [
            'RECRUIT/NONACAD/2026/01228',
            'RECRUIT/NONACAD/2026/01216',
            'RECRUIT/NONACAD/2026/01211',
            'RECRUIT/NONACAD/2026/01206',
            'RECRUIT/NONACAD/2026/01205',
            'RECRUIT/NONACAD/2026/01192',
            'RECRUIT/NONACAD/2026/01183',
            'RECRUIT/NONACAD/2026/01151',
            'RECRUIT/NONACAD/2026/01148',
            'RECRUIT/NONACAD/2026/01124',
            'RECRUIT/NONACAD/2026/01121',
            'RECRUIT/NONACAD/2026/01120',
            'RECRUIT/NONACAD/2026/01112',
            'RECRUIT/NONACAD/2026/01111',
            'RECRUIT/NONACAD/2026/01098',
            'RECRUIT/NONACAD/2026/01058',
            'RECRUIT/NONACAD/2026/01056',
            'RECRUIT/NONACAD/2026/01031',
            'RECRUIT/NONACAD/2026/01016',
            'RECRUIT/NONACAD/2026/01009',
            'RECRUIT/NONACAD/2026/01008',
            'RECRUIT/NONACAD/2026/01006',
            'RECRUIT/NONACAD/2026/00999',
            'RECRUIT/NONACAD/2026/00982',
            'RECRUIT/NONACAD/2026/00972',
            'RECRUIT/NONACAD/2026/00916',
            'RECRUIT/NONACAD/2026/00895',
            'RECRUIT/NONACAD/2026/00884',
            'RECRUIT/NONACAD/2026/00861',
            'RECRUIT/NONACAD/2026/00800',
            'RECRUIT/NONACAD/2026/00778',
            'RECRUIT/NONACAD/2026/00766',
            'RECRUIT/NONACAD/2026/00739',
            'RECRUIT/NONACAD/2026/00732',
            'RECRUIT/NONACAD/2026/00730',
            'RECRUIT/NONACAD/2026/00706',
            'RECRUIT/NONACAD/2026/00685',
            'RECRUIT/NONACAD/2026/00682',
            'RECRUIT/NONACAD/2026/00674',
            'RECRUIT/NONACAD/2026/00662',
            'RECRUIT/NONACAD/2026/00658',
            'RECRUIT/NONACAD/2026/00623',
            'RECRUIT/NONACAD/2026/00581',
            'RECRUIT/NONACAD/2026/00579',
            'RECRUIT/NONACAD/2026/00552',
            'RECRUIT/NONACAD/2026/00530',
            'RECRUIT/NONACAD/2026/00509',
            'RECRUIT/NONACAD/2026/00496',
            'RECRUIT/NONACAD/2026/00489',
            'RECRUIT/NONACAD/2026/00450',
            'RECRUIT/NONACAD/2026/00417',
            'RECRUIT/NONACAD/2026/00383',
            'RECRUIT/NONACAD/2026/00353',
            'RECRUIT/NONACAD/2026/00328',
            'RECRUIT/NONACAD/2026/00318',
            'RECRUIT/NONACAD/2026/00292',
            'RECRUIT/NONACAD/2026/00285',
            'RECRUIT/NONACAD/2026/00283',
            'RECRUIT/NONACAD/2026/00275',
            'RECRUIT/NONACAD/2026/00271',
            'RECRUIT/NONACAD/2026/00198',
            'RECRUIT/NONACAD/2026/00179',
            'RECRUIT/NONACAD/2026/00171',
            'RECRUIT/NONACAD/2026/00163',
            'RECRUIT/NONACAD/2026/00121',
            'RECRUIT/NONACAD/2026/00095',
            'RECRUIT/NONACAD/2026/00086',
            'RECRUIT/NONACAD/2026/00072',
            'RECRUIT/NONACAD/2026/00064',
            'RECRUIT/NONACAD/2026/00042',
            'RECRUIT/NONACAD/2026/00032',
            'RECRUIT/NONACAD/2026/00014',
            'RECRUIT/NONACAD/2026/00013',
    ];

    public function up(): void
    {
        Schema::table('recruitment_applications', function (Blueprint $table) {
            $table->timestamp('cbt_invitation_sent_at')->nullable()->after('confirmation_email_sent_at');
        });

        DB::table('recruitment_applications')
            ->whereIn('application_id', self::ALREADY_INVITED)
            ->whereNull('cbt_invitation_sent_at')
            ->update(['cbt_invitation_sent_at' => now()]);
    }

    public function down(): void
    {
        Schema::table('recruitment_applications', function (Blueprint $table) {
            $table->dropColumn('cbt_invitation_sent_at');
        });
    }
};
