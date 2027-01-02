<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RecruitmentCbtInvitationEmail extends Mailable
{
    use Queueable, SerializesModels;

    public const DEFAULT_EXAM_DATE = 'Thursday 7 January 2027';

    public const DEFAULT_BATCH = 'Batch A';

    public const DEFAULT_TIME = '9:00 AM';

    public const DEFAULT_VENUE = 'College e-Library Complex, Abia State College of Education (Technical), Arochukwu.';

    public function __construct(
        public string $fullName,
        public string $applicationId,
        public string $positionApplied,
        public string $examDate = self::DEFAULT_EXAM_DATE,
        public string $batch = self::DEFAULT_BATCH,
        public string $time = self::DEFAULT_TIME,
        public string $venue = self::DEFAULT_VENUE,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "2026 ASCETA Supplementary Recruitment - CBT Examination Invitation ({$this->applicationId})",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.recruitment_cbt_invitation',
        );
    }
}
