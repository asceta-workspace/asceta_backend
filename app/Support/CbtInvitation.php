<?php

namespace App\Support;

use App\Mail\RecruitmentCbtInvitationEmail;
use App\Models\RecruitmentApplication;
use App\Observers\RecruitmentApplicationObserver;
use Illuminate\Support\Facades\Mail;
use RuntimeException;

/**
 * Single place that sends the CBT examination invitation for one applicant,
 * using the exam details from Recruitment Settings and the position's own
 * batch/time when one is configured.
 */
class CbtInvitation
{
    /**
     * @throws \Throwable when the mail transport fails — callers decide whether
     *                    to report (auto-send) or surface the error (admin resend)
     */
    public static function send(RecruitmentApplication $application): void
    {
        $email = trim((string) $application->email);

        if ($email === '') {
            throw new RuntimeException('This applicant has no email address on file.');
        }

        $schedule = RecruitmentApplicationObserver::scheduleFor((string) $application->position_applied);

        Mail::to($email, $application->full_name)->send(new RecruitmentCbtInvitationEmail(
            fullName: $application->full_name,
            applicationId: $application->application_id,
            positionApplied: $application->position_applied,
            examDate: self::setting('recruitment_cbt_date', RecruitmentCbtInvitationEmail::DEFAULT_EXAM_DATE),
            batch: $schedule['batch'],
            time: $schedule['time'],
            venue: self::setting('recruitment_cbt_venue', RecruitmentCbtInvitationEmail::DEFAULT_VENUE),
        ));

        $application->forceFill(['cbt_invitation_sent_at' => now()])->saveQuietly();
    }

    protected static function setting(string $key, string $default): string
    {
        $value = \App\Models\Setting::get($key);

        return filled($value) ? (string) $value : $default;
    }
}
