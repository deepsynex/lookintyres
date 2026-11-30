<?php

namespace App\Mail;

use App\Models\CompanyUser;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Customer: their website registration was approved; they can log in now. */
class DealerApprovedMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public CompanyUser $user) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Your Look In Tyres dealer account is active');
    }

    public function content(): Content
    {
        $contact = config('site.contact');

        return new Content(view: 'mail.branded', with: [
            'preheader' => 'Your dealer account is approved. Log in to see stock and prices.',
            'tag' => $this->user->company?->company_name,
            'eyebrow' => 'Dealer portal',
            'title' => 'Welcome, '.($this->user->first_name ?: $this->user->name).'! Your account is active',
            'subtitle' => 'You can now log in to see stock, prices and place orders.',
            'rows' => [
                'Login email' => $this->user->email,
                'Company' => (string) $this->user->company?->company_name,
            ],
            'button' => ['Log in to the dealer portal', url('/login')],
            'buttonNote' => 'Use the email and password you registered with. Forgot it? Use "Forgot password?" on the login page.',
            'footer' => 'Look In Tyres · '.$contact['phone'].' · '.$contact['email'],
        ]);
    }
}
