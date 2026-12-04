<?php

/*
| Brands table: feed brand code (ITBRND) -> full name, loaded from database/data/brands.json.
*/

use App\Models\Brand;
use Database\Seeders\BrandSeeder;

beforeEach(fn () => Brand::flushMap());

it('loads every brand from the brand list with its code', function () {
    $list = json_decode(file_get_contents(database_path(BrandSeeder::FILE)), true);

    expect(Brand::query()->count())->toBe(count($list)) // filled when the table is created
        ->and(Brand::nameFor('BR'))->toBe('BRIDGESTONE')
        ->and(Brand::nameFor('MIC'))->toBe('MICHELIN')
        ->and(Brand::nameFor('16.928'))->toBe('16.9R28')
        ->and(Brand::nameFor('NOPE'))->toBeNull();
});

it('can be loaded again without duplicates, updating changed names', function () {
    Brand::query()->where('code', 'BR')->update(['name' => 'OLD NAME']);
    Brand::query()->where('code', 'ZTX')->delete();
    $before = Brand::query()->count();

    (new BrandSeeder)->run();

    expect(Brand::query()->count())->toBe($before + 1)            // ZTX back, nothing doubled
        ->and(Brand::nameFor('BR'))->toBe('BRIDGESTONE')           // name refreshed from the file
        ->and(Brand::query()->where('code', 'BR')->count())->toBe(1);
});
