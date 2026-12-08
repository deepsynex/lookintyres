<?php

namespace App\Feed;

use App\Support\DisplayDate;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\CSV\Options as CsvOptions;
use OpenSpout\Writer\CSV\Writer as CsvWriter;
use OpenSpout\Writer\XLSX\Writer as XlsxWriter;

/**
 * Exports the feed (JSON data, not a DB table) using the SAME filter engine as the API,
 * so "what you see is what you export" (PLAN §8.1). XLSX gets a first "Filters applied" sheet;
 * CSV is UTF-8 with BOM and a header comment.
 */
class FeedExport
{
    public const SYNC_LIMIT = 5000;

    /**
     * @param  array  $spec  {filters: array, search: ?string, sort: ?string, columns: list<string>, format: xlsx|csv, module: string, user: string, filter_labels: list<string>}
     * @return string absolute path of the written file
     */
    public static function write(FieldSet $fields, array $spec): string
    {
        $repo = self::repo($spec['source'] ?? null);
        $cols = $repo->columns();
        $query = (new ProductQuery($fields, $cols))
            ->filter($spec['filters'] ?? [])
            ->search($spec['search'] ?? null)
            ->sort($spec['sort'] ?? null);
        $rows = $query->run($repo->products());

        // raw = the JSON keys exactly as in the file (admin Feed browser); otherwise the short field names
        $raw = (bool) ($spec['raw'] ?? false);
        $out = $fields->only($spec['columns'] ?: null)->without('stocks');
        $t = new Transformer($out, $cols, false, $query->warehouses());
        $headers = $raw ? array_values($spec['columns'] ?? []) : array_keys($out->fields);
        if (! $raw && $out->hasPrice()) {
            $headers[] = 'currency';
        }

        $dir = storage_path('app/private/exports');
        File::ensureDirectoryExists($dir);
        $format = ($spec['format'] ?? 'xlsx') === 'csv' ? 'csv' : 'xlsx';
        $name = Str::slug($spec['module'] ?? 'feed', '_').'_'.now()->format('Y-m-d_Hi').(($spec['filter_labels'] ?? []) ? '_filtered' : '').'_'.Str::lower(Str::random(6)).'.'.$format;
        $path = "$dir/$name";

        $meta = [
            ['Filters applied', implode('; ', $spec['filter_labels'] ?? []) ?: 'none'],
            ['Exported by', $spec['user'] ?? ''],
            ['Exported at', now()->format(DisplayDate::DATETIME).' (Asia/Dubai)'],
            ['Feed updated at', (string) $repo->updatedAt()],
            ['Rows', (string) count($rows)],
        ];

        if ($format === 'csv') {
            $opts = new CsvOptions;
            $opts->SHOULD_ADD_BOM = true;
            $w = new CsvWriter($opts);
            $w->openToFile($path);
            foreach ($meta as [$k, $v]) {
                $w->addRow(Row::fromValues(["# $k: $v"]));
            }
        } else {
            $w = new XlsxWriter;
            $w->openToFile($path);
            $w->getCurrentSheet()->setName('Filters applied');
            foreach ($meta as $m) {
                $w->addRow(Row::fromValues($m));
            }
            $w->addNewSheetAndMakeItCurrent()->setName('Data');
        }

        $w->addRow(Row::fromValues($headers));
        foreach ($rows as $row) {
            if ($raw) {
                $item = $repo->rawProduct($row);
                $values = array_map(fn ($k) => $item[$k] ?? null, $headers);
            } else {
                $values = array_values($t->product($row));
            }
            $w->addRow(Row::fromValues(array_map(
                fn ($v) => is_array($v) ? json_encode($v) : (is_bool($v) ? ($v ? 'true' : 'false') : $v),
                $values,
            )));
        }
        $w->close();

        return $path;
    }

    /** Count for the "Exporting N records with filters…" dialog. */
    public static function count(FieldSet $fields, array $filters, ?string $search, ?string $source = null): int
    {
        $repo = self::repo($source);

        return count((new ProductQuery($fields, $repo->columns()))->filter($filters)->search($search)->run($repo->products()));
    }

    /** "database" = the database tables (customer Shop), otherwise the FTP-file snapshot. */
    private static function repo(?string $source): FeedRepository
    {
        return $source === 'database' ? ShopFeed::repo() : app(FeedRepository::class);
    }
}
