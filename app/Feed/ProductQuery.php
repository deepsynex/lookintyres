<?php

namespace App\Feed;

use App\Exceptions\ApiException;

/**
 * Filter / search / sort / paginate engine over the snapshot (PLAN §6.3).
 *
 * Works on every VISIBLE field, in any combination. Operators depend on the field type:
 *   string: exact (eq), any-of (comma list / in), not, like (contains, case-insensitive), empty
 *   number: eq, in, not, gt, gte, lt, lte, between (a,b), empty
 * Special filters: in_stock, stock (total_stock ops), warehouse (list), size (205/55R16 shortcut).
 *
 * Filtering or sorting on a field the caller can't see => 422 FIELD_NOT_ALLOWED (§5 rule 4),
 * so a hidden cost can't be worked out by sorting/filtering on it.
 *
 * API_OUTPUT=raw: every key of the JSON file can also be used by its own name
 * (filter[WPRICE][gte]=500, sort=-WPRICE), read straight from the snapshot columns.
 */
final class ProductQuery
{
    private const STRING_OPS = ['eq', 'in', 'not', 'like', 'empty'];

    private const NUMBER_OPS = ['eq', 'in', 'not', 'gt', 'gte', 'lt', 'lte', 'between', 'empty'];

    /** JSON-key filters: the type follows each value (numbers compare as numbers, text as text). */
    private const AUTO_OPS = ['eq', 'in', 'not', 'like', 'gt', 'gte', 'lt', 'lte', 'between', 'empty'];

    /** @var list<\Closure(array): bool> */
    private array $predicates = [];

    private ?array $warehouses = null;

    /** @var list<array{0: string, 1: bool, 2: string}> [json_key, desc, type] */
    private array $sort = [];

    /** Filters actually applied, for logging (filters_used). */
    public array $used = [];

    /** @var array<string, int> */
    private array $caps = [];

    /**
     * @param  array<string, int>  $c  snapshot column map (json_key => index); rows are packed lists
     * @param  list<string>|null  $jsonKeys  file keys that may be filtered / sorted on by name (a company's API fields); null = all
     */
    public function __construct(private readonly FieldSet $fields, private readonly array $c, private readonly ?array $jsonKeys = null) {}

    /** A JSON key from the file (raw output only): filterable and sortable by its own name. */
    private function jsonKey(string $name): ?array
    {
        if (config('api.output') !== 'raw' || str_starts_with($name, '_') || ! array_key_exists($name, $this->c)
            || ($this->jsonKeys !== null && ! in_array($name, $this->jsonKeys, true))) {
            return null;
        }

        return ['json_key' => $name, 'type' => 'auto', 'filterable' => true, 'sortable' => true];
    }

    /** @param array<string, int> $caps  max qty per store of the API company (total_stock counts each store up to it) */
    public function caps(array $caps): self
    {
        $this->caps = $caps;

        return $this;
    }

    public function warehouses(): ?array
    {
        return $this->warehouses;
    }

    /** @param array<string, mixed> $filters  the `filter[...]` query array */
    public function filter(array $filters): self
    {
        // warehouse first: it changes how total_stock is computed for the other stock filters.
        if (array_key_exists('warehouse', $filters)) {
            $this->requireStockVisible('warehouse');
            $list = $this->list($filters['warehouse']);
            if ($list) {
                $this->warehouses = $list;
                $this->predicates[] = function (array $r) use ($list) {
                    foreach ($r[$this->c['_stocks']] as $s) {
                        if (in_array($s['warehouse'], $list, true)) {
                            return true;
                        }
                    }

                    return false;
                };
                $this->used['warehouse'] = $list;
            }
            unset($filters['warehouse']);
        }

        foreach ($filters as $name => $value) {
            $name = (string) $name;
            if ($value === null || $value === '' || $value === []) {
                continue;
            }
            $this->used[$name] = $value;

            match ($name) {
                'in_stock' => $this->inStock($value),
                'stock' => $this->stockFilter($value),
                'size' => $this->sizeFilter((string) (is_array($value) ? reset($value) : $value)),
                default => $this->fieldFilter($name, $value),
            };
        }

        return $this;
    }

