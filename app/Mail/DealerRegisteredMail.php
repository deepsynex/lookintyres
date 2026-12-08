<?php

namespace App\Mail;

use App\Filament\Resources\Companies\CompanyResource;
use App\Models\Company;
use App\Models\CompanyUser;
use App\Support\DisplayDate;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Admin: a customer registered on the website and waits for approval (Company → Approve). */
class DealerRegisteredMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Company $company, public CompanyUser $user) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New dealer registration: '.$this->company->company_name.' (waiting for approval)',
            replyTo: [new Address($this->user->email, $this->user->name)],
        );
    }

    public function content(): Content
    {
        $c = $this->company;
        $u = $this->user;
        $tel = fn (?string $n) => $n ? [$n, 'tel:'.preg_replace('/[^0-9+]/', '', $n)] : null;

        return new Content(view: 'mail.branded', with: [
            'preheader' => $c->company_name.' registered on the website and waits for your approval.',
            'tag' => 'Registration',
            'eyebrow' => 'Website · Dealer registration',
            'title' => $c->company_name.' wants a dealer account',
            'subtitle' => 'Registered '.$c->registered_at?->timezone('Asia/Dubai')->format(DisplayDate::DATETIME).' (Dubai time) · waiting for approval',
            'rows' => array_filter([
                'Name' => $u->name,
                'Email' => [$u->email, 'mailto:'.$u->email],
                'WhatsApp' => $tel($u->whatsapp),
                'Phone' => $tel($u->phone),
                'Company' => $c->company_name,
                'TRN' => $c->trn,
                'VAT number' => $c->vat_number,
                'Trade licence' => trim($c->trade_license_number.($c->trade_license_expiry ? ' · expires '.$c->trade_license_expiry->format(DisplayDate::DATE) : '')),
                'Emirate' => $c->emirate,
                'Documents' => implode(', ', array_keys(array_filter(['TRN certificate' => $c->trn_document, 'VAT certificate' => $c->vat_document, 'Trade licence copy' => $c->trade_license_document]))) ?: 'none uploaded',
                'Seller type' => $c->seller_type ? ucfirst($c->seller_type).' seller' : null,
            ]),
            'button' => ['Review and approve', CompanyResource::getUrl('view', ['record' => $c], panel: 'admin')],
            'buttonNote' => 'The account stays inactive until you press Approve on the company page.',
            'footer' => 'Look In Tyres website · company '.$c->company_code,
        ]);
    }
}
