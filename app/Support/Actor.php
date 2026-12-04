<?php

namespace App\Support;

use App\Models\User;

/**
 * Who made a change, for the created_by / updated_by columns of the data tables:
 *   admin user id  = an admin did it (Admin panel)
 *   -1             = automatic (scheduler, feed build, artisan command, migration)
 *   null           = a customer in the portal or a website visitor (orders / carts keep the
 *                    customer in their own columns)
 */
final class Actor
{
    public const AUTOMATIC = -1;

    public static function id(): ?int
    {
        if ($id = auth('web')->id()) {
            return (int) $id;
        }
        if (auth('company')->check()) {
            return null;
        }

        return app()->runningInConsole() ? self::AUTOMATIC : null;
    }

    /** For tables: "Automatic", the admin's name, or null (shown as the placeholder). */
    public static function label(int|string|null $id): ?string
    {
        if ($id === null || $id === '') {
            return null;
        }
        if ((int) $id === self::AUTOMATIC) {
            return 'Automatic';
        }

        return self::names()[(int) $id] ?? "User #$id";
    }

    /** @var array<int, string>|null */
    private static ?array $names = null;

    private static function names(): array
    {
        return self::$names ??= User::withTrashed()->pluck('name', 'id')->all();
    }
}
