<?php

use App\Feed\FeedBuilder;
use App\Feed\FeedRepository;
use Illuminate\Support\Facades\File;

beforeEach(function () {
    seedApp();
    useTestFeed();
});

it('resolves relative paths inside storage/app/private and keeps absolute paths', function () {
    expect(FeedBuilder::resolvePath('feed/p.json'))->toBe(storage_path('app/private/feed/p.json'))
        ->and(FeedBuilder::resolvePath('/home/user/feeds/p.json'))->toBe('/home/user/feeds/p.json')
        ->and(FeedBuilder::resolvePath('C:/feeds/p.json'))->toBe('C:/feeds/p.json')
        ->and(FeedBuilder::resolvePath('C:\feeds\p.json'))->toBe('C:\feeds\p.json');
});

it('builds from files at an absolute path set in .env', function () {
    $dir = storage_path('framework/testing/abs-feed');
    File::ensureDirectoryExists($dir);
    copy(base_path('tests/Fixtures/product.json'), "$dir/my-products.json");
    copy(base_path('tests/Fixtures/stock.json'), "$dir/my-stock.json");
    config(['feed.product_path' => "$dir/my-products.json", 'feed.stock_path' => "$dir/my-stock.json"]);

    $r = app(FeedBuilder::class)->build(force: true);

    expect($r['status'])->toBe('built');
    app(FeedRepository::class)->refresh();
    expect(app(FeedRepository::class)->meta()['product_file'])->toBe('my-products.json');
    File::deleteDirectory($dir);
});

it('names the full missing path when the .env path is wrong', function () {
    config(['feed.product_path' => 'feed/does-not-exist.json']);

    $r = app(FeedBuilder::class)->build(force: true);

    expect($r['status'])->toBe('failed')
        ->and($r['message'])->toContain(storage_path('app/private/feed/does-not-exist.json'))
        ->and($r['message'])->toContain('FEED_PRODUCT_PATH');
});

it('shows the files in use on the Settings page', function () {
    $this->actingAs(superAdmin())->get('/admin/settings')->assertOk()
        ->assertSee('FEED_PRODUCT_PATH')->assertSee('Found');
});
