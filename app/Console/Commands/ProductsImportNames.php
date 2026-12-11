<?php

namespace App\Console\Commands;

use App\Models\Product;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use OpenSpout\Reader\CSV\Reader as CsvReader;
use OpenSpout\Reader\XLSX\Reader as XlsxReader;
use Throwable;

/**
 * Proposed product names from a mapped spreadsheet (e.g. the "all products" Excel file with a
 * "TC Disc" column): ITCODE + name per row, saved as products.proposed_name (the same field as
 * Feed → Products → Edit). A row with an empty name is left alone; Excel's lost leading zeros
 * ("36" for item 0036) are matched when only one item code fits.
 */
#[Signature('products:import-names {file : The .xlsx or .csv file (absolute, or relative to storage/app/private)} {--column= : Header of the name column (default: TC Disc, else PROPOSED_NAME)} {--dry-run : Only show what would change}')]
#[Description('Set the proposed product names from a mapped Excel / CSV file (ITCODE + name columns)')]
class ProductsImportNames extends Command
{
    public function handle(): int
    {
        $file = (string) $this->argument('file');
        if (! is_file($file)) {
            $file = storage_path('app/private/'.ltrim($file, '/'));
        }
        if (! is_file($file)) {
            $this->error('File not found: '.$this->argument('file'));

            return self::FAILURE;
        }

        try {
            [$column, $rows] = $this->read($file, $this->option('column') ?: null);
        } catch (Throwable $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        // item code => [id, current name]; and the code without leading zeros => codes
        $products = DB::table('products')->get(['id', 'code', 'proposed_name']);
        $byCode = $products->keyBy(fn ($p) => (string) $p->code);
        $byNumber = $products->groupBy(fn ($p) => ltrim((string) $p->code, '0'));

        $set = [];
        $counts = ['new' => 0, 'changed' => 0, 'same' => 0];
        $missing = $ambiguous = $tooLong = [];
        foreach ($rows as [$code, $name]) {
            $p = $byCode[$code] ?? null;
            if (! $p) {
                $fits = $byNumber[ltrim($code, '0')] ?? collect();
                if ($fits->count() > 1) {
                    $ambiguous[] = $code.' ('.$fits->pluck('code')->implode(', ').')';

                    continue;
                }
                $p = $fits->first();
            }
            if (! $p) {
                $missing[] = $code;

                continue;
            }
            if (mb_strlen($name) > 255) {
                $tooLong[] = $p->code;

                continue;
            }
            $now = (string) ($p->proposed_name ?? '');
            $counts[$now === $name ? 'same' : ($now === '' ? 'new' : 'changed')]++;
            if ($now !== $name) {
                $set[$p->id] = $name;
            }
        }

        $this->info(sprintf('Column "%s": %d rows with a name. New names: %d, changed: %d, already the same: %d.',
            $column, count($rows), $counts['new'], $counts['changed'], $counts['same']));
        foreach (['not found in the products table' => $missing, 'matching more than one item code' => $ambiguous, 'longer than 255 characters' => $tooLong] as $why => $codes) {
            if ($codes) {
                $this->warn(count($codes)." skipped, $why: ".implode(', ', array_slice($codes, 0, 20)).(count($codes) > 20 ? ' …' : ''));
            }
        }

        if ($this->option('dry-run')) {
            $this->line('Dry run: nothing saved.');

            return self::SUCCESS;
        }

        DB::transaction(function () use ($set) {
            foreach ($set as $id => $name) {
                DB::table('products')->where('id', $id)->update(['proposed_name' => $name, 'updated_at' => now()]);
            }
        });
        Product::flushProposedNames();
        $this->info('Saved '.count($set).' proposed names.');

        return self::SUCCESS;
    }

    /**
     * @return array{0: string, 1: list<array{0: string, 1: string}>} the name column's header, [code, name] rows
     */
    private function read(string $file, ?string $column): array
    {
        $reader = strtolower(pathinfo($file, PATHINFO_EXTENSION)) === 'csv' ? new CsvReader : new XlsxReader;
        $reader->open($file);

        try {
            foreach ($reader->getSheetIterator() as $sheet) {
                $head = null;
                $out = [];
                foreach ($sheet->getRowIterator() as $row) {
                    $cells = $row->toArray();
                    if ($head === null) {
                        $head = array_map(fn ($h) => trim((string) $h), $cells);
                        $codeAt = array_search('ITCODE', $head, true);
                        $column ??= in_array('TC Disc', $head, true) ? 'TC Disc' : Product::PROPOSED_KEY;
                        $nameAt = array_search($column, $head, true);
                        if ($codeAt === false || $nameAt === false) {
                            throw new \RuntimeException("The first row needs the headers ITCODE and \"$column\" (found: ".implode(', ', array_filter($head)).').');
                        }

                        continue;
                    }
                    $code = self::code($cells[$codeAt] ?? null);
                    $name = trim((string) preg_replace('/\s+/u', ' ', (string) ($cells[$nameAt] ?? '')));
                    if ($code !== '' && $name !== '') {
                        $out[] = [$code, $name];
                    }
                }

                return [$column, $out]; // first sheet only
            }
        } finally {
            $reader->close();
        }

        throw new \RuntimeException('The file has no sheet.');
    }

    /** Excel keeps 13877 as a number (and may give 13877.0); item codes are text. */
    private static function code(mixed $v): string
    {
        if (is_float($v) && floor($v) === $v) {
            return (string) (int) $v;
        }

        return trim((string) $v);
    }
}
