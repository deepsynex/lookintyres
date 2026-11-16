<?php

namespace App\Filament\Auth;

use Filament\Auth\Http\Responses\Contracts\LoginResponse;
use Filament\Auth\Pages\Login;

/**
 * Login throttling (PLAN §11, §8.4): 5 tries, then a 15-minute lockout.
 * Successful logins reset the counter. Used by both /admin and the portal (/login).
 */
class ThrottledLogin extends Login
{
    public const MAX_ATTEMPTS = 5;

    public const LOCKOUT_SECONDS = 900;

    protected function rateLimit($maxAttempts, $decaySeconds = 60, $method = null, $component = null)
    {
        parent::rateLimit(self::MAX_ATTEMPTS, self::LOCKOUT_SECONDS, 'authenticate', $component ?? static::class);
    }

    public function authenticate(): ?LoginResponse
    {
        $response = parent::authenticate();
        if ($response !== null) {
            $this->clearRateLimiter('authenticate', static::class);
        }

        return $response;
    }
}
