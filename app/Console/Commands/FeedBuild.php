<?php

namespace App\Console\Commands;

use App\Feed\FeedBuilder;
use App\Support\SchedulerHeartbeat;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('feed:build {--force : Skip change detection and the upload-stability wait} {--accept-drop : Accept the file even if its row count dropped more than the safety threshold}')]
#[Description('Build the item feed snapshot from the ERP API (FEED_API_URL) or the FTP JSON files (runs every 5 minutes at :02, :07 …; unchanged data is skipped)')]
class FeedBuild extends Command
{
    public function handle(FeedBuilder $builder): int
    {
        SchedulerHeartbeat::beat('feed-check'); // "Feed check last ran"
        $result = $builder->build((bool) $this->option('force'), (bool) $this->option('accept-drop'));

        $line = sprintf('[%s] %s', $result['status'], $result['message']);
        in_array($result['status'], ['failed', 'rejected'], true) ? $this->error($line) : $this->info($line);

        return in_array($result['status'], ['failed'], true) ? self::FAILURE : self::SUCCESS;
    }
}
