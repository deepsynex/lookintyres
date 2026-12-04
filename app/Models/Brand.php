<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** A tyre brand: the code used in the feed (ITBRND, e.g. "BR") and its full name ("BRIDGESTONE"). */
class Brand extends Model
{
    protected $fillable = ['code', 'name'];

    /** Full name for a feed brand code, or null when the code is not in the list. */
    public static function nameFor(?string $code): ?string
    {
        return $code === null ? null : static::query()->where('code', trim($code))->value('name');
    }
}
