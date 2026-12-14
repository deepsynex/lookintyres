<?php

namespace App\Mail;

use App\Models\Order;
use App\Portal\Pages\Checkout;
use App\Portal\Resources\Orders\OrderResource;
use App\Support\DisplayDate;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Customer: "your order is placed" with the items and totals, sent right after checkout.
 * The admin addresses in .env ORDER_MAIL_BCC (empty: TO_MAIL and MAIL_CC, as for enquiries and
 * registrations) get the same email as a hidden copy (BCC), so the team sees every new order.
 */
class OrderPlacedMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order) {}

    /** Queues the email: to the customer (checkout "Email", else the user who ordered), admins on BCC. Never blocks the order. */
    public static function dispatchFor(Order $order): void
    {
        $list = fn (?string $value) => array_values(array_unique(array_filter(array_map('trim', explode(',', (string) $value)))));
        // admin addresses from .env: ORDER_MAIL_BCC (hidden copy) and ORDER_MAIL_TO; empty = the enquiry addresses
        $bcc = $list(config('site.order_bcc')) ?: array_values(array_unique([...$list(config('site.enquiry_email')), ...$list(config('site.enquiry_cc'))]));
        $adminTo = $list(config('site.order_to')) ?: $list(config('site.enquiry_email'));
        $to = $order->delivery_email ?: $order->placedBy?->email;

        try {
            if ($to) {
                Mail::to($to)->bcc(array_values(array_diff($bcc, [$to])))->queue(new self($order));
            } elseif ($adminTo) {
                // no customer address: the team still hears about the order
                Mail::to($adminTo)->bcc(array_values(array_diff($bcc, $adminTo)))->queue(new self($order));
            }
        } catch (Throwable $e) {
            report($e);
            Log::warning('[order] placed but the email was not queued', ['order_number' => $order->order_number]);
        }
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Order '.$this->order->order_number.' placed · Look In Tyres');
    }

    public function content(): Content
    {
        $o = $this->order->loadMissing(['items', 'company', 'placedBy']);
        $money = fn ($amount) => Checkout::money($amount);
        $name = trim($o->delivery_first_name.' '.$o->delivery_last_name) ?: $o->placedBy?->name;

        return new Content(view: 'mail.branded', with: [
            'preheader' => 'We received your order '.$o->order_number.' ('.$money($o->grand_total).'). We will contact you to confirm it.',
            'tag' => 'Order',
            'eyebrow' => 'Customer portal · Order placed',
            'title' => 'Thank you, your order '.$o->order_number.' is placed',
            'subtitle' => 'Placed '.$o->order_date?->timezone('Asia/Dubai')->format(DisplayDate::DATETIME).' (Dubai time) · we will contact you to confirm the order',
            'rows' => array_filter([
                'Order number' => $o->order_number,
                'Status' => \Illuminate\Support\Str::headline((string) $o->order_status),
                'Company' => $o->delivery_company ?: $o->company?->company_name,
                'Name' => $name,
                'Mobile' => $o->delivery_mobile,
                'Email' => $o->delivery_email,
                'Location' => $o->shipping_city,
                'Address' => $o->shipping_complete_address ?: $o->shipping_address,
                'Payment' => $o->payment_method ? ucfirst(str_replace('_', ' ', $o->payment_method)) : null,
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
            'messageLabel' => 'Your note',
            'messageText' => $o->customer_notes,
            'button' => ['View order', OrderResource::getUrl('view', ['record' => $o], panel: 'portal')],
            'buttonNote' => 'You can follow the order, or cancel it while it is pending, under Sales orders in the customer portal.',
            'footer' => 'Look In Tyres · order '.$o->order_number,
        ]);
    }
}
