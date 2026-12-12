<?php

use App\Feed\FeedBuilder;
use App\Feed\FeedRepository;
use App\Models\FeedBuild;
use App\Support\Settings;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;

beforeEach(function () {
    Settings::flush();
    seedApp();
    useTestFeed();
    config([
        'feed.api.url' => 'https://erp.test/api/data',
        'feed.api.token' => 'test-token',
        'feed.api.product_query' => 'ITGRP=TYRE',
        'feed.api.page_size' => 2, // 5 products = 3 pages, 8 stock rows = 4 pages
        'feed.api.retry_ms' => 0,
    ]);
    $this->tables = [
        'ITMAST' => json_decode(file_get_contents(base_path('tests/Fixtures/product.json')), true),
        'ITSTK' => json_decode(file_get_contents(base_path('tests/Fixtures/stock.json')), true),
    ];
    $this->erpStatus = 200;   // e.g. 401 = wrong token
    $this->erpExtraTotal = 0; // the API reports this many more rows than it sends

    // the ERP API: {"table","total","page","limit","totalPages","count","data"} per page
    Http::fake(['erp.test/*' => function (Request $request) {
        if ($this->erpStatus !== 200) {
            return Http::response(['error' => 'Invalid token'], $this->erpStatus);
        }
        parse_str((string) parse_url($request->url(), PHP_URL_QUERY), $q);
        $table = basename((string) parse_url($request->url(), PHP_URL_PATH));
        $rows = $this->tables[$table];
        [$size, $page] = [(int) $q['_limit'], (int) $q['_page']];
        $data = array_slice($rows, ($page - 1) * $size, $size);
        $total = count($rows) + $this->erpExtraTotal;

        return Http::response(['table' => $table, 'total' => $total, 'page' => $page, 'limit' => $size,
            'totalPages' => (int) ceil($total / $size), 'count' => count($data), 'data' => $data]);
    }]);
});

/** The feed repository, re-read after a build. */
function repoNow(): FeedRepository
{
    app(FeedRepository::class)->refresh();

    return app(FeedRepository::class);
}

it('builds the feed from the ERP API: every page of ITMAST and ITSTK, with the token, at once', function () {
    $r = app(FeedBuilder::class)->build(); // a scheduled build: no wait, the API files are complete
    expect($r['status'])->toBe('built');

    $meta = repoNow()->meta();
    expect($meta['product_rows'])->toBe(5)->and($meta['stock_rows'])->toBe(7);

    Http::assertSentCount(3 + 4);
    Http::assertSent(fn (Request $req) => $req->hasHeader('Authorization', 'Bearer test-token')
        && str_starts_with($req->url(), 'https://erp.test/api/data/ITMAST?')
        && $req['ITGRP'] === 'TYRE' && (int) $req['_limit'] === 2 && (int) $req['_page'] === 3);
    Http::assertSent(fn (Request $req) => str_starts_with($req->url(), 'https://erp.test/api/data/ITSTK?')
        && ! isset($req['ITGRP']) && (int) $req['_page'] === 4);
});

it('does not rebuild when the API data did not change, but does when it did', function () {
    $builder = app(FeedBuilder::class);
    expect($builder->build()['status'])->toBe('built');

    $file = $builder->productPath();
    $mtime = filemtime($file);
    $this->travel(5)->minutes();
    expect($builder->build()['status'])->toBe('unchanged');
    clearstatcache();
    expect(filemtime($file))->toBe($mtime); // same data: the file is not rewritten

    $this->tables['ITMAST'][0]['ITDESC'] = 'CHANGED IN THE ERP';
    expect($builder->build()['status'])->toBe('built')
        ->and(repoNow()->productAssoc('A1')['ITDESC'])->toBe('CHANGED IN THE ERP');
});

it('fails clearly on a wrong token and keeps serving the last good snapshot', function () {
    expect(app(FeedBuilder::class)->build()['status'])->toBe('built');
    $good = repoNow()->id();
    $sent = count(Http::recorded());

    $this->erpStatus = 401;
    $r = app(FeedBuilder::class)->build(force: true, userId: superAdmin()->id);

    expect($r['status'])->toBe('failed')
        ->and($r['message'])->toContain('HTTP 401')->toContain('Invalid token')->toContain('FEED_API_TOKEN')
        ->and($r['message'])->not->toContain('test-token')
        ->and(repoNow()->id())->toBe($good)
        ->and(FeedBuild::query()->latest('id')->first()->status)->toBe('failed')
        ->and(count(Http::recorded()) - $sent)->toBe(1); // a wrong token is not tried again
});

it('does not use a download that is missing rows', function () {
    expect(app(FeedBuilder::class)->build()['status'])->toBe('built');
    $before = file_get_contents(app(FeedBuilder::class)->productPath());

    $this->tables['ITMAST'][0]['ITDESC'] = 'CHANGED IN THE ERP';
    $this->erpExtraTotal = 1; // says 6 products, sends 5
    $r = app(FeedBuilder::class)->build(force: true, userId: superAdmin()->id);

    expect($r['status'])->toBe('failed')
        ->and($r['message'])->toContain('received 5 rows, but the API said 6')
        ->and(file_get_contents(app(FeedBuilder::class)->productPath()))->toBe($before);
});

it('builds from the FTP files when no API is set', function () {
    config(['feed.api.url' => null]);

    expect(buildTestFeed()['status'])->toBe('built');
    Http::assertNothingSent();
});

it('writes decimals as the API sends them, whatever the server\'s serialize_precision', function () {
    $before = ini_set('serialize_precision', '100');
    $this->tables['ITMAST'][0]['WAVRG'] = 228.78;
    try {
        expect(app(FeedBuilder::class)->build()['status'])->toBe('built');
    } finally {
        ini_set('serialize_precision', $before);
    }
    expect(file_get_contents(app(FeedBuilder::class)->productPath()))->toContain('"WAVRG":228.78')->not->toContain('228.7800000');
});
