<?php

namespace App\Mail;

use App\Support\Settings;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Klever-branded notice to company owners + admin (key regenerated, IP list changed). */
class CompanyNoticeMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /** @param list<string> $lines */
    public function __construct(public string $noticeSubject, public array $lines) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->noticeSubject.' · Look In Tyres');
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.company-notice', with: [
            'subject' => $this->noticeSubject,
            'lines' => $this->lines,
            'support' => Settings::get('support_email'),
        ]);
    }
}
