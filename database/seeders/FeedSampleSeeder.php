<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

/**
 * Copies the sample JSON into the feed folder so every developer has the same data (PLAN §10.4).
 *   php artisan db:seed --class=FeedSampleSeeder
 * Source: database/sample-feed/*.json (or FEED_SAMPLE_DIR).
 */
class FeedSampleSeeder extends Seeder
{
    public function run(): void
    {
        $src = env('FEED_SAMPLE_DIR', database_path('sample-feed'));
        $dest = storage_path('app/private/feed');
        File::ensureDirectoryExists($dest);

        foreach ([config('feed.product_path'), config('feed.stock_path')] as $rel) {
            $name = basename($rel);
            if (! is_file("$src/$name")) {
                $this->command?->warn("Sample file missing: $src/$name");

                continue;
            }
            copy("$src/$name", storage_path('app/private/'.$rel));
            $this->command?->info("Copied $name");
        }
    }
}