    /** All words must appear in the per-product search text (description, code, brand, category). */
    public function search(?string $q): self
    {
        $words = preg_split('/\s+/', mb_strtolower(trim((string) $q)), -1, PREG_SPLIT_NO_EMPTY);
        if ($words) {
            $this->used['search'] = $q;
            $this->predicates[] = function (array $r) use ($words) {
                foreach ($words as $w) {
                    if (! str_contains($r[$this->c['_search']], $w)) {
                        return false;
                    }
                }

                return true;
            };
        }

        return $this;
    }

    /** sort=-price,brand  ("-" = descending) */
    public function sort(?string $sort): self
    {
        foreach (array_filter(array_map('trim', explode(',', (string) $sort))) as $part) {
            $desc = str_starts_with($part, '-');
            $key = ltrim($part, '-+');
            $f = $this->fields->get($key) ?? $this->jsonKey($key) ?? $this->visible($key);
            if (! $f['sortable'] || $f['json_key'] === '_stocks') {
                throw ApiException::invalidFilter("Sorting on '$key' is not supported.");
            }
            $this->sort[] = [$f['json_key'], $desc, $f['type']];
        }

        return $this;
    }

    /**
     * Run over the snapshot. Returns the matching rows (keyed by ITCODE), sorted.
     *
     * @param  array<string, array>  $products
     * @return array<string, array>
     */
    public function run(array $products): array
    {
        if ($this->predicates) {
            $preds = $this->predicates;
            $products = array_filter($products, static function (array $r) use ($preds) {
                foreach ($preds as $p) {
                    if (! $p($r)) {
                        return false;
                    }
                }

                return true;
            });
        }

        if ($this->sort) {
            $sort = $this->sort;
            $wh = $this->warehouses;
            uasort($products, function (array $a, array $b) use ($sort, $wh) {
                foreach ($sort as [$key, $desc, $type]) {
                    $va = $this->value($a, $key, $wh);
                    $vb = $this->value($b, $key, $wh);
                    // nulls always last, regardless of direction
                    if ($va === null || $vb === null) {
                        if ($va === $vb) {
                            continue;
                        }

                        return $va === null ? 1 : -1;
                    }
                    $c = $type === 'number' || ($type === 'auto' && is_numeric($va) && is_numeric($vb))
                        ? ((float) $va <=> (float) $vb)
                        : strnatcasecmp((string) $va, (string) $vb);
                    if ($c !== 0) {
                        return $desc ? -$c : $c;
                    }
                }

                return 0;
            });
        }

        return $products;
    }

    /** @return array{0: array, 1: int} [page rows, total] */
    public static function paginate(array $rows, int $page, int $perPage): array
    {
        return [array_slice($rows, ($page - 1) * $perPage, $perPage, true), count($rows)];
    }

    // ---------------------------------------------------------------------

    private function value(array $r, string $key, ?array $wh): mixed
    {
        if ($key === '_total') {
            return $this->totalIn($r, $wh);
        }

        return $r[$this->c[$key] ?? -1] ?? null;
    }

    private function totalIn(array $r, ?array $wh): int|float
    {
        if ($wh === null && $this->caps === []) {
            return $r[$this->c['_total']];
        }

        return FeedRepository::visibleTotal($r, $this->c, $wh, $this->caps, $r[$this->c['_total']]);
    }

    /** @return array{json_key: string, type: string, filterable: bool, sortable: bool} */
    private function visible(string $apiKey): array
    {
        $f = $this->fields->get($apiKey);
        if (! $f) {
            throw ApiException::fieldNotAllowed($apiKey);
        }

        return $f;
    }

    private function requireStockVisible(string $name): void
    {
        foreach ($this->fields->fields as $f) {
            if (in_array($f['json_key'], ['_total', '_stocks'], true)) {
                return;
            }
        }
        throw ApiException::fieldNotAllowed($name);
    }

