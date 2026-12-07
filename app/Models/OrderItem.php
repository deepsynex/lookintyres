<?php

namespace App\Models;

use App\Models\Concerns\TracksActor;
use App\Support\ReservedStock;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** One line of an order (table "order_items", from Lookin-Orders_and_Order_Items_Table_Fields.xlsx). */
class OrderItem extends Model
{
    use TracksActor;

    public const STATUSES = ['active', 'cancelled', 'fulfilled'];

    protected $guarded = ['id'];

    protected static function booted(): void
    {
        // a cancelled / fulfilled line releases its stock reservations
        static::saved(function (OrderItem $item) {
            if ($item->wasChanged('item_status') && $item->order) {
                ReservedStock::sync($item->order);
            }
        });
        static::deleted(fn () => ReservedStock::flush());
    }

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
            'unit_price' => 'decimal:2',
            'discount_percent' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'tax_percent' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'line_subtotal' => 'decimal:2',
            'line_total' => 'decimal:2',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
