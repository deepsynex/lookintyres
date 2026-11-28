<?php

use App\Feed\FeedBuilder;
use App\Feed\FeedRepository;
use App\Feed\FieldCatalogue;
use App\Feed\SnapshotStore;
use App\Models\FeedBuild;
use App\Support\Settings;

beforeEach(function () {
    Settings::flush();
    seedApp();
    useTestFeed();
});

it('builds a snapshot with normalised values, totals, orphans and skipped rows', function () {
    $r = buildTestFeed();
    expect($r['status'])->toBe('built');

    $repo = app(FeedRepository::class);
    $meta = $repo->meta();
    expect($meta['product_rows'])->toBe(5)
        ->and($meta['stock_rows'])->toBe(7)          // 8 read, 1 all-null skipped
        ->and($meta['skipped_stock_rows'])->toBe(1)
        ->and($meta['orphan_stock_codes'])->toBe(1)  // ZZ9 has no product
        ->and($meta['negative_stock_rows'])->toBe(1);

    $a1 = $repo->productAssoc('A1');
    $a2 = $repo->productAssoc('A2');
    expect($a1['_total'])->toBe(10)                  // stock file is the truth (product STOCK=99 ignored)
        ->and($a1)->not->toHaveKey('STOCK')
        ->and($a2['WIDTH'])->toBeNull()              // "" => null
        ->and($a2['OFFER'])->toBeNull()              // "." => null (no offer)
        ->and($repo->productAssoc('A3')['_total'])->toBe(-2); // negative sent as-is
});

it('waits until an upload is stable before building', function () {
    $builder = app(FeedBuilder::class);
    expect($builder->build()['status'])->toBe('waiting')   // first sighting
        ->and($builder->build()['status'])->toBe('waiting'); // < 60 s stable

    $this->travel(61)->seconds();
    expect($builder->build()['status'])->toBe('built')
        ->and($builder->build()['status'])->toBe('unchanged');
});

it('ignores a half-uploaded file and keeps serving the last good snapshot', function () {
    buildTestFeed();
    $good = app(FeedRepository::class)->id();

    $half = substr(file_get_contents(base_path('tests/Fixtures/product.json')), 0, 400);
    file_put_contents(storage_path('app/private/feed-test/product.json'), $half);
    $r = buildTestFeed();

    expect($r['status'])->toBe('skipped')
        ->and($r['message'])->toContain('incomplete')
        ->and(app(FeedRepository::class)->id())->toBe($good);
});

it('ignores broken JSON', function () {
    buildTestFeed();
    file_put_contents(storage_path('app/private/feed-test/stock.json'), '[{"ITCODE": "A1", oops}]');
    expect(buildTestFeed()['status'])->toBe('skipped');
});

it('rejects a file whose row count drops more than the threshold and alerts', function () {
    buildTestFeed();
    $good = app(FeedRepository::class)->id();
    $one = json_encode([json_decode(file_get_contents(base_path('tests/Fixtures/product.json')), true)[0]]);
    file_put_contents(storage_path('app/private/feed-test/product.json'), $one);

    $r = buildTestFeed();
    expect($r['status'])->toBe('rejected')
        ->and(app(FeedRepository::class)->id())->toBe($good)
        ->and(FeedBuild::query()->where('status', 'rejected')->count())->toBe(1);

    // admin override
    $r = app(FeedBuilder::class)->build(force: true, acceptDrop: true);
    expect($r['status'])->toBe('built');
});

it('switches atomically, keeps two snapshots and can roll back', function () {
    buildTestFeed();
    $first = app(FeedRepository::class)->id();
    $this->travel(2)->seconds();
    $p = json_decode(file_get_contents(base_path('tests/Fixtures/product.json')), true);
    $p[0]['WEBPRICE'] = 999;
    file_put_contents(storage_path('app/private/feed-test/product.json'), json_encode($p));
    buildTestFeed();
    $second = app(FeedRepository::class)->id();
    expect($second)->not->toBe($first);

    $this->travel(2)->seconds();
    file_put_contents(storage_path('app/private/feed-test/product.json'), json_encode(array_reverse($p)));
    buildTestFeed();
    expect(app(SnapshotStore::class)->list())->toHaveCount(2);

    $r = app(FeedBuilder::class)->rollback();
    expect($r['status'])->toBe('rolled_back')
        ->and(app(FeedRepository::class)->id())->toBe($second);
});

it('pre-builds the gzip full download', function () {
    buildTestFeed();
    $files = glob(app(FeedRepository::class)->snapshotDir().'/full-*.json.gz');
    expect($files)->toHaveCount(1);
    $json = json_decode(gzdecode(file_get_contents($files[0])), true);
    expect($json['meta']['total'])->toBe(5);
});

it('builds a finished upload on the first run (files untouched for over a minute)', function () {
    $builder = app(FeedBuilder::class);
    foreach ([$builder->productPath(), $builder->stockPath()] as $file) {
        touch($file, now()->subMinutes(10)->timestamp);
    }
    clearstatcache();

    expect($builder->build()['status'])->toBe('built'); // no extra wait for the next 5-minute run
});

