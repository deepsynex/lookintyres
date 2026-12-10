<?php

namespace App\Models;

use App\Models\Concerns\TracksActor;
use App\Support\ReservedStock;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Schema;

/**
 * One line of a customer's shopping cart (table "carts"). Totals are worked out from quantity, price and VAT.
 * The line holds its quantity from other customers at "stores" (App\Support\ReservedStock).
 */
class CartItem extends Model
{
    use TracksActor;

    protected $table = 'carts';

    protected $guarded = ['id'];

    private static ?bool $hasStores = null;

    protected static function booted(): void
    {
        static::saved(fn () => ReservedStock::forgetCarts());
        static::deleted(fn () => ReservedStock::forgetCarts());
    }

    /** Is carts.stores there (migration run)? */
    public static function holdsStores(): bool
    {
        return self::$hasStores ??= Schema::hasColumn('carts', 'stores');
    }

    protected function casts(): array
    {
        return ['quantity' => 'decimal:2', 'stores' => 'array', 'unit_price' => 'decimal:2', 'tax_percent' => 'decimal:2'];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'customer_id');
    }

    public function subtotal(): float
    {
        return round((float) $this->quantity * (float) $this->unit_price, 2);
    }

    public function taxAmount(): float
    {
        return round($this->subtotal() * (float) $this->tax_percent / 100, 2);
    }

    public function total(): float
    {
        return round($this->subtotal() + $this->taxAmount(), 2);
    }
}
