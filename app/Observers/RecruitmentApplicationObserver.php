<?php

namespace App\Observers;

use App\Mail\RecruitmentCbtInvitationEmail;
use App\Models\RecruitmentApplication;
use App\Models\Setting;
use Illuminate\Support\Facades\Mail;

class RecruitmentApplicationObserver
{
    public const POSITION_SCHEDULE_KEY = 'recruitment_cbt_position_schedule';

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

        $schedule = self::scheduleFor((string) $application->position_applied);

        try {
            Mail::to($application->email, $application->full_name)->send(new RecruitmentCbtInvitationEmail(
                fullName: $application->full_name,
                applicationId: $application->application_id,
                positionApplied: $application->position_applied,
                examDate: self::setting('recruitment_cbt_date', RecruitmentCbtInvitationEmail::DEFAULT_EXAM_DATE),
                batch: $schedule['batch'],
                time: $schedule['time'],
                venue: self::setting('recruitment_cbt_venue', RecruitmentCbtInvitationEmail::DEFAULT_VENUE),
            ));

            $application->forceFill(['cbt_invitation_sent_at' => now()])->saveQuietly();
        } catch (\Throwable $e) {
            // A mail outage must never block the admin from shortlisting.
            report($e);
        }
    }

    /**
     * Batch and time for a position: its own override when set, otherwise the
     * global Recruitment Settings values.
     *
     * @return array{batch: string, time: string}
     */
    public static function scheduleFor(string $position): array
    {
        $entry = self::positionSchedule()[$position] ?? [];

        return [
            'batch' => filled($entry['batch'] ?? null)
                ? (string) $entry['batch']
                : self::setting('recruitment_cbt_batch', RecruitmentCbtInvitationEmail::DEFAULT_BATCH),
            'time' => filled($entry['time'] ?? null)
                ? (string) $entry['time']
                : self::setting('recruitment_cbt_time', RecruitmentCbtInvitationEmail::DEFAULT_TIME),
        ];
    }

    /**
     * @return array<string, array{batch?: string, time?: string}>
     */
    public static function positionSchedule(): array
    {
        $raw = Setting::get(self::POSITION_SCHEDULE_KEY);
        $decoded = is_string($raw) && $raw !== '' ? json_decode($raw, true) : [];

        return is_array($decoded) ? $decoded : [];
    }

    protected static function setting(string $key, string $default): string
    {
        $value = Setting::get($key);

        return filled($value) ? (string) $value : $default;
    }
}