    private function inStock(mixed $value): void
    {
        $this->requireStockVisible('in_stock');
        $want = filter_var(is_array($value) ? reset($value) : $value, FILTER_VALIDATE_BOOL, FILTER_NULL_ON_FAILURE);
        if ($want === null) {
            throw ApiException::invalidFilter('filter[in_stock] must be 1/0 or true/false.');
        }
        $this->predicates[] = fn (array $r) => ($this->totalIn($r, $this->warehouses) > 0) === $want;
    }

    private function stockFilter(mixed $value): void
    {
        $this->requireStockVisible('stock');
        $this->predicates[] = $this->compile('stock', 'number', $value, fn (array $r) => $this->totalIn($r, $this->warehouses));
    }

    /** filter[size]=205/55R16 – matches width/ratio/diameter, or the description. */
    private function sizeFilter(string $size): void
    {
        $canDims = $this->fields->has('width') && $this->fields->has('ratio') && $this->fields->has('diameter');
        $canDesc = $this->fields->has('description');
        if (! $canDims && ! $canDesc) {
            throw ApiException::fieldNotAllowed('size');
        }

        $norm = strtoupper(preg_replace('/\s+/', '', $size));
        $dims = preg_match('#^(\d{3})/?(\d{2})(?:Z?R|-)?(\d{2}(?:\.\d)?)$#', $norm, $m) ? [$m[1], $m[2], $m[3]] : null;
        $needle = $dims ? "{$dims[0]}/{$dims[1]}R{$dims[2]}" : $norm;
        $wk = $this->c[$this->fields->get('width')['json_key'] ?? 'WIDTH'] ?? -1;
        $rk = $this->c[$this->fields->get('ratio')['json_key'] ?? 'RATIO'] ?? -1;
        $dk = $this->c[$this->fields->get('diameter')['json_key'] ?? 'DIAMETER'] ?? -1;
        $desc = $this->c[$this->fields->get('description')['json_key'] ?? 'ITDESC'] ?? -1;

        $this->predicates[] = function (array $r) use ($dims, $needle, $canDims, $canDesc, $wk, $rk, $dk, $desc) {
            if ($canDims && $dims && ($r[$wk] ?? null) === $dims[0] && ($r[$rk] ?? null) === $dims[1] && ($r[$dk] ?? null) === $dims[2]) {
                return true;
            }

            $text = strtoupper(str_replace(' ', '', (string) ($r[$desc] ?? '')));

            // 205/55R16 also finds 205/55ZR16 in the description, not 205/55R16.5 (spaces are removed, so "R16 91W" reads "R1691W")
            return $canDesc && ($dims
                ? (bool) preg_match('#(?<!\d)'.preg_quote($dims[0], '#').'/'.preg_quote($dims[1], '#').'Z?R'.preg_quote($dims[2], '#').'(?!\.\d)#', $text)
                : str_contains($text, $needle));
        };
    }

    private function fieldFilter(string $apiKey, mixed $value): void
    {
        $f = $this->fields->get($apiKey) ?? $this->jsonKey($apiKey) ?? $this->visible($apiKey);
        if (! $f['filterable'] || $f['json_key'] === '_stocks') {
            throw ApiException::invalidFilter("Filtering on '$apiKey' is not supported.");
        }
        $key = $f['json_key'];
        $idx = $this->c[$key] ?? -1;
        $getter = $key === '_total'
            ? fn (array $r) => $this->totalIn($r, $this->warehouses)
            : fn (array $r) => $r[$idx] ?? null;

        $type = in_array($f['type'], ['number', 'auto'], true) ? $f['type'] : 'string';
        $this->predicates[] = $this->compile($apiKey, $type, $value, $getter);
    }

