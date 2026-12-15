<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ShortlistedApplicantEmail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $fullName,
        public string $applicationId,
        public string $positionApplied,
        public ?string $department = null,
        public ?string $message = null,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'ASCETA Recruitment Shortlisting Notification',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.shortlisted_applicant',
        );
    }
}
