<?php

namespace App\Filament\Auth;

use App\Support\AdminAlert;
use Filament\Auth\Http\Responses\Contracts\LoginResponse;
use Filament\Auth\Pages\Login;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

/**
 * Login throttling for /admin/login and the portal /login (PLAN §11, §8.4). Two locks, both
 * counted per panel (admin and portal separately):
 *
 *  - per IP:      5 failed logins -> the IP is locked for 15 min; the next lockout within 24 h
 *                 for 1 hour, then 24 hours (repeat offenders get longer locks).
 *  - per account: 10 failed logins on one email within 24 h, from any IP -> that email is locked
 *                 for 1 hour. Unknown emails are locked the same way, so the lock never reveals
 *                 whether an account exists.
 *
 * A successful login clears the IP's counters and the account's failures; a password reset
 * unlocks the account (AppServiceProvider). Every lock sends an admin alert.
 */
class ThrottledLogin extends Login
{
    public const IP_MAX_FAILURES = 5;

    /** Failures are counted within this window. */
    public const IP_WINDOW_SECONDS = 900;

    /** 1st, 2nd, 3rd+ lockout of the same IP. */
    public const IP_LOCK_SECONDS = [900, 3600, 86400];

    /** How long earlier lockouts count towards a longer lock. */
    public const IP_STRIKE_MEMORY_SECONDS = 86400;

    public const ACCOUNT_MAX_FAILURES = 10;

    public const ACCOUNT_WINDOW_SECONDS = 86400;

    public const ACCOUNT_LOCK_SECONDS = 3600;

    /** Filament's own 5-per-minute limiter is replaced by the locks below. */
    protected function rateLimit($maxAttempts, $decaySeconds = 60, $method = null, $component = null) {}

    public function authenticate(): ?LoginResponse
    {
        $panel = self::panelId();
        $ip = $this->clientIp();
        $email = self::normaliseEmail($this->data['email'] ?? null);

        if ($wait = self::secondsLocked(self::key($panel, 'ip-lock', $ip))) {
            $this->lockedNotification('Too many failed login attempts from your network.', $wait)->send();

            return null;
        }
        if ($email !== '' && ($wait = self::secondsLocked(self::key($panel, 'account-lock', $email)))) {
            $this->recordIpFailure($panel, $ip); // trying a locked account still counts for the IP
            $this->lockedNotification('This account is temporarily locked after too many failed logins.', $wait, withReset: true)->send();

            return null;
        }

        try {
            $response = parent::authenticate();
        } catch (ValidationException $e) {
            $this->recordIpFailure($panel, $ip);
            if ($email !== '') {
                $this->recordAccountFailure($panel, $email, $ip);
            }

            throw $e;
        }

        if ($response !== null) {
            RateLimiter::clear(self::key($panel, 'ip-failures', $ip));
            Cache::forget(self::key($panel, 'ip-strikes', $ip));
            if ($email !== '') {
                RateLimiter::clear(self::key($panel, 'account-failures', $email));
            }
        }

        return $response;
    }

    /** The visitor's IP address (separate method so tests can pretend to be other IPs). */
    protected function clientIp(): string
    {
        return (string) request()->ip();
    }

    /** Unlocks an account on both panels (after a password reset, or by an admin). */
    public static function unlockAccount(?string $email): void
    {
        $email = self::normaliseEmail($email);
        foreach (['admin', 'portal'] as $panel) {
            Cache::forget(self::key($panel, 'account-lock', $email));
            RateLimiter::clear(self::key($panel, 'account-failures', $email));
        }
    }

    private function recordIpFailure(string $panel, string $ip): void
    {
        $failures = RateLimiter::hit(self::key($panel, 'ip-failures', $ip), self::IP_WINDOW_SECONDS);
        if ($failures < self::IP_MAX_FAILURES) {
            return;
        }

        $strikeKey = self::key($panel, 'ip-strikes', $ip);
        $strikes = (int) Cache::get($strikeKey, 0) + 1;
        Cache::put($strikeKey, $strikes, self::IP_STRIKE_MEMORY_SECONDS);
        $seconds = self::IP_LOCK_SECONDS[min($strikes, count(self::IP_LOCK_SECONDS)) - 1];

        self::lock(self::key($panel, 'ip-lock', $ip), $seconds);
        RateLimiter::clear(self::key($panel, 'ip-failures', $ip));

        AdminAlert::send(
            "Login locked for IP $ip ($panel)",
            sprintf('%d failed logins on the %s login page from IP %s. The IP is locked for %s (lockout #%d in the last 24 hours).',
                self::IP_MAX_FAILURES, $panel, $ip, self::duration($seconds), $strikes),
        );
    }

    private function recordAccountFailure(string $panel, string $email, string $ip): void
    {
        $failures = RateLimiter::hit(self::key($panel, 'account-failures', $email), self::ACCOUNT_WINDOW_SECONDS);
        if ($failures < self::ACCOUNT_MAX_FAILURES) {
            return;
        }

        self::lock(self::key($panel, 'account-lock', $email), self::ACCOUNT_LOCK_SECONDS);
        RateLimiter::clear(self::key($panel, 'account-failures', $email));

        AdminAlert::send(
            "Login locked for account $email ($panel)",
            sprintf('%d failed logins for %s on the %s login page within 24 hours (last from IP %s). The account is locked for %s; a password reset unlocks it.',
                self::ACCOUNT_MAX_FAILURES, $email, $panel, $ip, self::duration(self::ACCOUNT_LOCK_SECONDS)),
        );
    }

    private function lockedNotification(string $reason, int $seconds, bool $withReset = false): Notification
    {
        return Notification::make()->danger()->persistent()
            ->title('Login temporarily blocked')
            ->body($reason.' Please try again in '.self::duration($seconds).'.'
                .($withReset ? ' You can also reset your password with "Forgot password?".' : ''));
    }

    private static function lock(string $key, int $seconds): void
    {
        Cache::put($key, now()->addSeconds($seconds)->getTimestamp(), $seconds);
    }

    /** Seconds until the lock ends; 0 = not locked. */
    private static function secondsLocked(string $key): int
    {
        $until = (int) Cache::get($key, 0);

        return max(0, $until - now()->getTimestamp());
    }

    private static function key(string $panel, string $type, string $value): string
    {
        return "login:$panel:$type:".sha1($value);
    }

    private static function panelId(): string
    {
        return Filament::getCurrentPanel()?->getId() ?? 'admin';
    }

    private static function normaliseEmail(?string $email): string
    {
        return mb_strtolower(trim((string) $email));
    }

    private static function duration(int $seconds): string
    {
        return match (true) {
            $seconds >= 3600 => ($h = (int) ceil($seconds / 3600)).' hour'.($h === 1 ? '' : 's'),
            $seconds >= 60 => ($m = (int) ceil($seconds / 60)).' minute'.($m === 1 ? '' : 's'),
            default => $seconds.' second'.($seconds === 1 ? '' : 's'),
        };
    }
}
