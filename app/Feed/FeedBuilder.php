<?php

namespace App\Feed;

use App\Models\FeedBuild;
use App\Support\AdminAlert;
use App\Support\Settings;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Number;
use Throwable;

/**
 * Builds a checked, complete snapshot from the FTP files (PLAN §3.1).
 *
 *  1. change detection (size + mtime)        – almost every run stops here
 *  2. wait for the upload to finish           – unchanged for `stable_seconds`, then copy, then verify the copy
 *  3. validate                                – JSON array, required keys, row-drop safety threshold
 *  4. build                                   – normalise, group stock, facets, search text, full downloads
 *  5. write snapshot                          – new directory
 *  6. switch atomically                       – pointer file rename; prune old snapshots (keep 2)
 *  7. record                                  – feed_builds row
 */
class FeedBuilder
{
    /** Product file keys that are never exposed (decision #1: the stock file is the truth). */
    private const IGNORED_PRODUCT_KEYS = ['STOCK'];

    private const FACET_KEYS = ['ITBRND', 'ITORGN', 'ITORIGIN', 'ITSIZE', 'WIDTH', 'RATIO', 'DIAMETER', 'OFFER', 'ITCATE', 'ITGRP'];

    private const RANGE_KEYS = ['WEBPRICE', 'FITTPRICE', 'SPRICE', 'SPRICE1', 'RATE', 'WAVRG', 'PERC'];

    public function __construct(private readonly SnapshotStore $store, private readonly FeedRepository $repo, private readonly FeedApiSource $api) {}

    /** Product file from .env FEED_PRODUCT_PATH (absolute, or relative to storage/app/private). */
    public function productPath(): string
    {
        return self::resolvePath((string) config('feed.product_path'));
    }

    /** Stock file from .env FEED_STOCK_PATH (absolute, or relative to storage/app/private). */
    public function stockPath(): string
    {
        return self::resolvePath((string) config('feed.stock_path'));
    }

    /**
     * "/home/user/feeds/product.json" or "C:\feeds\product.json" is used as-is;
     * "feed/product.json" means storage/app/private/feed/product.json.
     */
    public static function resolvePath(string $path): string
    {
        $path = trim($path);

        return preg_match('#^([/\\\\]|[A-Za-z]:[/\\\\])#', $path) === 1
            ? $path
            : storage_path('app/private/'.ltrim($path, '/\\'));
    }

    /**
     * @param  bool  $force  skip change detection + stability wait ("Rebuild now")
     * @param  bool  $acceptDrop  bypass the row-drop safety threshold (admin override)
     * @return array{status: string, message: string, build?: FeedBuild}
     */
    public function build(bool $force = false, bool $acceptDrop = false, ?int $userId = null): array
    {
        $lock = cache()->lock('feed:build', 600);
        if (! $lock->get()) {
            return ['status' => 'locked', 'message' => 'Another build is running.'];
        }

        try {
            return $this->run($force, $acceptDrop, $userId);
        } finally {
            $lock->release();
        }
    }

