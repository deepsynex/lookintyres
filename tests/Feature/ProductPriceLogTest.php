<?php

/*
| product_price_log: the feed build adds a row (the new values) when a product's stock or a price
| changes, and when a product is new. A build that changes nothing adds nothing.
*/

use App\Feed\FeedDatabaseSync;
use App\Models\Product;
use App\Models\ProductPriceLog;
use App\Support\Settings;
use Illuminate\Support\Facades\DB;

beforeEach(function () {
    Settings::flush();
    seedApp();
    useTestFeed();
    buildTestFeed();
});

it('logs every product once when it first appears, and nothing when a build changes nothing', function () {
    $a1 = ProductPriceLog::query()->where('code', 'A1')->get();

    expect(ProductPriceLog::query()->count())->toBe(5)
        ->and($a1)->toHaveCount(1)
        ->and($a1[0]->product_id)->toBe(Product::query()->where('code', 'A1')->value('id'))
        ->and($a1[0]->stock)->toBe(10.0)->and($a1[0]->sprice)->toBe(350.0)->and($a1[0]->sprice1)->toBe(360.0)
        ->and($a1[0]->created_at)->not->toBeNull();

    expect(app(FeedDatabaseSync::class)->sync(full: true)['logged'])->toBe(0);
    expect(app(FeedDatabaseSync::class)->sync(full: false)['logged'])->toBe(0);
    expect(ProductPriceLog::query()->count())->toBe(5);
});

it('logs the new values when the feed brings another price or stock', function (bool $full) {
    // what the table held before this build: an older price for A1, an older stock for A5
    $data = json_decode(DB::table('products')->where('code', 'A1')->value('data'), true);
    DB::table('products')->where('code', 'A1')->update(['sprice1' => 340, 'data' => json_encode(['SPRICE1' => 340] + $data)]);
    DB::table('products')->where('code', 'A5')->update(['stock_total' => 9]);

    $r = app(FeedDatabaseSync::class)->sync(full: $full);

    $a1 = ProductPriceLog::query()->where('code', 'A1')->latest('id')->first();
    $a5 = ProductPriceLog::query()->where('code', 'A5')->latest('id')->first();
    expect($r['logged'])->toBe(2)
        ->and(ProductPriceLog::query()->count())->toBe(7)
        ->and($a1->sprice1)->toBe(360.0)->and($a1->stock)->toBe(10.0)
        ->and($a5->stock)->toBe(3.0)
        ->and(ProductPriceLog::query()->where('code', 'A2')->count())->toBe(1); // untouched product: no new row
})->with(['full copy' => true, 'automatic build' => false]);

it('logs a product that is new to the table', function () {
    $id = Product::query()->where('code', 'A3')->value('id');
    DB::table('product_price_log')->where('code', 'A3')->delete();
    DB::table('products')->where('code', 'A3')->delete();

    expect(app(FeedDatabaseSync::class)->sync(full: false)['logged'])->toBe(1);
    $row = ProductPriceLog::query()->where('code', 'A3')->sole();
    expect($row->product_id)->not->toBe($id)->and($row->product_id)->toBe(Product::query()->where('code', 'A3')->value('id'));
});

it('shows the log in the admin under System, read-only, to admins with the section', function () {
    $lw = Livewire\Livewire::actingAs(superAdmin())->test(App\Filament\Resources\ProductPriceLogs\Pages\ListProductPriceLogs::class);
    $lw->assertOk()->assertCanSeeTableRecords(ProductPriceLog::query()->get())
        ->assertTableColumnExists('stock')->assertTableColumnExists('sprice1')
        ->searchTable('A5')->assertCountTableRecords(1);

    $resource = App\Filament\Resources\ProductPriceLogs\ProductPriceLogResource::class;
    expect($resource::getNavigationGroup())->toBe('System')
        ->and($resource::canCreate())->toBeFalse()
        ->and($resource::canViewAny())->toBeTrue();

    $staff = staffUser();
    $staff->syncPermissions(['section.brands']); // not "System → Price log"
    $this->actingAs($staff->refresh())->get('/admin/price-log')->assertForbidden();
});
