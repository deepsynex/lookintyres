<?php

namespace App\Support;

use Carbon\CarbonInterface;
use DateTimeZone;
use Filament\Support\Facades\FilamentTimezone;
use Illuminate\Support\Carbon;

/**
 * Display times in the signed-in user's time zone (their profile setting, else config app.timezone).
 * Data is always stored in the app time zone; only the display changes.
 */
class UserTime
{
    /** @return array<string, string> "Asia/Dubai" => "Asia/Dubai (UTC+04:00)", grouped order by identifier */
    public static function options(): array
    {
        $now = Carbon::now();
        $out = [];
        foreach (DateTimeZone::listIdentifiers() as $tz) {
            $out[$tz] = str_replace('_', ' ', $tz).' (UTC'.$now->copy()->setTimezone($tz)->format('P').')';
        }

        return $out;
    }

    public static function isValid(?string $tz): bool
    {
        return $tz !== null && in_array($tz, DateTimeZone::listIdentifiers(), true);
    }

    /** The zone to display in for this request. */
    public static function zone(): string
    {
        return FilamentTimezone::get();
    }

    public static function format(CarbonInterface|string|null $value, string $format = DisplayDate::DATETIME): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        return Carbon::parse($value)->setTimezone(self::zone())->format($format);
    }
}
