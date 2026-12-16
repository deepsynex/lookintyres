<?php

namespace App\Mail;

use App\Filament\Resources\Orders\OrderResource;
use App\Models\CompanyUser;
use App\Models\Order;
use App\Portal\Pages\Checkout;
use App\Support\DisplayDate;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Admin: a customer cancelled their own pending order in the portal (Sales orders -> Cancel order),
 * with the reason they gave. Goes to .env ORDER_MAIL_TO (empty: TO_MAIL), hidden copy to
 * ORDER_MAIL_BCC (empty: MAIL_CC). The customer gets no email: they cancelled it themselves.
 */
class OrderCancelledMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order, public string $reason, public ?CompanyUser $cancelledBy = null) {}

    /** Queues the email to the admin addresses. Never blocks the cancellation. */
    public static function dispatchFor(Order $order, string $reason, ?CompanyUser $by = null): void
    {
        $list = fn (?string $value) => array_values(array_unique(array_filter(array_map('trim', explode(',', (string) $value)))));
        $to = $list(config('site.order_to')) ?: $list(config('site.enquiry_email'));
        $bcc = array_values(array_diff($list(config('site.order_bcc')) ?: $list(config('site.enquiry_cc')), $to));
        if (! $to) {
            return;
        }

        try {
            Mail::to($to)->bcc($bcc)->queue(new self($order, $reason, $by));
        } catch (Throwable $e) {
            report($e);
            Log::warning('[order] cancelled by the customer but the admin email was not queued', ['order_number' => $order->order_number]);
        }
    }

    public function envelope(): Envelope
    {
        $by = $this->cancelledBy;

        return new Envelope(
            subject: 'Order '.$this->order->order_number.' cancelled by the customer',
            replyTo: $by?->email ? [new Address($by->email, (string) $by->name)] : [],
        );
    }

    public function content(): Content
    {
        $o = $this->order->loadMissing(['items', 'company', 'placedBy']);
        $money = fn ($amount) => Checkout::money($amount);
        $by = $this->cancelledBy;

        return new Content(view: 'mail.branded', with: [
            'preheader' => ($o->company?->company_name ?? 'A customer').' cancelled order '.$o->order_number.' ('.$money($o->grand_total).').',
            'tag' => 'Order',
            'eyebrow' => 'Customer portal · Order cancelled',
            'title' => 'Order '.$o->order_number.' was cancelled by the customer',
            'subtitle' => 'Cancelled '.now()->timezone('Asia/Dubai')->format(DisplayDate::DATETIME).' (Dubai time) · the stock it held is free again',
            'rows' => array_filter([
                'Order number' => $o->order_number,
                'Status' => 'Cancelled',
                'Company' => $o->company?->company_name ?: $o->delivery_company,
                'Cancelled by' => $by?->name,
                'Email' => $by?->email ? [$by->email, 'mailto:'.$by->email] : null,
                'Mobile' => $o->delivery_mobile,
                'Order date' => $o->order_date?->timezone('Asia/Dubai')->format(DisplayDate::DATETIME),
            ]),
            'items' => $o->items->map(fn ($i) => [
                'name' => $i->product_name ?: $i->product_description,
                'sku' => $i->sku,
                'qty' => rtrim(rtrim(number_format((float) $i->quantity, 2, '.', ''), '0'), '.'),
                'price' => $money($i->unit_price),
                'total' => $money($i->line_subtotal),
            ])->all(),
            'totals' => [
                'Items total (excl. VAT)' => $money($o->subtotal),
                'VAT' => $money($o->tax_amount),
                'Grand total' => $money($o->grand_total),
            ],
            'messageLabel' => 'Reason given by the customer',
            'messageText' => $this->reason,
            'button' => ['Open the order', OrderResource::getUrl('view', ['record' => $o], panel: 'admin')],
            'footer' => 'Look In Tyres · order '.$o->order_number,
        ]);
    }
}
