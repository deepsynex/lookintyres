<?php

namespace App\Feed;

/**
 * Turns a packed snapshot product row into the customer-facing shape,
 * using ONLY the whitelisted FieldSet (PLAN §5 rule 3).
 */
final class Transformer
{
    /** @var list<array{0: string, 1: string, 2: int}> [api_key, json_key, column index] */
    private array $plan = [];

    private int $stocksIdx;

    private bool $hasPrice;

    /**
     * @param  array<string, int>  $cols  snapshot column map (json_key => index)
     */
    public function __construct(
        FieldSet $fields,
        array $cols,
        private readonly bool $includeStocks = false,
        private readonly ?array $warehouses = null,
        private readonly array $caps = [], // max qty per store of the API company
    ) {
        foreach ($fields->fields as $apiKey => $f) {
            $this->plan[] = [$apiKey, $f['json_key'], $cols[$f['json_key']] ?? -1];
        }
        $this->stocksIdx = $cols['_stocks'] ?? -1;
        $this->hasPrice = $fields->hasPrice();
    }

    public function product(array $row): array
    {
        $out = [];
        $stocks = $row[$this->stocksIdx] ?? [];
        if ($this->warehouses !== null) {
            $stocks = array_values(array_filter($stocks, fn ($s) => in_array($s['warehouse'], $this->warehouses, true)));
        }
        if ($this->caps !== []) {
            $stocks = array_map(fn ($s) => array_replace($s, ['quantity' => FeedRepository::capped($s['quantity'] ?? null, (string) $s['warehouse'], $this->caps)]), $stocks);
        }

        foreach ($this->plan as [$apiKey, $jsonKey, $idx]) {
            if ($jsonKey === '_stocks') {
                if ($this->includeStocks) {
                    $out[$apiKey] = $stocks;
                }

                continue;
            }
            if ($jsonKey === '_total' && ($this->warehouses !== null || $this->caps !== [])) {
                $out[$apiKey] = $this->warehouses !== null ? self::sum($stocks)
                    : FeedRepository::visibleTotal($row, ['_stocks' => $this->stocksIdx], null, $this->caps, $row[$idx] ?? null);

                continue;
            }
            $out[$apiKey] = $row[$idx] ?? null;
        }

        if ($this->hasPrice) {
            $out['currency'] = config('api.currency', 'AED');
        }

        return $out;
    }

    public static function sum(array $stocks): int|float
    {
        $t = 0;
        foreach ($stocks as $s) {
            $t += $s['quantity'] ?? 0;
        }

        return $t;
    }
}