    private function run(bool $force, bool $acceptDrop, ?int $userId): array
    {
        $started = hrtime(true);
        FeedRepository::ensureMemory('512M'); // measured peak ≈ 230 MB on the 12.5 MB sample
        @set_time_limit(300);
        $pFile = $this->productPath();
        $sFile = $this->stockPath();

        // 0. ERP API as the source: download both tables into the two files first (a file is only
        //    replaced when every page arrived and its content changed), then build from them as usual
        $fromApi = $this->api->enabled();
        if ($fromApi) {
            $fetch = $this->api->fetch($pFile, $sFile);
            if ($fetch['status'] === 'failed') {
                return $this->once('api:'.$fetch['message'], 'failed', $fetch['message'], [], $userId);
            }
        }
        clearstatcache();

        if (! is_file($pFile) || ! is_file($sFile)) {
            $missing = array_filter([
                is_file($pFile) ? null : 'the product file '.basename($pFile).' at '.$pFile.' (FEED_PRODUCT_PATH in .env)',
                is_file($sFile) ? null : 'the stock file '.basename($sFile).' at '.$sFile.' (FEED_STOCK_PATH in .env)',
            ]);

            return $this->once('missing:'.implode('|', $missing), 'failed', 'Feed file not found: '.implode('; ', $missing).'.', [], $userId);
        }

        $sig = $this->signature($pFile, $sFile);
        $state = $this->state();

        // 1. change detection
        if (! $force && ($state['built'] ?? null) === $sig['key']) {
            return ['status' => 'unchanged', 'message' => 'No change since the last build.'];
        }
        // same bytes uploaded again (only the file date changed): nothing to rebuild
        if (! $force && isset($state['built_hash']) && $sig['p_size'].':'.$sig['s_size'] === ($state['built_sizes'] ?? null)
            && $this->contentHash($pFile, $sFile) === $state['built_hash']) {
            $this->saveState(['built' => $sig['key']] + $state);

            return ['status' => 'unchanged', 'message' => 'Same files uploaded again; no change since the last build.'];
        }
        if (! $force && ($state['rejected'] ?? null) === $sig['key']) {
            return ['status' => 'unchanged', 'message' => 'This upload was already rejected; waiting for a new one.'];
        }

        // 2. stability: size + mtime unchanged for N seconds (across cron runs). Files last written more
        //    than N seconds ago are finished already, so they build on this run (no extra 5-minute wait).
        //    Files saved from the API are complete already (written in full, then renamed into place).
        $settled = $fromApi || now()->timestamp - max($sig['p_mtime'], $sig['s_mtime']) >= (int) config('feed.stable_seconds');
        if (! $force && ! $settled) {
            if (($state['pending']['key'] ?? null) !== $sig['key']) {
                $this->saveState(['pending' => ['key' => $sig['key'], 'since' => now()->timestamp]] + $state);

                return ['status' => 'waiting', 'message' => 'New upload detected; waiting for it to finish.'];
            }
            $waited = now()->timestamp - (int) $state['pending']['since'];
            if ($waited < (int) config('feed.stable_seconds')) {
                return ['status' => 'waiting', 'message' => "Upload stable for {$waited}s; waiting."];
            }
        }

        // ... then copy to a private work folder and build only from the copy
        $work = storage_path('app/private/'.config('feed.work_dir'));
        File::ensureDirectoryExists($work);
        $pCopy = "$work/product.json";
        $sCopy = "$work/stock.json";
        foreach (['product' => [$pFile, $pCopy], 'stock' => [$sFile, $sCopy]] as $what => [$from, $to]) {
            if (! @copy($from, $to)) {
                $why = error_get_last()['message'] ?? 'unknown error';

                return $this->record('failed', $sig, "Could not copy the $what file ".$this->fileLabel($from).' to the work folder '.$this->fileLabel($work).": $why", [], $userId);
            }
        }
        clearstatcache();
        if ($this->signature($pFile, $sFile)['key'] !== $sig['key'] || filesize($pCopy) !== $sig['p_size'] || filesize($sCopy) !== $sig['s_size']) {
            return ['status' => 'waiting', 'message' => 'File changed during copy; will retry.'];
        }

        try {
            // 3. validate
            $products = $this->decode($pCopy, 'product', $pFile);
            $stock = $this->decode($sCopy, 'stock', $sFile);
            $this->requireKeys($products, config('feed.required_product_keys'), 'product', $pFile);
            $this->requireKeys($stock, config('feed.required_stock_keys'), 'stock', $sFile);

            $prev = $this->repo->meta();
            $maxDrop = (float) (Settings::get('max_row_drop') ?? config('feed.max_row_drop'));
            if (! $acceptDrop && $prev) {
                foreach (['product' => [count($products), $prev['product_rows'] ?? 0, $pFile], 'stock' => [count($stock), $prev['stock_rows_read'] ?? 0, $sFile]] as $what => [$now, $before, $file]) {
                    if ($before > 0 && $now < $before * (1 - $maxDrop)) {
                        $this->saveState(['rejected' => $sig['key']] + $this->state());
                        $msg = sprintf('Rejected the %s file %s: %s rows vs %s in the current snapshot (drop of %d%%, limit %d%%). Still serving the last good snapshot. Use "Rebuild now" with "accept the drop" if this is correct.',
                            $what, $this->fileLabel($file), number_format($now), number_format($before), (int) round((1 - $now / $before) * 100), $maxDrop * 100);
                        AdminAlert::send('Feed upload rejected', $msg);

                        return $this->record('rejected', $sig, $msg, ['product_rows' => count($products), 'stock_rows' => count($stock)], $userId);
                    }
                }
            }

            // 4. build
            $built = $this->transform($products, $stock);
            unset($products, $stock);

            // 5. write snapshot (new directory)
            $hash = substr(hash_file('sha1', $pCopy).hash_file('sha1', $sCopy), 0, 8).substr(sha1($sig['key']), 0, 8);
            $id = now()->format('Ymd_His').'_'.substr($hash, 0, 8);
            [$cols, $rows] = self::pack($built['products']);
            unset($built['products']);
            $this->store->writeArray($id, 'products', ['c' => $cols, 'r' => $rows]);
            $this->store->writeArray($id, 'stock', array_map(
                fn ($s) => [$s['ITCODE'], $s['STKLOC'], $s['STOCK'], $s['_orphan'], $s['_raw']],
                $built['stock'],
            ));
            $this->store->writeJson($id, 'facets', $built['facets']);
            $meta = $built['counts'] + [
                'id' => $id,
                'hash' => $hash,
                'built_at' => now()->toIso8601String(),
                'product_file' => basename($pFile),
                'product_size' => $sig['p_size'],
                'product_mtime' => date(DATE_ATOM, $sig['p_mtime']),
                'stock_file' => basename($sFile),
                'stock_size' => $sig['s_size'],
                'stock_mtime' => date(DATE_ATOM, $sig['s_mtime']),
                'format' => $this->store->format(),
            ];
            $this->store->writeJson($id, 'meta', $meta);

            // pre-build the full catalogue download (§3.1)
            $downloads = new FullDownload($this->store);
            if (config('api.output') === 'raw') {
                $downloads->buildRaw($id, $rows, $cols, $meta['built_at']);
            } else {
                $downloads->build($id, $rows, $cols, FieldSet::all(), $meta['built_at']);
            }

            // 6. switch atomically, keep the last N
            $this->store->switchTo($id, $hash);
            $this->store->prune((int) config('feed.keep_snapshots', 2));
            $this->repo->refresh();
            $this->saveState(['built' => $sig['key'], 'built_hash' => $this->contentHash($pCopy, $sCopy), 'built_sizes' => $sig['p_size'].':'.$sig['s_size']]);
            @unlink($pCopy);
            @unlink($sCopy);

            $ms = (int) ((hrtime(true) - $started) / 1e6);

            // 7. copy into the products / stocks tables (never fails the build):
            //    manual build (force) = every row and field, automatic = only the listed fields
            $dbNote = $this->copyToDatabase(full: $force);

            // 8. record
            return $this->record('built', $sig, sprintf('Built %s: %d products, %d stock rows.', $id, $built['counts']['product_rows'], $built['counts']['stock_rows']).$dbNote, [
                'snapshot_id' => $id,
                'snapshot_hash' => $hash,
                'product_rows' => $built['counts']['product_rows'],
                'stock_rows' => $built['counts']['stock_rows'],
                'skipped_rows' => $built['counts']['skipped_stock_rows'] + $built['counts']['skipped_product_rows'],
                'orphan_stock' => $built['counts']['orphan_stock_codes'],
                'build_ms' => $ms,
            ], $userId);
        } catch (InvalidFeedException $e) {
            // Incomplete / broken upload: ignore, retry on the next run (§3.1 step 2).
            return $this->once('invalid:'.$sig['key'], 'skipped', $e->getMessage(), $sig, $userId);
        } catch (Throwable $e) {
            report($e);
            $msg = sprintf('Build failed while processing %s and %s: %s (%s in %s line %d).',
                $this->fileLabel($pFile), $this->fileLabel($sFile), $e->getMessage(), class_basename($e), $this->fileLabel($e->getFile()), $e->getLine());
            AdminAlert::send('Feed build failed', $msg);

            return $this->record('failed', $sig, $msg, [], $userId);
        }
    }

