<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminAlertMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public string $alertSubject, public string $body) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: '[Look In Tyres API] '.$this->alertSubject);
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.admin-alert', with: ['subject' => $this->alertSubject, 'body' => $this->body]);
    }
}