it('skips identical re-uploads (new file date, same content) but rebuilds when the content changes', function () {
    $builder = app(FeedBuilder::class);
    expect($builder->build(force: true)['status'])->toBe('built');

    // the export uploads the same files again: only the date changes
    foreach ([$builder->productPath(), $builder->stockPath()] as $file) {
        touch($file, now()->addMinutes(3)->timestamp);
    }
    clearstatcache();
    expect($builder->build()['status'])->toBe('unchanged')
        ->and($builder->build()['status'])->toBe('unchanged'); // remembered, no rebuild loop

    // real change in the stock file -> rebuilt once settled
    $stock = json_decode(file_get_contents($builder->stockPath()), true);
    $stock[0]['STOCK'] = 99;
    file_put_contents($builder->stockPath(), json_encode($stock));
    touch($builder->stockPath(), now()->subMinutes(5)->timestamp);
    touch($builder->productPath(), now()->subMinutes(5)->timestamp);
    clearstatcache();
    expect($builder->build()['status'])->toBe('built');
});

it('picks up a changed value, a new row and a new key on the next build', function () {
    $builder = app(FeedBuilder::class);
    $builder->build(force: true);

    $products = json_decode(file_get_contents($builder->productPath()), true);
    $products[0]['ITDESC'] = 'CHANGED DESCRIPTION';                       // value changed
    $products[count($products) - 1]['NEWKEY'] = 'only in the last row';  // new key, last row only
    $products[] = ['ITCODE' => 'A9', 'ITDESC' => 'BRAND NEW ROW', 'ITBRND' => 'MIC', 'NEWKEY' => 'x']; // new row
    file_put_contents($builder->productPath(), json_encode($products));
    touch($builder->productPath(), now()->subMinutes(5)->timestamp);
    touch($builder->stockPath(), now()->subMinutes(5)->timestamp); // both files settled
    clearstatcache();

    expect($builder->build()['status'])->toBe('built');
    $repo = app(FeedRepository::class);
    $repo->refresh();

    expect($repo->rawProduct($repo->product($products[0]['ITCODE']))['ITDESC'])->toBe('CHANGED DESCRIPTION')
        ->and($repo->product('A9'))->not->toBeNull()
        ->and($repo->productKeys())->toContain('NEWKEY')                                  // admin columns, My fields
        ->and(FieldCatalogue::rows(withShortNamesNotInFile: false))->toHaveKey('NEWKEY');
});

it('names the file and the exact problem in the build message', function () {
    buildTestFeed();
    $dir = storage_path('app/private/feed-test');

    // broken row in a one-row-per-line stock file -> row + line number + the row's text
    file_put_contents("$dir/stock.json", "[\n{\"ITCODE\":\"A1\",\"STKLOC\":\"001\",\"STOCK\":4},\n{\"ITCODE\":\"A2\",\"STKLOC\":\"002\",\"STOCK\":oops},\n{\"ITCODE\":\"A3\",\"STKLOC\":\"003\",\"STOCK\":1}\n]");
    $r = buildTestFeed();
    expect($r['status'])->toBe('skipped')
        ->and($r['message'])->toContain('The stock file stock.json (storage/app/private/feed-test/stock.json')
        ->toContain('is not valid JSON')->toContain('Row 2 (line 3) is broken')->toContain('"STOCK":oops');

    // half-uploaded product file -> says which file, its size and how it ends
    useTestFeed();
    file_put_contents("$dir/product.json", substr(file_get_contents(base_path('tests/Fixtures/product.json')), 0, 400));
    $r = buildTestFeed();
    expect($r['message'])->toContain('The product file product.json (storage/app/private/feed-test/product.json')
        ->toContain("does not end with ']'")->toContain('it ends with:');

    // missing key -> which key, and the keys that were found
    useTestFeed();
    file_put_contents("$dir/stock.json", '[{"ITCODE":"A1","STKLOC":"001","QTY":4}]');
    $r = buildTestFeed();
    expect($r['message'])->toContain('The stock file stock.json')
        ->toContain('missing the required key(s) STOCK')->toContain('Keys found in the first row: ITCODE, STKLOC, QTY');

    // file not there -> which one and which .env setting
    useTestFeed();
    unlink("$dir/product.json");
    $r = buildTestFeed();
    expect($r['status'])->toBe('failed')
        ->and($r['message'])->toContain('Feed file not found: the product file product.json')->toContain('FEED_PRODUCT_PATH');
});

it('finds the broken row in a one-line JSON file too', function () {
    expect(FeedBuilder::locateJsonError('[{"ITCODE":"A1"},{"ITCODE":"A2",},{"ITCODE":"A3"}]'))
        ->toContain('Row 2 (line 1) is broken')->toContain('{"ITCODE":"A2",}')
        ->and(FeedBuilder::locateJsonError('{"ITCODE":"A1"}'))->toContain('must start with [');
});

it('shows the full build message in a pop-up on the Feed builds page', function () {
    seedApp();
    buildTestFeed();
    file_put_contents(storage_path('app/private/feed-test/stock.json'), '[{"ITCODE":"A1","STKLOC":"001","QTY":4}]');
    buildTestFeed();
    $build = FeedBuild::query()->where('status', 'skipped')->latest('id')->firstOrFail();

    \Filament\Facades\Filament::setCurrentPanel(\Filament\Facades\Filament::getPanel('admin'));
    \Livewire\Livewire::actingAs(superAdmin())->test(\App\Filament\Resources\FeedBuilds\Pages\ListFeedBuilds::class)
        ->mountTableAction('details', $build)
        ->assertSee('missing the required key(s) STOCK')->assertSee('Keys found in the first row: ITCODE, STKLOC, QTY');
});
