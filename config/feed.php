<?php

/*
|--------------------------------------------------------------------------
| Item feed (PLAN §3)
|--------------------------------------------------------------------------
| With FEED_API_URL + FEED_API_TOKEN in .env, every build first downloads the
| product table (ITMAST) and the stock table (ITSTK) from the ERP API into the
| two files below, then builds from them (see 'api'). Without them:
| upload the product + stock JSON files (FTP), put their paths in .env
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

    // ERP API as the feed source (App\Feed\FeedApiSource): GET {url}/{table}?{query}&_limit=&_page=
    // with the Bearer token, every page, saved as the two files above. Empty url or token = FTP files.
    'api' => [
        'url' => env('FEED_API_URL'),     // https://lookintyre.klever.ae/api/data
        'token' => env('FEED_API_TOKEN'), // .env only, never in git
        'product_table' => env('FEED_API_PRODUCT_TABLE', 'ITMAST'),
        'product_query' => env('FEED_API_PRODUCT_QUERY', 'ITGRP=TYRE'), // tyres only; empty = every item group
        'stock_table' => env('FEED_API_STOCK_TABLE', 'ITSTK'),
        'stock_query' => env('FEED_API_STOCK_QUERY', ''),
        'page_size' => (int) env('FEED_API_PAGE_SIZE', 2000), // rows per page (the API allows up to 5000)
        'timeout' => (int) env('FEED_API_TIMEOUT', 120),     // seconds per page
        'retry_ms' => 2000,                                    // wait between tries (lost connection, server error)
    ],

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
