<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewsletterSubscriptionMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $subscriberEmail,
        public string $subscribedAt,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "New Insights Newsletter Subscriber: {$this->subscriberEmail}",
            replyTo: [
                new Address($this->subscriberEmail),
            ],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.newsletter-subscription',
            with: [
                'subscriberEmail' => $this->subscriberEmail,
                'subscribedAt' => $this->subscribedAt,
            ],
        );
    }
}
