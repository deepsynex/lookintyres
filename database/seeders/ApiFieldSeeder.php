<?php

namespace Database\Seeders;

use App\Models\ApiField;
use Illuminate\Database\Seeder;

/** api_fields seeded from the JSON keys (PLAN §5 table). The product file's STOCK is never exposed. */
class ApiFieldSeeder extends Seeder
{
    public const FIELDS = [
        // json_key, api_key, label, type, group, sensitive, default, description
        ['ITCODE', 'item_code', 'Item code', 'string', 'Basic', false, true, 'Unique item code.'],
        ['ITDESC', 'description', 'Description', 'string', 'Basic', false, true, 'Item description as in the feed.'],
        ['ITCATE', 'category', 'Category', 'string', 'Basic', false, true, 'Category code.'],
        ['ITGRP', 'group', 'Group', 'string', 'Basic', false, true, 'Item group, e.g. TYRE.'],
        ['ITBRND', 'brand', 'Brand code', 'string', 'Basic', false, true, 'Brand code exactly as in the feed (BR, MIC, P…). No brand-name list in Phase 1.'],
        ['ITORGN', 'origin_code', 'Origin code', 'string', 'Basic', false, true, 'Country of origin code, e.g. JP.'],
        ['ITORIGIN', 'origin', 'Origin', 'string', 'Basic', false, true, 'Country of origin, e.g. JAPAN.'],
        ['ITSIZE', 'rim_size', 'Rim size', 'string', 'Size', false, true, 'Rim size in inches.'],
        ['WIDTH', 'width', 'Width', 'string', 'Size', false, true, 'Section width, e.g. 205.'],
        ['RATIO', 'ratio', 'Ratio', 'string', 'Size', false, true, 'Aspect ratio, e.g. 55.'],
        ['DIAMETER', 'diameter', 'Diameter', 'string', 'Size', false, true, 'Rim diameter, e.g. 16.'],
        ['WEBPRICE', 'price', 'Price', 'number', 'Price', false, true, 'Web price in AED.'],
        ['OFFER', 'offer', 'Offer', 'string', 'Price', false, true, 'Current offer text; null when there is no offer.'],
        ['FITTPRICE', 'fitting_price', 'Fitting price', 'number', 'Price', false, true, 'Fitting price in AED.'],
        ['SPRICE', 'special_price', 'Special price', 'number', 'Price', true, false, 'Special price in AED.'],
        ['SPRICE1', 'special_price_1', 'Special price 1', 'number', 'Price', true, false, 'Second special price in AED.'],
        ['RATE', 'rate', 'Rate', 'number', 'Cost', true, false, 'Rate.'],
        ['WAVRG', 'cost', 'Cost (weighted avg.)', 'number', 'Cost', true, false, 'Weighted average cost.'],
        ['PERC', 'margin_perc', 'Margin %', 'number', 'Cost', true, false, 'Margin percentage.'],
        ['_total', 'total_stock', 'Total stock', 'number', 'Stock', false, true, 'Sum of all warehouse rows in the stock file. Can be negative.'],
        ['_stocks', 'stocks', 'Stock per warehouse', 'list', 'Stock', false, true, 'List of {warehouse, quantity}. Returned with include=stocks and on single-item endpoints.'],
    ];

    public function run(): void
    {
        foreach (self::FIELDS as $i => [$json, $api, $label, $type, $group, $sensitive, $default, $desc]) {
            ApiField::query()->updateOrCreate(['json_key' => $json], [
                'api_key' => $api,
                'label' => $label,
                'type' => $type,
                'group' => $group,
                'is_sensitive' => $sensitive,
                'is_default' => $default,
                'filterable' => $json !== '_stocks',
                'sortable' => $json !== '_stocks',
                'sort_order' => ($i + 1) * 10,
                'description' => $desc,
            ]);
        }
    }
}
