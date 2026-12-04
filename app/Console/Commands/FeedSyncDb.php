<?php

namespace App\Console\Commands;

use App\Feed\FeedDatabaseSync;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Throwable;

#[Signature('feed:sync-db')]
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
            $r = $sync->sync();
        } catch (Throwable $e) {
            $this->error('Copy failed: '.$e->getMessage());

            return self::FAILURE;
        }
        $this->info(sprintf('Copied snapshot %s: %d products, %d stock rows (%d old products removed) in %d ms.',
            $r['snapshot_id'], $r['products'], $r['stocks'], $r['removed'], $r['ms']));

        return self::SUCCESS;
    }
}
