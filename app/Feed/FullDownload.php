<?php

namespace App\Feed;

use App\Models\Product;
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

    /** API_OUTPUT=raw: one file for everybody with the products exactly as in the JSON file. */
    public function rawPath(string $snapshotId): string
    {
        return $this->store->dir($snapshotId).'/full-raw.json.gz';
    }

    public function ensureRaw(FeedRepository $repo): string
    {
        $path = $this->rawPath($repo->id());
        if (! is_file($path)) {
            $this->buildRaw($repo->id(), $repo->products(), $repo->columns(), $repo->updatedAt());
        }

        return $path;
    }

    /**
     * Full raw catalogue limited to products stocked at these locations (company "Locations" tab).
     *
     * @param  list<string>  $locations
     */
    public function ensureRawForLocations(FeedRepository $repo, ?array $locations, ?int $minYear = null, ?array $keys = null, ?array $names = null, ?array $edits = null, array $caps = []): string
    {
        if ($locations !== null) {
            sort($locations);
        }
        if ($keys !== null) {
            sort($keys);
        }
        $key = ($locations === null ? 'all' : implode(',', $locations)).'|'.($minYear ?? 'any').($keys === null ? '' : '|'.implode(',', $keys)).($names === null ? '' : '|n'.sha1(json_encode($names)).'|b'.sha1(json_encode(\App\Models\Brand::map()))).($edits ? '|e'.sha1(json_encode($edits)) : '');
        if ($caps !== []) {
            ksort($caps);
            $key .= '|m'.json_encode($caps);
        }
        $path = $this->store->dir($repo->id()).'/full-raw-loc2-'.substr(sha1($key), 0, 12).'.json.gz';
        if (! is_file($path)) {
            $products = $locations === null ? $repo->products() : array_intersect_key($repo->products(), $repo->codesAt($locations));
            if ($minYear !== null) {
                $yi = $repo->columns()['ITSCAT'] ?? -1;
                $products = array_filter($products, fn (array $row) => is_numeric($row[$yi] ?? null) && (float) $row[$yi] >= $minYear);
            }
            $this->buildRaw($repo->id(), $products, $repo->columns(), $repo->updatedAt(), $path, $locations, $keys, $names, $edits, $caps);
        }

        return $path;
    }

    /** @param array<string, list<mixed>> $products packed rows  @param array<string, int> $cols */
    public function buildRaw(string $snapshotId, array $products, array $cols, ?string $updatedAt, ?string $path = null, ?array $locations = null, ?array $keys = null, ?array $names = null, ?array $edits = null, array $caps = []): string
    {
        $rawIdx = $cols['_raw'] ?? null;
        $fileKeys = array_keys(array_filter($cols, fn ($i, $k) => ! str_starts_with((string) $k, '_'), ARRAY_FILTER_USE_BOTH));

        return $this->write($path ?? $this->rawPath($snapshotId), $products, function (array $row) use ($rawIdx, $fileKeys, $cols, $locations, $keys, $names, $edits, $caps) {
            if ($rawIdx !== null && is_array($row[$rawIdx] ?? null)) {
                $o = $row[$rawIdx];
            } else {
                $o = [];
                foreach ($fileKeys as $k) {
                    $o[$k] = $row[$cols[$k]] ?? null;
                }
            }
            if (($locations !== null || $caps !== []) && array_key_exists('STOCK', $o)) {
                $o['STOCK'] = FeedRepository::visibleTotal($row, $cols, $locations, $caps, $o['STOCK']); // stock at the company's locations, each store up to its max qty
            }

            if ($edits) {
                $o = array_replace($o, array_intersect_key($edits[(string) ($o['ITCODE'] ?? '')] ?? [], $o)); // fields changed in Products → Edit
            }
            if ($names !== null) {
                $o[Product::PROPOSED_KEY] = $names[(string) ($o['ITCODE'] ?? '')] ?? null; // Products → Edit
                $o[Product::BRAND_KEY] = \App\Models\Brand::nameFor(isset($o['ITBRND']) ? (string) $o['ITBRND'] : null); // full brand name
            }

            return $keys === null ? $o : array_intersect_key($o, array_flip($keys)); // the company's API fields only
        }, ['total' => count($products), 'feed_updated_at' => $updatedAt]);
    }

    /** @param array<string, list<mixed>> $products packed rows  @param array<string, int> $cols */
    public function build(string $snapshotId, array $products, array $cols, FieldSet $fields, ?string $updatedAt): string
    {
        $t = new Transformer($fields, $cols, includeStocks: $fields->has('stocks'));

        return $this->write($this->path($snapshotId, $fields), $products, fn (array $row) => $t->product($row), [
            'total' => count($products),
            'feed_updated_at' => $updatedAt,
            'fields' => $fields->keys(),
        ]);
    }

    /** Stream {"data":[…],"meta":{…}} into a gzip file, then move it into place atomically. */
    private function write(string $path, array $products, callable $map, array $meta): string
    {
        File::ensureDirectoryExists(dirname($path));
        $tmp = $path.'.'.getmypid().'.tmp';
        $flags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION;

        $gz = gzopen($tmp, 'wb6');
        gzwrite($gz, '{"data":[');
        $first = true;
        $buf = '';
        foreach ($products as $row) {
            $buf .= ($first ? '' : ',').json_encode($map($row), $flags);
            $first = false;
            if (strlen($buf) > 262144) {
                gzwrite($gz, $buf);
                $buf = '';
            }
        }
        gzwrite($gz, $buf);
        gzwrite($gz, '],"meta":'.json_encode($meta, $flags).'}');
        gzclose($gz);
        rename($tmp, $path);

        return $path;
    }
}
