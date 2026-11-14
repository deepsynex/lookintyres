<?php

use App\Feed\FeedArchive;
use App\Feed\FeedRepository;
use App\Filament\Pages\FeedUpload;
use App\Support\Settings;
use Illuminate\Http\UploadedFile;
use Livewire\Livewire;
use Spatie\Activitylog\Models\Activity;

beforeEach(function () {
    Settings::flush();
    seedApp();
    useTestFeed();
    buildTestFeed();
});

function productJson(int $n = 5, string $price = '100'): string
{
    $rows = [];
    for ($i = 1; $i <= $n; $i++) {
        $rows[] = ['ITCODE' => "U$i", 'ITDESC' => "UPLOAD 205/55R16 #$i", 'ITBRND' => 'BR', 'ITCATE' => '2055516', 'ITGRP' => 'TYRE', 'ITORGN' => 'JP', 'ITORIGIN' => 'JAPAN', 'ITSIZE' => '16', 'WIDTH' => '205', 'RATIO' => '55', 'DIAMETER' => '16', 'WEBPRICE' => (float) $price, 'OFFER' => '', 'FITTPRICE' => 0, 'SPRICE' => 0, 'SPRICE1' => 0, 'RATE' => 0, 'WAVRG' => 0, 'PERC' => 0, 'STOCK' => 0];
    }

    return json_encode($rows);
}

it('uploads a new product file, keeps the old one, and rebuilds the feed', function () {
    $old = file_get_contents(app(FeedArchive::class)->currentPath('product'));

    Livewire::actingAs(superAdmin())->test(FeedUpload::class)
        ->callAction('uploadFiles', data: ['product' => UploadedFile::fake()->createWithContent('product-tire-wisdom.json', productJson(6)), 'build_now' => true])
        ->assertNotified('Uploaded and feed rebuilt');

    // new file is live
    expect(app(FeedRepository::class)->refresh() ?? app(FeedRepository::class)->product('U6'))->not->toBeNull()
        ->and(app(FeedRepository::class)->meta()['product_rows'])->toBe(6);

    // old file kept in the archive, byte for byte
    $v = app(FeedArchive::class)->versions();
    expect($v)->toHaveCount(1)
        ->and($v[0]['reason'])->toBe('before admin upload')
        ->and(file_get_contents(app(FeedArchive::class)->versionFile($v[0]['id'], 'product')))->toBe($old);

    expect(Activity::query()->where('event', 'uploaded')->exists())->toBeTrue();
});

it('rejects a broken file and keeps the current one live', function () {
    $before = file_get_contents(app(FeedArchive::class)->currentPath('product'));
    Livewire::actingAs(superAdmin())->test(FeedUpload::class)
        ->callAction('uploadFiles', data: ['product' => UploadedFile::fake()->createWithContent('product.json', '[{"ITCODE": "A1", broken')])
        ->assertNotified('File not accepted');

    expect(file_get_contents(app(FeedArchive::class)->currentPath('product')))->toBe($before)
        ->and(app(FeedArchive::class)->versions())->toBeEmpty();
});

it('rejects a stock file uploaded in the product slot', function () {
    Livewire::actingAs(superAdmin())->test(FeedUpload::class)
        ->callAction('uploadFiles', data: ['product' => UploadedFile::fake()->createWithContent('stock.json', file_get_contents(base_path('tests/Fixtures/stock.json')))])
        ->assertNotified('File not accepted');
});

it('restores an archived version (archiving the current files first)', function () {
    Livewire::actingAs(superAdmin())->test(FeedUpload::class)
        ->callAction('uploadFiles', data: ['product' => UploadedFile::fake()->createWithContent('p.json', productJson(6))]);
    $first = app(FeedArchive::class)->versions()[0]['id'];

    Livewire::actingAs(superAdmin())->test(FeedUpload::class)
        ->callTableAction('restore', $first);

    app(FeedRepository::class)->refresh();
    expect(app(FeedRepository::class)->meta()['product_rows'])->toBe(5)          // original fixture is back
        ->and(app(FeedArchive::class)->versions())->toHaveCount(2);              // the uploaded file was kept too
});

it('is hidden from Staff', function () {
    $this->actingAs(staffUser())->get('/admin/feed-upload')->assertForbidden();
});

it('opens for a Super Admin', function () {
    $this->actingAs(superAdmin())->get('/admin/feed-upload')->assertOk()->assertSee('Upload files');
});
