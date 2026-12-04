<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Database copy of one ITSTK.json row (a product's stock at one location / batch), refreshed after
 * every feed build (App\Feed\FeedDatabaseSync). `data` = the row exactly as in the file.
 */
class Stock extends Model
{
    public $timestamps = false;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'data' => 'array',
            'orphan' => 'boolean',
            'synced_at' => 'datetime',
        ];
    }

    /** The store (locations row). Named store() because `location` is the code column. */
    public function store(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'location_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_code', 'code');
    }
}
