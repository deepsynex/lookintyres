<?php

namespace App\Console\Commands;

use App\Feed\FeedDatabaseSync;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Throwable;

#[Signature('feed:sync-db {--fields-only : Only update the automatic-build fields (config feed.auto_db_fields) instead of a full copy}')]
#[Description('Copy the current feed snapshot into the products and stocks tables (also runs after every feed build)')]
class FeedSyncDb extends Command
{
    public function handle(FeedDatabaseSync $sync): int
    {
        if (! $sync->ready()) {
            $this->error('The products / stocks tables do not exist yet: run the migrations first.');

            return self::FAILURE;
        }
        try {
            $r = $sync->sync(full: ! $this->option('fields-only'));
        } catch (Throwable $e) {
            $this->error('Copy failed: '.$e->getMessage());

            return self::FAILURE;
        }
        $this->info(sprintf('Snapshot %s: %s (%d ms)', $r['snapshot_id'], $sync->summary($r), $r['ms']));

        return self::SUCCESS;
    }
}