    /** Build one predicate from `value` (scalar = eq/in, array = operator map). */
    private function compile(string $name, string $type, mixed $value, \Closure $get): \Closure
    {
        // "2014-2016" on a number field = between (inclusive), e.g. filter[year]=2014-2016
        if (in_array($type, ['number', 'auto'], true) && is_string($value)
            && preg_match('/^\s*(\d+(?:\.\d+)?)\s*-\s*(\d+(?:\.\d+)?)\s*$/', $value, $range)) {
            $value = ['between' => min((float) $range[1], (float) $range[2]).','.max((float) $range[1], (float) $range[2])];
        }

        // scalar or plain list (filter[brand][]=A&filter[brand][]=B) = any-of; otherwise an operator map
        $ops = is_array($value) && ! array_is_list($value) ? $value : ['in' => $value];
        $allowed = match ($type) {
            'number' => self::NUMBER_OPS,
            'auto' => self::AUTO_OPS,
            default => self::STRING_OPS,
        };
        $tests = [];

        foreach ($ops as $op => $arg) {
            $op = strtolower((string) $op);
            if (ctype_digit($op)) {   // mixed list + operators, e.g. filter[x][0]=A&filter[x][not]=B
                $op = 'in';
            }
            if (! in_array($op, $allowed, true)) {
                throw ApiException::invalidFilter("Operator '$op' is not valid for $type field '$name'. Allowed: ".implode(', ', $allowed).'.');
            }

            if ($op === 'empty') {
                $want = filter_var($arg, FILTER_VALIDATE_BOOL, FILTER_NULL_ON_FAILURE) ?? true;
                $tests[] = fn ($v) => ($v === null) === $want;

                continue;
            }
            if ($op === 'like') {
                $needle = mb_strtolower((string) $arg);
                $tests[] = fn ($v) => $v !== null && str_contains(mb_strtolower((string) $v), $needle);

                continue;
            }
            if (in_array($op, ['eq', 'in', 'not'], true)) {
                $list = $this->list($arg);
                if ($type === 'auto') {
                    // a number in the file matches 500 / 500.0; text must match exactly
                    $match = fn ($v) => $v !== null && $this->inAuto($v, $list);
                } elseif ($type === 'number') {
                    $list = array_map(fn ($x) => $this->num($name, $x), $list);
                    $match = fn ($v) => $v !== null && in_array((float) $v, $list, false);
                } else {
                    $match = fn ($v) => $v !== null && in_array((string) $v, $list, true); // exact, as in the JSON (decision #6)
                }
                $tests[] = $op === 'not' ? fn ($v) => ! $match($v) : $match;

                continue;
            }
            if ($op === 'between') {
                $pair = $this->list($arg);
                if (count($pair) !== 2) {
                    throw ApiException::invalidFilter("filter[$name][between] needs two values: min,max.");
                }
                [$lo, $hi] = [$this->num($name, $pair[0]), $this->num($name, $pair[1])];
                $tests[] = fn ($v) => is_numeric($v) && $v >= $lo && $v <= $hi;

                continue;
            }
            $n = $this->num($name, is_array($arg) ? reset($arg) : $arg);
            $tests[] = match ($op) {
                'gt' => fn ($v) => is_numeric($v) && $v > $n,
                'gte' => fn ($v) => is_numeric($v) && $v >= $n,
                'lt' => fn ($v) => is_numeric($v) && $v < $n,
                'lte' => fn ($v) => is_numeric($v) && $v <= $n,
            };
        }

        return static function (array $r) use ($tests, $get) {
            $v = $get($r);
            foreach ($tests as $t) {
                if (! $t($v)) {
                    return false;
                }
            }

            return true;
        };
    }

    /** @param list<string> $list */
    private function inAuto(mixed $v, array $list): bool
    {
        foreach ($list as $x) {
            if ((is_int($v) || is_float($v)) && is_numeric($x) ? (float) $v === (float) $x : (string) $v === $x) {
                return true;
            }
        }

        return false;
    }

    private function list(mixed $value): array
    {
        $items = is_array($value) ? $value : explode(',', (string) $value);

        return array_values(array_filter(array_map(fn ($x) => trim((string) $x), $items), fn ($x) => $x !== ''));
    }

    private function num(string $name, mixed $x): float
    {
        if (! is_numeric($x)) {
            throw ApiException::invalidFilter("filter[$name] expects a number, got '".(is_scalar($x) ? $x : 'array')."'.");
        }

        return (float) $x;
    }
}
