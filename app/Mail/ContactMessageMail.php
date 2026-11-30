<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** A message from the public website's Contact Us form; "Reply" answers the visitor. */
class ContactMessageMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /** @param  array{first_name: string, last_name: ?string, email: string, phone: ?string, message: string}  $data */
    public function __construct(public array $data, public ?string $ip = null) {}

    public function envelope(): Envelope
    {
        $name = trim($this->data['first_name'].' '.($this->data['last_name'] ?? ''));

        return new Envelope(
            subject: 'Website contact: '.$name,
            replyTo: [new Address($this->data['email'], $name)],
        );
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.contact-message', with: ['data' => $this->data, 'ip' => $this->ip]);
    }
}
