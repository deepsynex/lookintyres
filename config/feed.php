<?php

/*
|--------------------------------------------------------------------------
| Item feed (PLAN §3)
|--------------------------------------------------------------------------
| Upload the product + stock JSON files (FTP), put their paths in .env
| (FEED_PRODUCT_PATH / FEED_STOCK_PATH) and the feed is built from them:
| automatically by `php artisan feed:build` (scheduler, every 5 minutes) or at
| once with Admin → Feed builds → Rebuild now.
| A path is either absolute (/home/user/feeds/product.json) or relative to
| storage/app/private (feed/product.json). .env is the only place for the
| paths; Admin → Settings shows which files are in use.
*/

return [

    'product_path' => env('FEED_PRODUCT_PATH', 'feed/product-tire-wisdom.json'),
    'stock_path' => env('FEED_STOCK_PATH', 'feed/stock-tire-wisdom.json'),

    // Private working folders (never web-accessible).
    'work_dir' => 'feed-work',
    'cache_dir' => 'feed-cache',
    'db_cache_dir' => 'feed-db-cache', // the Shop's files built from the database tables (DatabaseFeed)

    // A file is only used once its size + mtime stayed unchanged this long (§3.1 step 2).
    'stable_seconds' => (int) env('FEED_STABLE_SECONDS', 60),

    // Reject a new file when its row count drops by more than this fraction (§3.1 step 3).
    'max_row_drop' => (float) env('FEED_MAX_ROW_DROP', 0.5),

    // Snapshots kept for rollback (current + previous).
    'keep_snapshots' => 2,

    // Snapshot storage format (§3.1 step 5): "php" (OPcache, option A) or "serialize" (option B).
    'snapshot_format' => env('FEED_SNAPSHOT_FORMAT', 'php'),

    // Required keys in each file.
    'required_product_keys' => ['ITCODE', 'ITDESC', 'ITBRND'],
    'required_stock_keys' => ['ITCODE', 'STKLOC', 'STOCK'],

    // Values that mean "empty" (sent as null). OFFER "." means "no offer" (decision #25).
    'empty_value_fields' => [
        '' => '*',          // "" is empty in every field
        '.' => ['OFFER'],   // "." only in OFFER
    ],

    // Database copy (products / stocks tables): an automatic build (scheduler) only updates these
    // product fields of products already in the table, plus the stock rows; new products are added
    // in full. A manual build (Admin → Feed builds → Rebuild now, feed:build --force) copies every
    // row and field and removes products that left the feed.
    'auto_db_fields' => ['STOCK', 'SPRICE', 'SPRICE1', 'WPRICE', 'CPRICE', 'CPRICE1'],

    // Alert when the feed is older than this many minutes (§11).
    'stale_after_minutes' => 90,

    'timezone' => 'Asia/Dubai',
];
