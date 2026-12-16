<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

/**
 * A mobile app login (table "company_user_tokens"): the app keeps the plain token and sends it as
 * "Authorization: Bearer <token>"; the database only has its SHA-256.
 */
class CompanyUserToken extends Model
{
    /** Tokens start with this, so a leaked one is easy to recognise. */
    public const PREFIX = 'lit_app_';

    protected $guarded = ['id'];

    protected $hidden = ['token_hash'];

    protected function casts(): array
    {
        return ['last_used_at' => 'datetime', 'expires_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(CompanyUser::class, 'company_user_id');
    }

    /**
     * Signs a device in: returns [the row, the plain token]. The plain token is shown once.
     *
     * @return array{0: self, 1: string}
     */
    public static function issue(CompanyUser $user, ?string $device = null, ?string $ip = null): array
    {
        $plain = self::PREFIX.Str::random(60);
        $days = (int) config('api.app.token_days', 0);
        $token = self::query()->create([
            'company_user_id' => $user->getKey(),
            'device_name' => $device !== null ? Str::limit(trim($device), 100, '') : null,
            'token_hash' => self::hash($plain),
            'last_used_at' => now(),
            'last_used_ip' => $ip,
            'expires_at' => $days > 0 ? now()->addDays($days) : null,
        ]);

        return [$token, $plain];
    }

    public static function hash(string $plain): string
    {
        return hash('sha256', $plain);
    }

    /** The token row for a plain token, or null when unknown or expired. */
    public static function findByPlain(?string $plain): ?self
    {
        if (! is_string($plain) || ! str_starts_with($plain, self::PREFIX)) {
            return null;
        }
        $token = self::query()->where('token_hash', self::hash($plain))->first();

        return $token && ($token->expires_at === null || $token->expires_at->isFuture()) ? $token : null;
    }
}
