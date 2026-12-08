<?php

namespace App\Models;

use App\Models\Concerns\TracksActor;
use App\Support\ReservedStock;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Spatie\Activitylog\Models\Activity;

/**
 * An order (table "orders", from Lookin-Orders_and_Order_Items_Table_Fields.xlsx).
 * customer_id = companies.id; company_user_id = the portal user who placed it.
 */
class Order extends Model
{
    use TracksActor;

    public const STATUSES = ['cart', 'pending', 'confirmed', 'processing', 'completed', 'cancelled'];

    public const PAYMENT_STATUSES = ['unpaid', 'pending', 'paid', 'refunded'];

    protected $guarded = ['id'];

    protected static function booted(): void
    {
        // a status change releases the order's stock reservations (completed / cancelled) or holds them again
        static::saved(function (Order $order) {
            if ($order->wasChanged('order_status')) {
                ReservedStock::sync($order);
            }
        });
        static::deleted(fn () => ReservedStock::flush());
    }

    protected function casts(): array
    {
        return [
            'order_date' => 'datetime',
            'subtotal' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'shipping_amount' => 'decimal:2',
            'grand_total' => 'decimal:2',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /** The customer company. */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'customer_id')->withTrashed();
    }

    /** The portal user who placed the order. */
    public function placedBy(): BelongsTo
    {
        return $this->belongsTo(CompanyUser::class, 'company_user_id')->withTrashed();
    }

    /** Status changes and comments (admin order page "Comments history"), newest first. */
    public function history(): MorphMany
    {
        return $this->morphMany(Activity::class, 'subject')->where('log_name', 'orders')->latest('id');
    }

    /** Any discount on the order or one of its lines? (the order page shows Discount only then) */
    public function hasDiscount(): bool
    {
        return (float) $this->discount_amount > 0
            || $this->items->contains(fn (OrderItem $i) => (float) $i->discount_amount > 0 || (float) $i->discount_percent > 0);
    }

    /** Amount paid: the grand total once the payment status is "paid" (or refunded). */
    public function totalPaid(): float
    {
        return in_array($this->payment_status, ['paid', 'refunded'], true) ? (float) $this->grand_total : 0.0;
    }

    public function totalRefunded(): float
    {
        return $this->payment_status === 'refunded' ? (float) $this->grand_total : 0.0;
    }

    public function totalDue(): float
    {
        return in_array($this->payment_status, ['paid', 'refunded'], true) ? 0.0 : (float) $this->grand_total;
    }
}
