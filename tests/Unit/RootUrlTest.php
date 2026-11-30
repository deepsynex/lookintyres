<?php

use App\Providers\AppServiceProvider;

it('builds the site root without /public', function (string $appUrl, ?string $root) {
    expect(AppServiceProvider::rootUrl($appUrl))->toBe($root);
})->with([
    ['https://api.hditsolutions.com', 'https://api.hditsolutions.com'],
    ['https://api.hditsolutions.com/', 'https://api.hditsolutions.com'],
    ['https://api.hditsolutions.com/public', 'https://api.hditsolutions.com'],
    ['https://api.hditsolutions.com/public/', 'https://api.hditsolutions.com'],
    ['https://api.hditsolutions.com/publicity', 'https://api.hditsolutions.com/publicity'],
    ['not a url', null],
    ['', null],
]);
