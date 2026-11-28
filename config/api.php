<?php

/*
|--------------------------------------------------------------------------
| Versions (PLAN §10)
|--------------------------------------------------------------------------
| contract_version: what API customers integrate with. Bump ONLY when an
|   `(api)` change ships. Sent as X-API-Version on every API response.
| product_version: the whole system (admin + portal + API code). Moves on
|   every release; shown in the portal footer and /health.
*/

return [

    'contract_version' => '1.1.0',

    'product_version' => env('APP_RELEASE', '1.0.0'),
    'build_date' => env('APP_BUILD_DATE'),
    'commit' => env('APP_COMMIT'),

    // "raw": products and stock rows exactly as in the JSON files (all keys, original names and values).
    // "mapped": the short renamed fields (item_code, price, …) from App\Feed\FieldSet, the same for everyone.
    'output' => env('API_OUTPUT', 'raw'),

    'per_page_default' => 100,
    'per_page_max' => 500,

    // Hidden abuse guard (§6.1 step 5). Not a customer rate limit.
    'abuse_guard' => [
        'enabled' => true,
        'per_minute' => 300,
    ],

    // GeoLite2 City database (monthly update, §2).
    'geoip_database' => storage_path('app/private/geoip/GeoLite2-City.mmdb'),
    'geoip_asn_database' => storage_path('app/private/geoip/GeoLite2-ASN.mmdb'),

    'currency' => 'AED',

    // Deprecated endpoints (PLAN §10.1): route name (without "api.v1.") => sunset date + migration guide.
    // Example: 'stock.index' => ['sunset' => '2027-06-01', 'link' => 'https://api.klever.ae/docs#migrate-v2'],
    'deprecations' => [],

    // API v2 (/api/v2/...): same as v1, but only products of this year and newer (year = ITSCAT).
    // 2015 = "above 2014".
    'v2' => [
        'min_year' => (int) env('API_V2_MIN_YEAR', 2015),
    ],
];
