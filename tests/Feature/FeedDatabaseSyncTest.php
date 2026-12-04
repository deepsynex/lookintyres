<?php

use App\Feed\FeedBuilder;
use App\Feed\FeedDatabaseSync;
use App\Feed\FeedRepository;
use App\Models\Product;
use App\Models\Stock;
use App\Support\Settings;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

beforeEach(function () {
    Settings::flush();
    seedApp();
    useTestFeed();
});

it('copies products and stock into the database after a build', function () {
    $r = buildTestFeed();

    expect($r['status'])->toBe('built')
        ->and($r['message'])->toContain('Database copy (all fields): 5 products, 7 stock rows.')
        ->and(Product::query()->count())->toBe(5)
        ->and(Stock::query()->count())->toBe(7);

    $file = collect(json_decode(file_get_contents(base_path('tests/Fixtures/product.json')), true))->keyBy('ITCODE');
    $a1 = Product::query()->where('code', 'A1')->firstOrFail();
    expect($a1->description)->toBe('MIC 205/55R16 91V PILOT SPORT 5')
        ->and($a1->brand_code)->toBe('MIC')
        ->and($a1->item_group)->toBe('TYRE')
        ->and((float) $a1->sprice)->toBe(350.0)
        ->and((float) $a1->fitting_price)->toBe(25.0)
        ->and((float) $a1->stock_total)->toBe(10.0)       // from the stock file (4 + 6), like the API
        ->and($a1->data)->toBe($file['A1'])                // every field exactly as in the file
        ->and($a1->snapshot_id)->toBe(app(FeedRepository::class)->id())
        ->and($a1->stocks()->pluck('location')->sort()->values()->all())->toBe(['001', '002']);

    $orphan = Stock::query()->where('product_code', 'ZZ9')->firstOrFail();
    expect($orphan->orphan)->toBeTrue()
        ->and((float) $orphan->quantity)->toBe(7.0)
        ->and($orphan->data)->toBe(['ITCODE' => 'ZZ9', 'STKLOC' => '004', 'STOCK' => 7]);
});

it('keeps product ids, updates changed rows and removes codes that left the feed', function () {
    buildTestFeed();
    $id = Product::query()->where('code', 'A1')->value('id');

    $products = json_decode(file_get_contents(base_path('tests/Fixtures/product.json')), true);
    $products[0]['ITDESC'] = 'NEW TEXT';
    $products = array_values(array_filter($products, fn ($p) => $p['ITCODE'] !== 'A5'));
    file_put_contents(storage_path('app/private/feed-test/product.json'), json_encode($products));
    $this->travel(2)->seconds();
    expect(buildTestFeed()['status'])->toBe('built');

    $a1 = Product::query()->where('code', 'A1')->firstOrFail();
    expect($a1->id)->toBe($id)
        ->and($a1->description)->toBe('NEW TEXT')
        ->and($a1->data['ITDESC'])->toBe('NEW TEXT')
        ->and(Product::query()->where('code', 'A5')->exists())->toBeFalse()
        ->and(Product::query()->count())->toBe(4)
        ->and(Stock::query()->count())->toBe(7)            // stock rows replaced, not added
        ->and(Stock::query()->where('product_code', 'A5')->value('orphan'))->toBeTrue();
});

it('follows a rollback to the previous snapshot', function () {
    buildTestFeed();
    $products = json_decode(file_get_contents(base_path('tests/Fixtures/product.json')), true);
    $products[0]['ITDESC'] = 'SECOND BUILD';
    file_put_contents(storage_path('app/private/feed-test/product.json'), json_encode($products));
    $this->travel(2)->seconds();
    buildTestFeed();
    expect(Product::query()->where('code', 'A1')->value('description'))->toBe('SECOND BUILD');

    app(FeedBuilder::class)->rollback();
    expect(Product::query()->where('code', 'A1')->value('description'))->toBe('MIC 205/55R16 91V PILOT SPORT 5')
        ->and(Product::query()->distinct()->pluck('snapshot_id')->all())->toBe([app(FeedRepository::class)->id()]);
});

it('never fails the build when the database copy fails', function () {
    $this->mock(FeedDatabaseSync::class, function ($m) {
        $m->shouldReceive('ready')->andReturnTrue();
        $m->shouldReceive('sync')->andThrow(new RuntimeException('disk full'));
    });

    $r = buildTestFeed();
    expect($r['status'])->toBe('built')
        ->and($r['message'])->toContain('Database copy failed (the API is not affected): disk full')
        ->and(app(FeedRepository::class)->available())->toBeTrue();
});

it('skips the copy quietly before the tables exist', function () {
    Schema::drop('stocks');
    Schema::drop('products');

    $r = buildTestFeed();
    expect($r['status'])->toBe('built')
        ->and($r['message'])->not->toContain('Database copy');

    $this->artisan('feed:sync-db')->assertFailed();
});

