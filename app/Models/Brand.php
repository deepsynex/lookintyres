<?php

namespace App\Models;

use App\Models\Concerns\TracksActor;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

/** A tyre brand: the code used in the feed (ITBRND, e.g. "BR") and its full name ("BRIDGESTONE"). */
class Brand extends Model
{
    use TracksActor;

    protected $fillable = ['code', 'name', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    /** @var array<string, string>|null code => name, loaded once per request */
    private static ?array $map = null;

    protected static function booted(): void
    {
        // the Shop reads the cached list: forget it after every change made in the admin
        static::saved(fn () => self::flushMap());
        static::deleted(fn () => self::flushMap());
    }

    /**
     * Every brand as code => full name. Empty while the brands table does not exist yet (the codes
     * are then shown as they are).
     *
     * @return array<string, string>
     */
    public static function map(): array
    {
        return self::$map ??= Schema::hasTable('brands') ? static::query()->pluck('name', 'code')->all() : [];
    }

    /** Forget the loaded list (after the table changes). */
    public static function flushMap(): void
    {
        self::$map = null;
        self::$disabled = null;
    }

    /** Full name for a feed brand code, or null when the code is not in the list. */
    public static function nameFor(?string $code): ?string
    {
        return $code === null ? null : (self::map()[trim($code)] ?? null);
    }

    /** What to show for a brand code: its full name, or the code itself when it is not in the list. */
    public static function label(?string $code): ?string
    {
        $code = $code === null ? null : trim($code);

        return $code === null || $code === '' ? null : (self::nameFor($code) ?? $code);
    }

    /** @var list<string>|null codes switched off in the admin, per request */
    private static ?array $disabled = null;

    /**
     * Codes switched off in Admin → Settings → Brands: hidden from customers (Shop, cart, checkout).
     * Empty before the column exists.
     *
     * @return list<string>
     */
    public static function disabledCodes(): array
    {
        return self::$disabled ??= Schema::hasColumn('brands', 'is_active')
            ? static::query()->where('is_active', false)->pluck('code')->map(fn ($c) => (string) $c)->all()
            : [];
    }

    public static function isDisabled(?string $code): bool
    {
        return $code !== null && in_array(trim($code), self::disabledCodes(), true);
    }
}