    /**
     * Normalise and index (§3.1 step 4). Public for tests.
     *
     * @return array{products: array, stock: array, facets: array, counts: array}
     */
    public function transform(array $products, array $stock): array
    {
        $emptyAll = [''];
        $emptyOffer = ['', '.'];

        // group stock by ITCODE
        $byCode = [];
        $stockOut = [];
        $skippedStock = 0;
        $warehouses = [];
        foreach ($stock as $row) {
            if (! is_array($row) || ($row['ITCODE'] ?? null) === null || ($row['STKLOC'] ?? null) === null) {
                $skippedStock++; // e.g. the 12 all-null rows

                continue;
            }
            $code = (string) $row['ITCODE'];
            $wh = (string) $row['STKLOC'];
            $qty = $row['STOCK'] ?? null;
            $qty = is_numeric($qty) ? $qty + 0 : null;
            $byCode[$code][] = ['warehouse' => $wh, 'quantity' => $qty];
            $stockOut[] = ['ITCODE' => $code, 'STKLOC' => $wh, 'STOCK' => $qty, '_raw' => $row]; // _raw: the row exactly as in the file
            $warehouses[$wh] = ($warehouses[$wh] ?? 0) + 1;
        }

        $out = [];
        $skippedProducts = 0;
        $facets = array_fill_keys(self::FACET_KEYS, []);
        $ranges = [];
        foreach ($products as $row) {
            if (! is_array($row) || ! isset($row['ITCODE']) || $row['ITCODE'] === '') {
                $skippedProducts++;

                continue;
            }
            $code = (string) $row['ITCODE'];
            $p = [];
            foreach ($row as $k => $v) {
                if (in_array($k, self::IGNORED_PRODUCT_KEYS, true)) {
                    continue;
                }
                // "" (any field) and "." (OFFER) mean empty => null (decisions #9, #25)
                if (is_string($v) && in_array($v, $k === 'OFFER' ? $emptyOffer : $emptyAll, true)) {
                    $v = null;
                }
                $p[$k] = $v;
            }
            $stocks = $byCode[$code] ?? [];
            usort($stocks, fn ($a, $b) => strcmp($a['warehouse'], $b['warehouse']));
            $total = 0;
            foreach ($stocks as $s) {
                $total += $s['quantity'] ?? 0;
            }
            $p['_total'] = $total;
            $p['_stocks'] = $stocks;
            $p['_search'] = mb_strtolower(implode(' ', array_filter([
                $p['ITDESC'] ?? null, $code, $p['ITBRND'] ?? null, $p['ITCATE'] ?? null, $p['ITORIGIN'] ?? null, $p['ITGRP'] ?? null,
            ], fn ($x) => $x !== null && $x !== '')));
            $p['_raw'] = $row; // the row exactly as in the file (API_OUTPUT=raw)
            $out[$code] = $p;

            foreach (self::FACET_KEYS as $fk) {
                if (($p[$fk] ?? null) !== null) {
                    $facets[$fk][(string) $p[$fk]] = ($facets[$fk][(string) $p[$fk]] ?? 0) + 1;
                }
            }
            foreach (self::RANGE_KEYS as $rk) {
                $v = $p[$rk] ?? null;
                if (is_int($v) || is_float($v)) {
                    $ranges[$rk]['min'] = isset($ranges[$rk]) ? min($ranges[$rk]['min'], $v) : $v;
                    $ranges[$rk]['max'] = isset($ranges[$rk]['max']) ? max($ranges[$rk]['max'], $v) : $v;
                }
            }
        }

        $orphanCodes = 0;
        foreach ($byCode as $code => $_) {
            if (! isset($out[(string) $code])) {
                $orphanCodes++;
            }
        }
        foreach ($stockOut as &$s) {
            $s['_orphan'] = ! isset($out[$s['ITCODE']]);
        }
        unset($s);

        foreach ($facets as &$values) {
            uksort($values, 'strnatcasecmp');
        }
        unset($values);
        ksort($warehouses);
        $facets['_warehouse'] = $warehouses;
        $facets['_ranges'] = $ranges;

        return [
            'products' => $out,
            'stock' => $stockOut,
            'facets' => $facets,
            'counts' => [
                'product_rows' => count($out),
                'product_rows_read' => count($products),
                'skipped_product_rows' => $skippedProducts,
                'stock_rows' => count($stockOut),
                'stock_rows_read' => count($stock),
                'skipped_stock_rows' => $skippedStock,
                'orphan_stock_codes' => $orphanCodes,
                'orphan_stock_rows' => count(array_filter($stockOut, fn ($s) => $s['_orphan'])),
                'in_stock_products' => count(array_filter($out, fn ($p) => $p['_total'] > 0)),
                'negative_stock_rows' => count(array_filter($stockOut, fn ($s) => ($s['STOCK'] ?? 0) < 0)),
                'warehouses' => array_keys($warehouses),
            ],
        ];
    }

