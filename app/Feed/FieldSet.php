<?php

namespace App\Feed;

/**
 * The short filter / sort / output names and the JSON key each one points to.
 * Kept in code (no database table): every other JSON key can be used by its own name.
 *
 * Computed stock fields use pseudo JSON keys: "_total" (total_stock) and "_stocks" (stocks[]).
 */
final class FieldSet
{
    /** json_key, api_key, label, type, group, sensitive, description */
    public const DEFINITIONS = [
        ['ITCODE', 'item_code', 'Item code', 'string', 'Basic', false, 'Unique item code.'],
        ['ITDESC', 'description', 'Description', 'string', 'Basic', false, 'Item description as in the feed.'],
        ['ITCATE', 'category', 'Category', 'string', 'Basic', false, 'Category code.'],
        ['ITGRP', 'group', 'Group', 'string', 'Basic', false, 'Item group, e.g. TYRE.'],
        ['ITBRND', 'brand', 'Brand code', 'string', 'Basic', false, 'Brand code exactly as in the feed (BR, MIC, P…).'],
        ['ITSCAT', 'year', 'Year', 'number', 'Basic', false, 'Model / production year, e.g. 2026. Range: filter[year]=2014-2016.'],
        ['ITORGN', 'origin_code', 'Origin code', 'string', 'Basic', false, 'Country of origin code, e.g. JP.'],
        ['ITORIGIN', 'origin', 'Origin', 'string', 'Basic', false, 'Country of origin, e.g. JAPAN.'],
        ['ITSIZE', 'rim_size', 'Rim size', 'string', 'Size', false, 'Rim size in inches.'],
        ['WIDTH', 'width', 'Width', 'string', 'Size', false, 'Section width, e.g. 205.'],
        ['RATIO', 'ratio', 'Ratio', 'string', 'Size', false, 'Aspect ratio, e.g. 55.'],
        ['DIAMETER', 'diameter', 'Diameter', 'string', 'Size', false, 'Rim diameter, e.g. 16.'],
        ['WEBPRICE', 'price', 'Price', 'number', 'Price', false, 'Web price in AED.'],
        ['OFFER', 'offer', 'Offer', 'string', 'Price', false, 'Current offer text; null when there is no offer.'],
        ['FITTPRICE', 'fitting_price', 'Fitting price', 'number', 'Price', false, 'Fitting price in AED.'],
        ['SPRICE', 'special_price', 'Special price', 'number', 'Price', true, 'Special price in AED.'],
        ['SPRICE1', 'special_price_1', 'Special price 1', 'number', 'Price', true, 'Second special price in AED.'],
        ['RATE', 'rate', 'Rate', 'number', 'Cost', true, 'Rate.'],
        ['WAVRG', 'cost', 'Cost (weighted avg.)', 'number', 'Cost', true, 'Weighted average cost.'],
        ['PERC', 'margin_perc', 'Margin %', 'number', 'Cost', true, 'Margin percentage.'],
        ['_total', 'total_stock', 'Total stock', 'number', 'Stock', false, 'Sum of all warehouse rows in the stock file. Can be negative.'],
        ['_stocks', 'stocks', 'Stock per warehouse', 'list', 'Stock', false, 'List of {warehouse, quantity}.'],
    ];

    /** Cost-type JSON keys of the product file that are not in DEFINITIONS (cost price, last purchase / opening rate). */
    public const EXTRA_SENSITIVE_JSON_KEYS = ['CPRICE', 'LPURT', 'OPRTE']; // CPRICE1 = dealer unit price (portal Product browser)

    /**
     * JSON keys only a Super Admin sees in the admin Feed browser (special prices, cost, margin).
     *
     * @return list<string>
     */
    public static function sensitiveJsonKeys(): array
    {
        $keys = [];
        foreach (self::DEFINITIONS as [$json, , , , , $sensitive]) {
            if ($sensitive) {
                $keys[] = $json;
            }
        }

        return [...$keys, ...self::EXTRA_SENSITIVE_JSON_KEYS];
    }

    /** @param array<string, array{json_key: string, type: string, group: string, label: string, filterable: bool, sortable: bool, sensitive: bool, description: ?string}> $fields */
    public function __construct(public readonly array $fields) {}

    /** Every field (sensitive ones only when asked, e.g. the admin Feed browser for a Super Admin). */
    public static function all(bool $includeSensitive = true): self
    {
        $out = [];
        foreach (self::DEFINITIONS as [$json, $api, $label, $type, $group, $sensitive, $desc]) {
            if ($sensitive && ! $includeSensitive) {
                continue;
            }
            $out[$api] = [
                'json_key' => $json,
                'type' => $type,
                'group' => $group,
                'label' => $label,
                'filterable' => $json !== '_stocks',
                'sortable' => $json !== '_stocks',
                'sensitive' => $sensitive,
                'description' => $desc,
            ];
        }

        return new self($out);
    }

    /**
     * Every field whose JSON key is in $jsonKeys (a company's API field access); the stock fields when
     * STOCK is one of them. null = every field.
     *
     * @param  list<string>|null  $jsonKeys
     */
    public static function forJsonKeys(?array $jsonKeys): self
    {
        $all = self::all();
        if ($jsonKeys === null) {
            return $all;
        }
        $keep = array_flip($jsonKeys);
        if (isset($keep['STOCK'])) {
            $keep += ['_total' => true, '_stocks' => true];
        }

        return new self(array_filter($all->fields, fn (array $f) => isset($keep[$f['json_key']])));
    }

    public function has(string $apiKey): bool
    {
        return isset($this->fields[$apiKey]);
    }

    public function get(string $apiKey): ?array
    {
        return $this->fields[$apiKey] ?? null;
    }

    /** @return list<string> */
    public function keys(): array
    {
        return array_keys($this->fields);
    }

    public function hasPrice(): bool
    {
        foreach ($this->fields as $f) {
            if ($f['group'] === 'Price' && $f['type'] === 'number') {
                return true;
            }
        }

        return false;
    }

    /** Restrict to the requested `fields=` subset; unknown/hidden names are silently dropped (§5 rule 4). */
    public function only(?array $apiKeys): self
    {
        if (! $apiKeys) {
            return $this;
        }

        return new self(array_intersect_key($this->fields, array_flip($apiKeys)));
    }

    public function without(string ...$apiKeys): self
    {
        return new self(array_diff_key($this->fields, array_flip($apiKeys)));
    }

    /** Stable hash of the field list (ETag + download file names). */
    public function hash(): string
    {
        $parts = [];
        foreach ($this->fields as $k => $f) {
            $parts[] = $k.'='.$f['json_key'];
        }

        return substr(sha1(implode('|', $parts)), 0, 12);
    }

    public function isEmpty(): bool
    {
        return $this->fields === [];
    }
}