it('copies the current snapshot with feed:sync-db', function () {
    buildTestFeed();
    DB::table('stocks')->delete();
    DB::table('products')->delete();

    $this->artisan('feed:sync-db')->expectsOutputToContain('5 products, 7 stock rows')->assertSuccessful();
    expect(Product::query()->count())->toBe(5)->and(Stock::query()->count())->toBe(7);
});

/** Write the test files and let the next automatic (scheduler) build pick them up. */
function autoBuild(?array $products = null, ?array $stock = null): array
{
    $b = app(FeedBuilder::class);
    if ($products !== null) {
        file_put_contents($b->productPath(), json_encode($products));
    }
    if ($stock !== null) {
        file_put_contents($b->stockPath(), json_encode($stock));
    }
    touch($b->productPath(), now()->subMinutes(5)->timestamp);
    touch($b->stockPath(), now()->subMinutes(5)->timestamp);
    clearstatcache();
    $r = $b->build(); // no force = the scheduler's build
    app(FeedRepository::class)->refresh();

    return $r;
}

it('updates only STOCK and the prices on an automatic build, and everything on a manual build', function () {
    buildTestFeed(); // manual: full copy
    $file = json_decode(file_get_contents(base_path('tests/Fixtures/product.json')), true);
    $stock = json_decode(file_get_contents(base_path('tests/Fixtures/stock.json')), true);
    $a2Updated = Product::query()->where('code', 'A2')->value('updated_at');
    $this->travel(5)->minutes();

    $p = $file;
    $p[0]['ITDESC'] = 'NEW NAME';     // not a listed field: stays as it was
    $p[0]['ITBRND'] = 'XXX';          // not listed
    $p[0]['SPRICE'] = 999;            // listed
    $p[0]['CPRICE1'] = 888.5;         // listed
    $p = array_values(array_filter($p, fn ($r) => $r['ITCODE'] !== 'A5')); // left the feed
    $p[] = ['ITCODE' => 'A9', 'ITDESC' => 'BRAND NEW', 'ITBRND' => 'MIC', 'SPRICE' => 50]; // new
    $stock[0]['STOCK'] = 40;          // A1 @ 001: 4 -> 40

    $r = autoBuild($p, $stock);
    expect($r['status'])->toBe('built')
        ->and($r['message'])->toContain('Database update (STOCK, SPRICE, SPRICE1, WPRICE, CPRICE, CPRICE1): 1 products changed, 1 new');

    $a1 = Product::query()->where('code', 'A1')->firstOrFail();
    expect($a1->description)->toBe('MIC 205/55R16 91V PILOT SPORT 5')    // unchanged
        ->and($a1->data['ITDESC'])->toBe('MIC 205/55R16 91V PILOT SPORT 5')
        ->and($a1->brand_code)->toBe('MIC')
        ->and((float) $a1->sprice)->toBe(999.0)                            // updated: column + data
        ->and($a1->data['SPRICE'])->toBe(999)
        ->and((float) $a1->cprice1)->toBe(888.5)
        ->and((float) $a1->stock_total)->toBe(46.0)                        // 40 + 6
        ->and(array_keys($a1->data))->toBe(array_keys($file[0]))           // key order kept
        ->and(Product::query()->where('code', 'A9')->value('description'))->toBe('BRAND NEW') // new: in full
        ->and(Product::query()->where('code', 'A5')->exists())->toBeTrue() // kept until a manual build
        ->and(Product::query()->where('code', 'A2')->value('updated_at')->eq($a2Updated))->toBeTrue() // unchanged row not written
        ->and((float) Stock::query()->where('product_code', 'A1')->where('location', '001')->value('quantity'))->toBe(40.0);

    // manual build: every field, removed products deleted
    $this->travel(2)->seconds();
    expect(app(FeedBuilder::class)->build(force: true)['message'])->toContain('Database copy (all fields)');
    $a1->refresh();
    expect($a1->description)->toBe('NEW NAME')
        ->and($a1->brand_code)->toBe('XXX')
        ->and($a1->data)->toBe(json_decode(file_get_contents(app(FeedBuilder::class)->productPath()), true)[0]) // exactly as in the file
        ->and(Product::query()->where('code', 'A5')->exists())->toBeFalse();
});

it('adds every product on an automatic build when the table is still empty', function () {
    $r = autoBuild();
    expect($r['status'])->toBe('built')
        ->and($r['message'])->toContain('0 products changed, 5 new, 7 stock rows')
        ->and(Product::query()->count())->toBe(5);
});

it('does a field update with feed:sync-db --fields-only', function () {
    buildTestFeed();
    $this->artisan('feed:sync-db --fields-only')->expectsOutputToContain('0 products changed, 0 new, 7 stock rows')->assertSuccessful();
});
