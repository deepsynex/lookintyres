<?php

namespace App\Console\Commands;

use App\Feed\FeedRepository;
use App\Support\AdminAlert;
use App\Support\DatabaseSize;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Number;

#[Signature('alerts:check')]
#[Description('Email the admin when the feed is stale (> 90 min) or the database passes 70% of its quota (PLAN §11)')]
class HealthAlerts extends Command
{
    public function handle(FeedRepository $feed): int
    {
        $built = $feed->updatedAt();
        $age = $built ? (int) Carbon::parse($built)->diffInMinutes(now(), true) : null;
        if ($age === null || $age > (int) config('feed.stale_after_minutes', 90)) {
            AdminAlert::send('Feed not updated', $built
                ? "The item feed was last updated $age minutes ago ($built). Check the FTP upload and Admin → Feed builds."
                : 'No feed snapshot has been built yet.');
        }

        Cache::forget('db-size');
        $db = DatabaseSize::measure();
        if ($db['percent'] >= 70) {
            AdminAlert::send('Database size warning', 'The database uses '.Number::fileSize($db['bytes']).' ('.$db['percent'].'% of the '.Number::fileSize($db['quota']).' quota). Consider turning on the log archive in Settings.', 1440);
        }
        $this->info('ok');

        return self::SUCCESS;
    }
}