    /**
     * Convert keyed rows to packed lists + one column map (≈4x less memory when served).
     *
     * @param  array<string, array<string, mixed>>  $products
     * @return array{0: array<string, int>, 1: array<string, list<mixed>>}
     */
    public static function pack(array $products): array
    {
        $cols = [];
        foreach ($products as $p) {
            foreach ($p as $k => $_) {
                $cols[$k] ??= count($cols);
            }
        }
        $names = array_keys($cols);
        $rows = [];
        foreach ($products as $code => $p) {
            $r = [];
            foreach ($names as $k) {
                $r[] = $p[$k] ?? null;
            }
            $rows[$code] = $r;
        }

        return [$cols, $rows];
    }

    /** Roll back to the previous snapshot (Admin → Feed Builds). */
    public function rollback(?int $userId = null): array
    {
        $current = $this->store->currentPointer()['id'] ?? null;
        $previous = collect($this->store->list())->first(fn ($id) => $id !== $current && $id < (string) $current);
        if (! $previous) {
            return ['status' => 'failed', 'message' => 'No previous snapshot available.'];
        }
        $meta = $this->store->readJson($previous, 'meta');
        $this->store->switchTo($previous, $meta['hash'] ?? substr(sha1($previous), 0, 16));
        $this->repo->refresh();
        $dbNote = $this->copyToDatabase(full: true);

        $build = FeedBuild::query()->create([
            'status' => 'rolled_back',
            'snapshot_id' => $previous,
            'snapshot_hash' => $meta['hash'] ?? null,
            'product_rows' => $meta['product_rows'] ?? null,
            'stock_rows' => $meta['stock_rows'] ?? null,
            'message' => "Rolled back from $current to $previous.".$dbNote,
            'triggered_by' => $userId,
        ]);

        return ['status' => 'rolled_back', 'message' => $build->message, 'build' => $build];
    }

