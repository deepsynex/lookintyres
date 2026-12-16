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

    'contract_version' => '1.3.0',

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

    // IP geolocation databases for the API logs (DB-IP Lite or MaxMind GeoLite2; `geoip:update`, monthly).
    'geoip_database' => storage_path('app/private/geoip/city.mmdb'),
    'geoip_asn_database' => storage_path('app/private/geoip/asn.mmdb'),

    'currency' => 'AED',

    // Mobile app API (/api/app/v1). token_days: a login token stops working after this many days;
    // 0 = it works until the user logs out or changes the password. .env APP_TOKEN_DAYS.
    'app' => [
        'token_days' => (int) env('APP_TOKEN_DAYS', 0),
    ],

    // Admin → System → Console (artisan commands from the browser, Super Admin only). .env ADMIN_CONSOLE=false hides it.
    'admin_console' => (bool) env('ADMIN_CONSOLE', true),
    // ...and shell commands there too (ls, git, composer …). .env ADMIN_CONSOLE_SHELL=false = artisan only.
    'admin_console_shell' => (bool) env('ADMIN_CONSOLE_SHELL', true),

    // Stock held by a PENDING order is released automatically after this many minutes (the order stays
    // pending; confirming it holds the stock again). .env RESERVE_RELEASE_MINUTES; 0 = never.
    'reserve_release_minutes' => (int) env('RESERVE_RELEASE_MINUTES', 0),

    // Items in a customer's cart are held (taken off the stock other customers see) for this many
    // minutes after the line was added or its quantity changed. .env CART_HOLD_MINUTES; 0 = while in the cart.
    'cart_hold_minutes' => (int) env('CART_HOLD_MINUTES', 60),

    // Deprecated endpoints (PLAN §10.1): route name (without "api.v1.") => sunset date + migration guide.
    // Example: 'stock.index' => ['sunset' => '2027-06-01', 'link' => 'https://api.klever.ae/docs#migrate-v2'],
    'deprecations' => [],

    // API v2 (/api/v2/...): same as v1, but only products of this year and newer (year = ITSCAT).
    // 2015 = "above 2014".
    'v2' => [
        'min_year' => (int) env('API_V2_MIN_YEAR', 2015),
    ],
];
