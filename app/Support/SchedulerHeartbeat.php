<?php

namespace App\Support;

use Illuminate\Support\Carbon;

/**
 * "Scheduler last ran" — proves the server's cron job (php artisan schedule:run every minute) works.
 * The scheduler stamps a small file every minute; the feed check stamps its own time. Files, not the
 * database or cache, so it works even if those are misconfigured.
 */
final class SchedulerHeartbeat
{
    /** Older than this = the scheduler is not running. */
    public const LATE_AFTER_MINUTES = 3;

    public static function beat(string $what = 'scheduler'): void
    {
        @file_put_contents(self::path($what), now()->toIso8601String(), LOCK_EX);
    }

    public static function lastRun(string $what = 'scheduler'): ?Carbon
    {
        $value = @file_get_contents(self::path($what));

        return $value ? Carbon::parse(trim($value)) : null;
    }

    public static function running(): bool
    {
        $last = self::lastRun();

        return $last !== null && $last->diffInMinutes(now(), true) <= self::LATE_AFTER_MINUTES;
    }

    private static function path(string $what): string
    {
        $dir = storage_path('app/private/heartbeat');
        if (! is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }

        return $dir.'/'.preg_replace('/[^a-z0-9_-]/', '', $what).'.txt';
    }
}
