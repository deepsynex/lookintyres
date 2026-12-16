<?php

namespace App\Feed;

use App\Models\Product;

/**
 * The field list shown in admin "API fields" and the customer portal "My fields" — NOT stored in the
 * database: every key of the current product JSON file (file order, exactly as the API returns it),
 * with the short filter / sort name from FieldSet when there is one.
 */
final class FieldCatalogue
{
    /**
     * @param  bool  $withShortNamesNotInFile  also list short names whose JSON key is not in the file
     * @return array<string, array{json_key: string, api_key: ?string, label: ?string, group: string, type: string, sensitive: bool, in_file: bool}>
     */
    public static function rows(bool $withShortNamesNotInFile = true): array
    {
        $byJson = [];
        foreach (FieldSet::DEFINITIONS as [$json, $api, $label, $type, $group, $sensitive]) {
            $byJson[$json] = compact('api', 'label', 'type', 'group', 'sensitive');
        }

        $feed = app(FeedRepository::class);
        $sample = [];
        if ($feed->available()) {
            // every key of the file (all rows); the first non-empty value of each key tells its type
            $sample = array_fill_keys($feed->productKeys(), null);
            $open = count($sample);
            foreach ($feed->products() as $row) {
                foreach ($feed->rawProduct($row) as $k => $v) {
                    if (($sample[$k] ?? null) === null || $sample[$k] === '') {
                        $sample[(string) $k] = $v;
                        if ($v !== null && $v !== '') {
                            $open--;
                        }
                    }
                }
                if ($open <= 0) {
                    break;
                }
            }
        }

        $rows = [];
        foreach ($sample as $key => $value) {
            $def = $byJson[$key] ?? null;
            $rows[$key] = [
                'json_key' => $key,
                'api_key' => $def['api'] ?? null,
                'label' => $def['label'] ?? null,
                'group' => $def['group'] ?? 'Other',
                'type' => match (true) {
                    is_int($value), is_float($value) => 'number',
                    is_bool($value) => 'boolean',
                    default => $def['type'] ?? 'string',
                },
                'sensitive' => (bool) ($def['sensitive'] ?? in_array($key, FieldSet::EXTRA_SENSITIVE_JSON_KEYS, true)),
                'in_file' => true,
            ];
        }
        // typed by an admin (Products → Edit), not in the file
        $rows[Product::PROPOSED_KEY] ??= ['json_key' => Product::PROPOSED_KEY, 'api_key' => null, 'label' => 'Proposed product name',
            'group' => 'Basic', 'type' => 'string', 'sensitive' => false, 'in_file' => false];
        // the brand's full name from Settings → Brands, next to the code ITBRND
        $rows[Product::BRAND_KEY] ??= ['json_key' => Product::BRAND_KEY, 'api_key' => null, 'label' => 'Brand name',
            'group' => 'Basic', 'type' => 'string', 'sensitive' => false, 'in_file' => false];
        if (! $withShortNamesNotInFile) {
            return $rows;
        }
        foreach ($byJson as $key => $def) {
            if (isset($rows[$key])) {
                continue;
            }
            $computed = str_starts_with($key, '_');
            $rows[$key] = [
                'json_key' => $computed ? '(from the stock file)' : $key,
                'api_key' => $def['api'],
                'label' => $def['label'],
                'group' => $def['group'],
                'type' => $def['type'],
                'sensitive' => $def['sensitive'],
                'in_file' => $computed,
            ];
        }

        return $rows;
    }
}
