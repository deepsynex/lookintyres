<?php

use App\Support\SchedulerHeartbeat;
use Illuminate\Support\Facades\Schedule;

/*
| Shared hosting has no Supervisor: ONE cron entry drives everything (PLAN §14):
|   * * * * * cd /home/<account>/item-api && php artisan schedule:run >> /dev/null 2>&1
| Locally: `composer run dev` runs `php artisan schedule:work`.
*/

// Heartbeat: proves the server's cron job runs (shown as "Scheduler last ran" in /api/v1/health and the dashboard).
Schedule::call(fn () => SchedulerHeartbeat::beat())->everyMinute()->name('scheduler:heartbeat');

// Feed snapshot every 5 minutes, at :02, :07, :12 … — 2 minutes after the export's 5-minute uploads, so the files
// are complete. Cheap when nothing changed; identical re-uploads are skipped (content compared).
Schedule::command('feed:build')->cron('2-59/5 * * * *')->withoutOverlapping(10)->runInBackground();

// Queue (imports, exports, emails) without Supervisor.
Schedule::command('queue:work --stop-when-empty --max-time=50 --tries=3')->everyMinute()->withoutOverlapping(2);

// Stock held by pending orders older than RESERVE_RELEASE_MINUTES (.env) is released.
Schedule::command('orders:release-reservations')->everyMinute()->withoutOverlapping(5);

// Alerts: feed stale > 90 min, database size.
Schedule::command('alerts:check')->everyTenMinutes();

// Reports.
Schedule::command('usage:summarize')->dailyAt('00:15');

// Maintenance.
Schedule::command('geoip:update')->monthlyOn(5, '03:00');
Schedule::command('logs:archive')->monthlyOn(2, '02:30');
Schedule::call(fn () => collect(glob(storage_path('app/private/exports/*')) ?: [])
    ->filter(fn ($f) => filemtime($f) < now()->subDays(7)->timestamp)->each(fn ($f) => @unlink($f)))
    ->dailyAt('03:30')->name('exports:cleanup');

// Backups (database + .env), kept 14 days (§11).
Schedule::command('backup:clean')->dailyAt('01:00');
Schedule::command('backup:run')->dailyAt('01:30'); // database + .env (config/backup.php)
