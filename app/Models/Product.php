<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Database copy of one ITMAST.json product, refreshed after every feed build (App\Feed\FeedDatabaseSync).
 * Read-only for the app: the next build overwrites any change. `data` = the row exactly as in the file.
 */
class Product extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'data' => 'array',
            'synced_at' => 'datetime',
        ];
    }

    public function stocks(): HasMany
    {
        return $this->hasMany(Stock::class, 'product_code', 'code');
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'brand_code', 'code');
    }
}
