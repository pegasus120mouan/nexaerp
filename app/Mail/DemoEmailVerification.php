<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DemoEmailVerification extends Mailable
{
    use Queueable, SerializesModels;

    public string $name;
    public string $company;
    public string $verificationUrl;

    public function __construct(array $data)
    {
        $this->name = $data['name'];
        $this->company = $data['company'];
        $this->verificationUrl = $data['verification_url'];
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Confirmez votre adresse email - NexaERP',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.demo-email-verification',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