    // ---------------------------------------------------------------------

    /**
     * @param  string  $file  the work copy that is read
     * @param  string  $original  the uploaded file (named in the messages)
     */
    private function decode(string $file, string $what, string $original): array
    {
        $raw = (string) file_get_contents($file);
        $name = "The $what file ".$this->fileLabel($original).' ('.Number::fileSize(strlen($raw)).')';
        $trim = rtrim($raw);
        if ($trim === '') {
            throw new InvalidFeedException("$name is empty.");
        }
        if (! str_ends_with($trim, ']')) {
            throw new InvalidFeedException("$name is incomplete: it does not end with ']' (it ends with: ".self::snippet(substr($trim, -80)).'). The upload is probably still running.');
        }
        try {
            $data = json_decode($raw, true, 64, JSON_THROW_ON_ERROR | JSON_BIGINT_AS_STRING);
        } catch (\JsonException $e) {
            throw new InvalidFeedException("$name is not valid JSON: ".$e->getMessage().'. '.(self::locateJsonError($raw) ?? 'The exact position could not be found.'));
        }
        if (! is_array($data) || ! array_is_list($data)) {
            throw new InvalidFeedException("$name must be a JSON list of rows ([ {...}, {...} ]); it starts with: ".self::snippet(substr(ltrim($raw), 0, 80)).'.');
        }
        if ($data === []) {
            throw new InvalidFeedException("$name has no rows ([]).");
        }

        return $data;
    }

    private function requireKeys(array $rows, array $keys, string $what, string $original): void
    {
        $first = null;
        foreach (array_slice($rows, 0, 50) as $row) {
            if (is_array($row) && array_diff($keys, array_keys($row)) === []) {
                return;
            }
            $first ??= is_array($row) ? $row : null;
        }
        $missing = $first === null ? $keys : array_values(array_diff($keys, array_keys($first)));
        throw new InvalidFeedException(sprintf(
            'The %s file %s is missing the required key(s) %s. Keys found in the first row: %s.',
            $what, $this->fileLabel($original), implode(', ', $missing), $first ? implode(', ', array_keys($first)) : 'none (the rows are not objects)',
        ));
    }

    /** "ITMAST.json (feed/ITMAST.json)": file name plus its path (relative to the app when inside it). */
    private function fileLabel(string $path): string
    {
        $base = str_replace('\\', '/', base_path()).'/';
        $p = str_replace('\\', '/', $path);
        $rel = str_starts_with($p, $base) ? substr($p, strlen($base)) : $p;

        return $rel === basename($p) ? $rel : basename($p).' ('.$rel.')';
    }

