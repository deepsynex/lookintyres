<?php

namespace App\Console\Commands;

use App\Support\ReservedStock;
use Illuminate\Console\Command;

/**
 * Releases the stock held by pending orders older than RESERVE_RELEASE_MINUTES (.env). Runs every
 * minute from the scheduler (routes/console.php). The orders stay pending.
 */
class ReleaseReservations extends Command
{
    protected $signature = 'orders:release-reservations {--minutes= : Override RESERVE_RELEASE_MINUTES}';

    protected $description = 'Release the stock held by pending orders older than RESERVE_RELEASE_MINUTES';

    public function handle(): int
    {
        $minutes = (int) ($this->option('minutes') ?? config('api.reserve_release_minutes', 0));
        if ($minutes <= 0) {
            $this->info('Automatic release is off (RESERVE_RELEASE_MINUTES = 0).');

            return self::SUCCESS;
        }
        $n = ReservedStock::releaseExpired($minutes);
        $this->info("Released the stock of {$n} pending order(s) older than {$minutes} minutes.");

        return self::SUCCESS;
    }
}
