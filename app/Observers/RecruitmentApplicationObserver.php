<?php

namespace App\Observers;

use App\Mail\RecruitmentCbtInvitationEmail;
use App\Models\RecruitmentApplication;
use App\Models\Setting;
use Illuminate\Support\Facades\Mail;

class RecruitmentApplicationObserver
{
    /**
     * The moment an applicant is moved to "shortlisted", invite them to the
     * Computer-Based Test automatically. Sent once per applicant: the
     * invitation timestamp stops a status round-trip from emailing them twice.
     */
    public function updated(RecruitmentApplication $application): void
    {
        if (! $application->wasChanged('application_status')) {
            return;
        }

        if ($application->application_status !== 'shortlisted') {
            return;
        }

        if ($application->cbt_invitation_sent_at !== null || blank($application->email)) {
            return;
        }

        try {
            Mail::to($application->email, $application->full_name)->send(new RecruitmentCbtInvitationEmail(
                fullName: $application->full_name,
                applicationId: $application->application_id,
                positionApplied: $application->position_applied,
                examDate: $this->setting('recruitment_cbt_date', RecruitmentCbtInvitationEmail::DEFAULT_EXAM_DATE),
                batch: $this->setting('recruitment_cbt_batch', RecruitmentCbtInvitationEmail::DEFAULT_BATCH),
                time: $this->setting('recruitment_cbt_time', RecruitmentCbtInvitationEmail::DEFAULT_TIME),
                venue: $this->setting('recruitment_cbt_venue', RecruitmentCbtInvitationEmail::DEFAULT_VENUE),
            ));

            $application->forceFill(['cbt_invitation_sent_at' => now()])->saveQuietly();
        } catch (\Throwable $e) {
            // A mail outage must never block the admin from shortlisting.
            report($e);
        }
    }

    protected function setting(string $key, string $default): string
    {
        $value = Setting::get($key);

        return filled($value) ? (string) $value : $default;
    }
}
