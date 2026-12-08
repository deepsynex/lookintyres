<?php

namespace App\Support;

use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

/**
 * The one date format shown everywhere (admin, portal, emails, exports): "08 Dec 2026",
 * with the time "08 Dec 2026, 02:30 PM". Filament tables, detail pages and date pickers
 * use these by default (AppServiceProvider). Stored values and API output stay Y-m-d.
 */
final class DisplayDate
{
    public const DATE = 'd M Y';

    public const DATETIME = 'd M Y, h:i A';

    public const DATETIME_SECONDS = 'd M Y, h:i:s A';

    public const TIME = 'h:i A';

    public const TIME_SECONDS = 'h:i:s A';

    /** "08 Dec 2026" (null when empty). */
    public static function date(CarbonInterface|string|null $value): ?string
    {
        return self::format($value, self::DATE, false);
    }

    /** "08 Dec 2026, 02:30 PM" in the signed-in user's time zone (null when empty). */
    public static function dateTime(CarbonInterface|string|null $value, bool $seconds = false): ?string
    {
        return self::format($value, $seconds ? self::DATETIME_SECONDS : self::DATETIME, true);
    }

    private static function format(CarbonInterface|string|null $value, string $format, bool $userZone): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }
        $date = $value instanceof CarbonInterface ? $value->copy() : Carbon::parse($value);

        return ($userZone ? $date->setTimezone(UserTime::zone()) : $date)->format($format);
    }
}
