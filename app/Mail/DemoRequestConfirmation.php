<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DemoRequestConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public string $name;
    public string $company;
    public string $email;

    public function __construct(array $data)
    {
        $this->name = $data['name'];
        $this->company = $data['company'];
        $this->email = $data['email'];
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Votre demande de démonstration NexaERP a été reçue',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.demo-request-confirmation',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
