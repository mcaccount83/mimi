<?php

namespace App\Mail;

use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class RCChangeRCNotice extends BaseMailable
{
    public array $mailData;

    public function __construct(array $mailData)
    {
        $this->mailData = $mailData;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Mentoring Coordinator Change | {$this->mailData['cdName']}",
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.coordinator.rcchangercnotice',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
