<?php

namespace App\Models;

use App\Models\Concerns\TracksActor;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Schema;

/**
 * A store: stock location code from the feed (STKLOC, e.g. "001") and its name.
 * Codes are added by the feed copy (App\Feed\FeedDatabaseSync); names are set in Admin → Settings → Locations.
 */
class Location extends Model
{
    use TracksActor;

    protected $guarded = [];

    protected $casts = ['is_active' => 'boolean'];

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
        self::$disabled = null;
    }

    public static function nameFor(?string $code): ?string
    {
        return $code === null ? null : ((self::map()[$code] ?? null) ?: null);
    }

    /** What a store is called on screen: its name ("Main Store"), never the code; the code only when it has no name yet. */
    public static function label(?string $code): ?string
    {
        $name = self::nameFor($code);

        return $name ?? $code;
    }

    /** @var list<string>|null codes switched off in the admin, per request */
    private static ?array $disabled = null;

    /**
     * Codes switched off in Admin → Settings → Locations: hidden from customers (Shop, cart, checkout).
     * Empty before the column exists.
     *
     * @return list<string>
     */
    public static function disabledCodes(): array
    {
        return self::$disabled ??= Schema::hasColumn('locations', 'is_active')
            ? static::query()->where('is_active', false)->pluck('code')->map(fn ($c) => (string) $c)->all()
            : [];
    }

    public static function isDisabled(?string $code): bool
    {
        return $code !== null && in_array(trim($code), self::disabledCodes(), true);
    }
}
