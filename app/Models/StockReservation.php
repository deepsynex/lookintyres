<?php

namespace App\Models;

use App\Models\Concerns\TracksActor;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Stock held for an order line at one store (table "stock_reservations"): "held" while the order is
 * open, "released" when it is completed or cancelled. Written by App\Support\ReservedStock.
 */
class StockReservation extends Model
{
    use TracksActor;

    public const HELD = 'held';

    public const RELEASED = 'released';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
            'released_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(OrderItem::class, 'order_item_id');
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'location_id');
    }
}
