<?php

namespace App\Feed;

/** Snapshot files built from the database tables (DatabaseFeed), kept apart from the feed snapshots. */
class DatabaseSnapshotStore extends SnapshotStore
{
    public function root(): string
    {
        return storage_path('app/private/'.config('feed.db_cache_dir', 'feed-db-cache'));
    }
}
