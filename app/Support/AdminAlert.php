<?php

namespace App\Support;

use App\Mail\AdminAlertMail;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Admin alert emails (PLAN §11): feed stale > 90 min, upload rejected, build failed, DB size warning.
 * Each subject is sent at most once per hour so a broken feed doesn't flood the inbox.
 */
class AdminAlert
{
    public static function send(string $subject, string $body, int $throttleMinutes = 60): void
    {
        Log::warning("[admin-alert] $subject: $body");

        if (! Cache::add('admin-alert:'.md5($subject), 1, now()->addMinutes($throttleMinutes))) {
            return;
        }

        try {
            Mail::to(Settings::get('alert_email', 'alice@klever.ae'))->queue(new AdminAlertMail($subject, $body));
        } catch (Throwable $e) {
            report($e);
        }
    }
}
