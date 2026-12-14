<?php

namespace App\Mail;

use App\Models\ForumCategorySubscription;
use App\Models\User;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Headers;

class ForumDailyDigest extends BaseMailable
{
    public string $unsubscribeUrl;

    public function __construct(
        public $threadsByCategory,
        public User $user,
    ) {
        $this->unsubscribeUrl = ForumCategorySubscription::unsubscribeUrl($user->email);
        $this->onQueue('forum');
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address('noreply@momsclub.org', 'MOMS Club'),
            subject: 'Your MOMS Club Forum Daily Digest',
        );
    }

    public function content(): Content
    {
        return new Content(markdown: 'emails.forum.daily-digest');
    }

    public function attachments(): array
    {
        return [];
    }

    public function headers(): Headers
    {
        return new Headers(
            text: [
                'X-Forum-Broadcast' => 'true',
                'List-Unsubscribe' => "<{$this->unsubscribeUrl}>",
            ],
        );
    }
}
