<?php

/*
| Customer Shop, cart and checkout read products and stock from the database tables (DatabaseFeed),
| with a Location filter. Fixture: A1 (MIC) 4 @001 + 6 @002, A5 (P) 1 @001 + 2 @003.
*/

use App\Feed\DatabaseFeed;
use App\Feed\FeedRepository;
use App\Feed\ShopFeed;
use App\Models\CompanyUser;
use App\Models\Location;
use App\Portal\Pages\ProductBrowser;
use App\Support\Cart;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;

beforeEach(function () {
    config(['api.output' => 'raw']);
    seedApp();
    useTestFeed();
    buildTestFeed();
    [$this->company] = companyWithKey();
    $this->user = CompanyUser::query()->create(['company_id' => $this->company->id, 'name' => 'Shop user', 'email' => 'shopdb@a.test', 'role' => 'owner', 'password' => 'Secret123!'])->refresh();
    Filament::setCurrentPanel(Filament::getPanel('portal'));
});

function shopAs(CompanyUser $u)
{
    return Livewire::actingAs($u, 'company')->test(ProductBrowser::class);
}

it('reads the Shop from the database tables', function () {
    expect(ShopFeed::repo())->toBeInstanceOf(DatabaseFeed::class);

    // change the database copy only (the FTP snapshot keeps the old values)
    $data = json_decode(DB::table('products')->where('code', 'A1')->value('data'), true);
    $data['ITDESC'] = 'FROM THE DATABASE 205/55R16';
    DB::table('products')->where('code', 'A1')->update(['data' => json_encode($data), 'updated_at' => now()->addMinute()]);
    DB::table('stocks')->where('product_code', 'A1')->where('location', '001')->update(['data' => json_encode(['ITCODE' => 'A1', 'STKLOC' => '001', 'STOCK' => 50])]);
    DB::table('stocks')->update(['synced_at' => now()->addMinute()]);
    app(DatabaseFeed::class)->refresh();

    shopAs($this->user)->assertSee('FROM THE DATABASE 205/55R16');
    expect(app(Cart::class)->available($this->company, 'A1', $this->user))->toBe(56)              // 50 + 6, from the stocks table
        ->and(app(FeedRepository::class)->rawProduct(app(FeedRepository::class)->product('A1'))['ITDESC'])->not->toBe('FROM THE DATABASE 205/55R16');
});

it('builds the Shop files once per version of the tables', function () {
    $db = app(DatabaseFeed::class);
    $db->refresh();
    $first = $db->id();
    $db->refresh();
    expect($db->id())->toBe($first); // unchanged tables: same files

    DB::table('stocks')->update(['synced_at' => now()->addMinutes(5)]);
    $db->refresh();
    expect($db->id())->not->toBe($first);
});

it('filters the Shop by location, showing the stock at that store', function () {
    Location::query()->where('code', '003')->update(['is_active' => false]);
    Location::flushMap();

    $lw = shopAs($this->user);
    expect($lw->instance()->locationOptions())->toHaveKeys(['001', '002', '004'])->not->toHaveKey('003')
        ->and($lw->instance()->locationOptions()['001'])->toBe('001 · MAIN WAREHOUSE IND#10');

    $lw->filterTable('location', '002')
        ->assertCanSeeTableRecords(['A1'])->assertCanNotSeeTableRecords(['A5']); // A5 has no stock at 002
    expect($lw->instance()->stockDetails(['ITCODE' => 'A1'])['total'])->toBe('6');

    shopAs($this->user)->filterTable('location', '001')->assertCanSeeTableRecords(['A1', 'A5']);
});

it('uses the FTP snapshot until the database holds products', function () {
    DB::table('stocks')->delete();
    DB::table('products')->delete();
    expect(ShopFeed::repo())->not->toBeInstanceOf(DatabaseFeed::class);
    shopAs($this->user)->assertCanSeeTableRecords(['A1']);
});

it('shows the Location filter in the Shop filter bar', function () {
    shopAs($this->user)->assertSee('All Locations')->assertSee('001 · MAIN WAREHOUSE IND#10');
});

it('lists only brands, years and origins stocked at the picked location', function () {
    $lw = shopAs($this->user);
    expect(array_values($lw->instance()->filterValues('ITBRND')))->toContain('MIC', 'P');

    $lw->filterTable('location', '002'); // only A1 (MIC) has stock at 002
    expect(array_values($lw->instance()->filterValues('ITBRND')))->toBe(['MIC']);
    $lw->assertSee('MICHELIN')->assertDontSee('PIRELLI');

    $lw->filterTable('location', '003'); // only A5 (P)
    expect(array_values($lw->instance()->filterValues('ITBRND')))->toBe(['P']);
});
