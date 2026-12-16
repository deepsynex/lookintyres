<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One entry of a product's stock / price history (table product_price_log): the values after a
 * feed build changed the stock or a price, or when the product first appeared. Written by
 * App\Feed\FeedDatabaseSync; never edited.
 */
class ProductPriceLog extends Model
{
    public const UPDATED_AT = null;

    /** The logged columns => the products column each one is read from. */
    public const FIELDS = ['stock' => 'stock_total', 'wprice' => 'wprice', 'sprice' => 'sprice', 'sprice1' => 'sprice1', 'cprice' => 'cprice', 'cprice1' => 'cprice1'];

    protected $table = 'product_price_log';

    protected $guarded = [];

    protected function casts(): array
    {
        return ['stock' => 'float', 'wprice' => 'float', 'sprice' => 'float', 'sprice1' => 'float', 'cprice' => 'float', 'cprice1' => 'float'];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
