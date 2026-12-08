<?php

namespace App\Mail;

use App\Models\Enquiry;
use App\Support\DisplayDate;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * New website enquiry (hdweb_enquiry row) for the admin inbox (config site.enquiry_email).
 * Branded HTML (mail.enquiry) + plain text (mail.enquiry-text); "Reply" answers the customer.
 */
class EnquiryMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Enquiry $enquiry, public ?string $ip = null) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New enquiry #'.$this->enquiry->enquiry_id.' from '.($this->enquiry->name ?: 'the website'),
            replyTo: $this->enquiry->email ? [new Address($this->enquiry->email, (string) $this->enquiry->name)] : [],
        );
    }

    public function content(): Content
    {
        $e = $this->enquiry;
        $rows = array_filter([
            'Name' => $e->name,
            'Email' => $e->email,
            'Phone' => $e->number,
            'Enquiry for' => $e->enquiry_for,
            'City' => $e->city,
            'Vehicle' => $e->vehicle,
            'Make' => $e->make,
            'Model' => $e->model,
            'Year' => $e->year,
            'Spec' => $e->spec,
            'Tyre size' => $e->tyre_size,
            'Current insurance' => $e->current_insurance,
        ], fn ($v) => filled($v));

        return new Content(
            view: 'mail.enquiry',
            text: 'mail.enquiry-text',
            with: [
                'e' => $e,
                'rows' => $rows,
                'received' => $e->created_at?->timezone('Asia/Dubai')->format(DisplayDate::DATETIME),
                'ip' => $this->ip,
            ],
        );
    }
}
