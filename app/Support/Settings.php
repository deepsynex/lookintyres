<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Throwable;

/**
 * Key/value settings editable in Admin → Settings (PLAN §4.2 "settings").
 * Values are cached; every write clears the cache.
 */
class Settings
{
    public const DEFAULTS = [
        'currency' => 'AED',
        'support_email' => 'alice@klever.ae',
        'support_phone' => null,
        'support_hours' => null,
        'alert_email' => 'alice@klever.ae',
        'feed_product_path' => null,   // null = use config/feed.php
        'feed_stock_path' => null,
        'max_row_drop' => null,        // fraction, e.g. 0.5
        'abuse_guard_enabled' => true,
        'abuse_guard_per_minute' => 300,
        'snapshot_format' => null,     // php | serialize
        'db_quota_mb' => 1024,
        'log_archive_enabled' => false,
    ];

    private static ?array $memo = null;

    public static function all(): array
    {
        if (self::$memo !== null) {
            return self::$memo;
        }

        try {
            $stored = Cache::rememberForever('settings.all', fn () => Schema::hasTable('settings')
                ? Setting::query()->pluck('value', 'key')->all()
                : []);
        } catch (Throwable) {
            $stored = [];
        }

        return self::$memo = array_merge(self::DEFAULTS, $stored);
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $value = self::all()[$key] ?? null;

        return $value ?? $default;
    }

    public static function set(array $values): void
    {
        foreach ($values as $key => $value) {
            Setting::query()->updateOrCreate(['key' => $key], ['value' => $value, 'updated_by' => auth('web')->id()]);
        }
        self::flush();
    }

    public static function flush(): void
    {
        Cache::forget('settings.all');
        self::$memo = null;
    }
}
