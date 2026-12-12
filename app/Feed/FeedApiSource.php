<?php

namespace App\Feed;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Number;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

/**
 * Downloads the feed from the ERP API (config feed.api) into the two feed files, so the normal
 * file build runs on them: GET {url}/{table}?{query}&_limit=N&_page=P with a Bearer token, every
 * page. The answer is {"table", "total", "page", "limit", "totalPages", "count", "data": [rows]}.
 *
 * A file is only replaced once every page arrived and the row count matches the API's total, and
 * only when its content changed (same data = same bytes, so the build says "unchanged").
 */
class FeedApiSource
{
    public function enabled(): bool
    {
        return filled(config('feed.api.url')) && filled(config('feed.api.token'));
    }

    /** "https://lookintyre.klever.ae/api/data: ITMAST?ITGRP=TYRE + ITSTK" (no token). */
    public function describe(): string
    {
        $part = fn (string $table, ?string $query) => $table.(filled($query) ? '?'.$query : '');

        return rtrim((string) config('feed.api.url'), '/').': '
            .$part((string) config('feed.api.product_table'), config('feed.api.product_query'))
            .' + '.$part((string) config('feed.api.stock_table'), config('feed.api.stock_query'));
    }

    /**
     * @return array{status: 'fetched'|'unchanged'|'failed', message: string}
     */
    public function fetch(string $productFile, string $stockFile): array
    {
        $done = [];
        $changed = false;
        foreach ([
            'product' => [(string) config('feed.api.product_table'), (string) config('feed.api.product_query'), $productFile],
            'stock' => [(string) config('feed.api.stock_table'), (string) config('feed.api.stock_query'), $stockFile],
        ] as $what => [$table, $query, $file]) {
            $tmp = $file.'.api-download';
            try {
                $rows = $this->download($table, $query, $tmp);
            } catch (Throwable $e) {
                @unlink($tmp);

                return ['status' => 'failed', 'message' => sprintf('Could not download the %s table %s from the API (%s): %s. Still serving the last good snapshot.',
                    $what, $table, rtrim((string) config('feed.api.url'), '/'), rtrim($e->getMessage(), '. '))];
            }

            if (is_file($file) && hash_file('sha1', $file) === hash_file('sha1', $tmp)) {
                @unlink($tmp);
            } else {
                if (! @rename($tmp, $file)) {
                    $why = error_get_last()['message'] ?? 'unknown error';
                    @unlink($tmp);

                    return ['status' => 'failed', 'message' => "Could not save the $what table $table as $file: $why"];
                }
                $changed = true;
            }
            $done[] = $table.' '.Number::format($rows).' rows';
        }

        return [
            'status' => $changed ? 'fetched' : 'unchanged',
            'message' => 'Downloaded from the API: '.implode(', ', $done).'.',
        ];
    }

    /** Every page of one table into $file as a JSON array; returns the row count. */
    private function download(string $table, string $query, string $file): int
    {
        File::ensureDirectoryExists(dirname($file));
        $out = fopen($file, 'wb');
        if ($out === false) {
            throw new RuntimeException("could not write $file.");
        }

        // decimals as the API sends them (228.78, not 228.7800000000000011…: some hosts set a high serialize_precision)
        $precision = ini_set('serialize_precision', '-1');

        try {
            fwrite($out, '[');
            $rows = 0;
            $total = null;
            $page = 1;
            do {
                $answer = $this->page($table, $query, $page);
                $total ??= (int) $answer['total'];
                if ((int) $answer['total'] !== $total) {
                    throw new RuntimeException(sprintf('the table changed while it was being downloaded (%s rows, then %s); trying again on the next run.',
                        Number::format($total), Number::format((int) $answer['total'])));
                }
                foreach ($answer['data'] as $row) {
                    fwrite($out, ($rows ? ',' : '')."\n".json_encode($row, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));
                    $rows++;
                }
                $pages = (int) $answer['totalPages'];
            } while (++$page <= $pages);
            fwrite($out, "\n]\n");
        } finally {
            fclose($out);
            if ($precision !== false) {
                ini_set('serialize_precision', $precision);
            }
        }

        if ($rows !== $total) {
            throw new RuntimeException(sprintf('received %s rows, but the API said %s.', Number::format($rows), Number::format((int) $total)));
        }

        return $rows;
    }

    /** @return array{total: int, totalPages: int, data: array} */
    private function page(string $table, string $query, int $page): array
    {
        parse_str($query, $filters);
        $url = rtrim((string) config('feed.api.url'), '/').'/'.rawurlencode($table);

        try {
            $response = Http::withToken((string) config('feed.api.token'))
                ->acceptJson()
                ->connectTimeout(15)
                ->timeout((int) config('feed.api.timeout', 120))
                // a lost connection or a server error is tried again; a wrong token or table is not
                ->retry(3, (int) config('feed.api.retry_ms', 2000), fn (Throwable $e) => $e instanceof ConnectionException
                    || ($e instanceof RequestException && $e->response->serverError()), throw: false)
                ->get($url, $filters + ['_limit' => (int) config('feed.api.page_size', 2000), '_page' => $page]);
        } catch (ConnectionException $e) {
            throw new RuntimeException("no connection ($table page $page): ".$e->getMessage());
        }

        if ($response->failed()) {
            $hint = match ($response->status()) {
                401, 403 => ' Check FEED_API_TOKEN in .env.',
                404 => ' Check the table name and FEED_API_URL in .env.',
                default => '',
            };

            throw new RuntimeException(sprintf('HTTP %d on %s page %d: %s.%s', $response->status(), $table, $page,
                Str::limit(trim(strip_tags($response->body())), 200), $hint));
        }

        $json = $response->json();
        if (! is_array($json) || ! isset($json['total'], $json['totalPages']) || ! is_array($json['data'] ?? null) || ! array_is_list($json['data'])) {
            throw new RuntimeException(sprintf('unexpected answer on %s page %d (no "data" list with "total" / "totalPages"): %s',
                $table, $page, Str::limit(trim($response->body()), 200)));
        }

        return $json;
    }
}