    /**
     * Finds the first broken row of a JSON list of flat objects: "Row 1,204 (line 1,205) is broken:
     * Syntax error. It reads: {...}". Null when the position cannot be found.
     */
    public static function locateJsonError(string $raw): ?string
    {
        $body = trim($raw);
        if (! str_starts_with($body, '[')) {
            return 'The file must start with [ but starts with: '.self::snippet(substr($body, 0, 60)).'.';
        }
        $body = substr($body, 1, -1);
        $start = strpos($raw, '[') + 1;
        $chunks = preg_split('/\}\s*,\s*\{/', $body, -1, PREG_SPLIT_OFFSET_CAPTURE) ?: [];
        $last = count($chunks) - 1;
        foreach ($chunks as $i => [$chunk, $offset]) {
            $row = ($i > 0 ? '{' : '').$chunk.($i < $last ? '}' : '');
            json_decode($row, true, 64, JSON_BIGINT_AS_STRING);
            if (json_last_error() !== JSON_ERROR_NONE) {
                $line = substr_count($raw, "\n", 0, $start + $offset) + 1;

                return sprintf('Row %s (line %s) is broken: %s. It reads: %s.', number_format($i + 1), number_format($line), json_last_error_msg(), self::snippet($row));
            }
        }

        return null;
    }

    private static function snippet(string $text, int $max = 160): string
    {
        $one = preg_replace('/\s+/', ' ', mb_convert_encoding($text, 'UTF-8', 'UTF-8')) ?? '';

        return '"'.(mb_strlen($one) > $max ? mb_substr($one, 0, $max).'…' : $one).'"';
    }

    private function signature(string $p, string $s): array
    {
        $ps = (int) @filesize($p);
        $pm = (int) @filemtime($p);
        $ss = (int) @filesize($s);
        $sm = (int) @filemtime($s);

        return ['key' => "$ps:$pm|$ss:$sm", 'p_size' => $ps, 'p_mtime' => $pm, 's_size' => $ss, 's_mtime' => $sm];
    }

    private function statePath(): string
    {
        return storage_path('app/private/'.config('feed.work_dir').'/state.json');
    }

    /** Fingerprint of both files' contents (to spot identical re-uploads). */
    private function contentHash(string $p, string $s): string
    {
        return sha1((string) @hash_file('sha1', $p).'|'.(string) @hash_file('sha1', $s));
    }

    private function state(): array
    {
        $f = $this->statePath();

        return is_file($f) ? (json_decode((string) file_get_contents($f), true) ?: []) : [];
    }

    private function saveState(array $state): void
    {
        File::ensureDirectoryExists(dirname($this->statePath()));
        file_put_contents($this->statePath(), json_encode($state), LOCK_EX);
    }

    /** Record a non-build outcome only once per distinct cause (avoid a row every minute). */
    private function once(string $cause, string $status, string $message, array $sig, ?int $userId): array
    {
        $state = $this->state();
        if (($state['last_issue'] ?? null) === $cause && $userId === null) {
            return ['status' => $status, 'message' => $message];
        }
        $this->saveState(['last_issue' => $cause] + $state);
        if ($status === 'failed') {
            AdminAlert::send('Feed build failed', $message);
        }

        return $this->record($status, $sig, $message, [], $userId);
    }

    /**
     * Copy the live snapshot into the products / stocks tables. A failure is reported and noted in
     * the build message, but the snapshot keeps serving: the API never depends on this copy.
     */
    private function copyToDatabase(bool $full): string
    {
        $sync = app(FeedDatabaseSync::class);
        if (! $sync->ready()) {
            return ''; // tables not created yet (migration not run)
        }
        try {
            $note = ' '.$sync->summary($sync->sync($full));
            try {
                $db = app(DatabaseFeed::class);
                $db->refresh();
                $db->warm(); // the Shop's files for the new data, so customers do not wait for them
            } catch (Throwable $e) {
                report($e);
            }

            return $note;
        } catch (Throwable $e) {
            report($e);

            return ' Database copy failed (the API is not affected): '.mb_substr($e->getMessage(), 0, 300);
        }
    }

    private function record(string $status, array $sig, string $message, array $extra, ?int $userId): array
    {
        $build = FeedBuild::query()->create(array_merge([
            'status' => $status,
            'product_file' => basename($this->productPath()),
            'product_size' => $sig['p_size'] ?? null,
            'product_mtime' => isset($sig['p_mtime']) ? date('Y-m-d H:i:s', $sig['p_mtime']) : null,
            'stock_file' => basename($this->stockPath()),
            'stock_size' => $sig['s_size'] ?? null,
            'stock_mtime' => isset($sig['s_mtime']) ? date('Y-m-d H:i:s', $sig['s_mtime']) : null,
            'message' => mb_substr($message, 0, 2000),
            'triggered_by' => $userId,
        ], $extra));

        return ['status' => $status, 'message' => $message, 'build' => $build];
    }
}
