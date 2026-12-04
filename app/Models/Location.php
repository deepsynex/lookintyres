<?php

namespace App\Models;

use App\Models\Concerns\TracksActor;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Schema;

/**
 * A store: stock location code from the feed (STKLOC, e.g. "001") and its name.
 * Codes are added by the feed copy (App\Feed\FeedDatabaseSync); names are set in Admin → Feed → Locations.
 */
class Location extends Model
{
    use TracksActor;

    protected $guarded = [];

    /** @var array<string, string|null>|null code => name, per request */
    private static ?array $map = null;

    protected static function booted(): void
    {
        static::saved(fn () => self::flushMap());
        static::deleted(fn () => self::flushMap());
    }

    public function stocks(): HasMany
    {
        return $this->hasMany(Stock::class);
    }

    /** @return array<string, string|null> code => name (empty before the table exists) */
    public static function map(): array
    {
        return self::$map ??= Schema::hasTable('locations')
            ? static::query()->pluck('name', 'code')->all()
            : [];
    }

    public static function flushMap(): void
    {
        self::$map = null;
    }

    public static function nameFor(?string $code): ?string
    {
        return $code === null ? null : ((self::map()[$code] ?? null) ?: null);
    }

    /** "001 · Main Store", or just the code when the store has no name yet. */
    public static function label(?string $code): ?string
    {
        $name = self::nameFor($code);

        return $name === null ? $code : $code.' · '.$name;
    }
}
