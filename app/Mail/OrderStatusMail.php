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
use Illuminate\Support\Str;
use Throwable;

/**
 * Customer: an admin changed the status of their order (admin -> order page: "Notes for this order"
 * or "Edit"). Shows the old and the new status, the items and totals, and the admin's comment when
 * it was marked "Visible to customer". Only the customer gets it.
 */
class OrderStatusMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /** One line per status the customer can be told about. */
    private const LINES = [
        'pending' => 'Your order is waiting to be confirmed.',
        'confirmed' => 'We confirmed your order.',
        'processing' => 'We are preparing your order.',
        'completed' => 'Your order is completed. Thank you for your business.',
        'cancelled' => 'Your order was cancelled.',
    ];

    public function __construct(public Order $order, public string $oldStatus, public string $newStatus, public ?string $comment = null) {}

    /**
     * Queues the email when the status really changed: to the checkout "Email", else the user who ordered.
     * $comment: the admin's comment, only when it is marked visible to the customer. Never blocks the update.
     */
    public static function dispatchFor(Order $order, ?string $from, ?string $comment = null): void
    {
        $to = $order->delivery_email ?: $order->placedBy?->email;
        if (! $to || ! $from || $from === $order->order_status) {
            return;
        }

        try {
            Mail::to($to)->queue(new self($order, $from, (string) $order->order_status, filled($comment) ? $comment : null));
        } catch (Throwable $e) {
            report($e);
            Log::warning('[order] status changed but the email was not queued', ['order_number' => $order->order_number]);
        }
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Order '.$this->order->order_number.' is now '.Str::headline($this->newStatus).' · Look In Tyres');
    }

    public function content(): Content
    {
        $o = $this->order->loadMissing(['items', 'company', 'placedBy']);
        $money = fn ($amount) => Checkout::money($amount);

        return new Content(view: 'mail.branded', with: [
            'preheader' => 'Order '.$o->order_number.': '.Str::headline($this->oldStatus).' → '.Str::headline($this->newStatus).'.',
            'tag' => 'Order',
            'eyebrow' => 'Customer portal · Order update',
            'title' => 'Order '.$o->order_number.' is now '.Str::headline($this->newStatus),
            'subtitle' => self::LINES[$this->newStatus] ?? 'The status of your order changed.',
            'rows' => array_filter([
                'Order number' => $o->order_number,
                'Status' => Str::headline($this->newStatus),
                'Was' => Str::headline($this->oldStatus),
                'Order date' => $o->order_date?->timezone('Asia/Dubai')->format(DisplayDate::DATETIME),
                'Company' => $o->delivery_company ?: $o->company?->company_name,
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
            'messageLabel' => 'Message from Look In Tyres',
            'messageText' => $this->comment,
            'button' => ['View order', OrderResource::getUrl('view', ['record' => $o], panel: 'portal')],
            'buttonNote' => 'You can see the order and its history under Sales orders in the customer portal.',
            'footer' => 'Look In Tyres · order '.$o->order_number,
        ]);
    }
}
