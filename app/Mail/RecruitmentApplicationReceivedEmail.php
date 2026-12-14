<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RecruitmentApplicationReceivedEmail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $applicantName,
        public string $applicationNumber,
        public string $jobTitle,
        public string $department,
        public string $applicationDate,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your ASCETA recruitment application has been received',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.recruitment_application_received',
        );
    }
}
