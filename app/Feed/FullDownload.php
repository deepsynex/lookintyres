<?php

namespace App\Feed;

use Illuminate\Support\Facades\File;

/**
 * Pre-built gzip of the whole catalogue for one field set (PLAN §3.1, §6.3 "Full catalogue").
 * File: feed-cache/{snapshot}/full-{fieldsHash}.json.gz  – served with no per-request CPU.
 * Companies with per-company field changes get their own file, built on first request
 * and cached until the next feed build (the snapshot dir is replaced).
 */
class FullDownload
{
    public function __construct(private readonly SnapshotStore $store) {}

    public function path(string $snapshotId, FieldSet $fields): string
    {
        return $this->store->dir($snapshotId).'/full-'.$fields->hash().'.json.gz';
    }

    public function ensure(FeedRepository $repo, FieldSet $fields): string
    {
        $path = $this->path($repo->id(), $fields);
        if (! is_file($path)) {
            $this->build($repo->id(), $repo->products(), $repo->columns(), $fields, $repo->updatedAt());
        }

        return $path;
    }

    /** @param array<string, list<mixed>> $products packed rows  @param array<string, int> $cols */
    public function build(string $snapshotId, array $products, array $cols, FieldSet $fields, ?string $updatedAt): string
    {
        $path = $this->path($snapshotId, $fields);
        File::ensureDirectoryExists(dirname($path));
        $tmp = $path.'.'.getmypid().'.tmp';
        $t = new Transformer($fields, $cols, includeStocks: $fields->has('stocks'));
        $flags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION;

        $gz = gzopen($tmp, 'wb6');
        gzwrite($gz, '{"data":[');
        $first = true;
        $buf = '';
        foreach ($products as $row) {
            $buf .= ($first ? '' : ',').json_encode($t->product($row), $flags);
            $first = false;
            if (strlen($buf) > 262144) {
                gzwrite($gz, $buf);
                $buf = '';
            }
        }
        gzwrite($gz, $buf);
        gzwrite($gz, '],"meta":'.json_encode([
            'total' => count($products),
            'feed_updated_at' => $updatedAt,
            'fields' => $fields->keys(),
        ], $flags).'}');
        gzclose($gz);
        rename($tmp, $path);

        return $path;
    }
}
