<?php

/*
| Feed → Products → Edit: every product field can be changed except the item code, the description
| and the stock. A changed field is kept as an override (products.overrides): every feed copy lays it
| over the file row, so the Shop, cart, orders and the API show it until it is reset.
|
| Fixture A1: SPRICE 350, SPRICE1 360, OFFER "3+1", ITDESC "MIC 205/55R16 91V PILOT SPORT 5".
*/

use App\Feed\DatabaseFeed;
use App\Feed\FeedDatabaseSync;
use App\Filament\Pages\FeedProducts;
use App\Models\CompanyUser;
use App\Models\Product;
use App\Portal\Pages\ProductBrowser;
use App\Support\Cart;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Livewire\Livewire;

beforeEach(function () {
    config(['api.output' => 'raw']);
    seedApp();
    useTestFeed();
    buildTestFeed();
    [$this->company, $this->key] = companyWithKey();
    Filament::setCurrentPanel(Filament::getPanel('admin'));
});

function a1(): Product
{
    return Product::query()->where('code', 'A1')->firstOrFail();
}

/** Admin → Feed → Products → Edit on A1 with these field values. */
function editA1(array $fields)
{
    Filament::setCurrentPanel(Filament::getPanel('admin'));
    $lw = Livewire::actingAs(superAdmin(), 'web')->test(FeedProducts::class)
        ->mountAction(TestAction::make('editName')->table(a1()));
    foreach ($fields as $k => $v) {
        $lw->set("mountedActions.0.data.f.$k", $v);
    }
    $lw->callMountedAction()->assertHasNoErrors();
    app(DatabaseFeed::class)->refresh();

    return $lw;
}

it('shows every field in Edit, item code and description read-only, and saves only what differs from the feed', function () {
    $lw = Livewire::actingAs(superAdmin(), 'web')->test(FeedProducts::class)
        ->mountAction(TestAction::make('editName')->table(a1()))
        ->assertSchemaStateSet(['ITCODE' => 'A1', 'ITDESC' => 'MIC 205/55R16 91V PILOT SPORT 5', 'f.SPRICE1' => 360, 'f.OFFER' => '3+1']);
    $fields = collect($lw->instance()->getSchema($lw->instance()->getMountedActionSchemaName())->getFlatFields(withAbsoluteKeys: true))
        ->mapWithKeys(fn ($f) => [str_replace('mountedActions.0.data.', '', $f->getStatePath()) => $f]);
    expect($fields['ITCODE']->isDisabled())->toBeTrue()
        ->and($fields['ITDESC']->isDisabled())->toBeTrue()
        ->and($fields)->toHaveKeys(['f.SPRICE1', 'f.CPRICE1', 'f.OFFER', 'f.ITBRND', 'f.WAVRG'])
        ->and($fields)->not->toHaveKeys(['f.ITCODE', 'f.ITDESC', 'f.STOCK']);

    editA1(['SPRICE1' => '420', 'OFFER' => '2+1']);
    $p = a1();
    expect($p->overrideList())->toBe(['SPRICE1' => 420, 'OFFER' => '2+1'])
        ->and((float) $p->sprice1)->toBe(420.0)
        ->and($p->data['SPRICE1'])->toBe(420)->and($p->data['OFFER'])->toBe('2+1')
        ->and($p->data['ITDESC'])->toBe('MIC 205/55R16 91V PILOT SPORT 5');

    // the item code and the description cannot be changed, even when sent
    a1()->saveEdits(['ITCODE' => 'X', 'ITDESC' => 'Changed', 'STOCK' => 5, 'SPRICE1' => 420, 'OFFER' => '2+1']);
    expect(a1()->data['ITDESC'])->toBe('MIC 205/55R16 91V PILOT SPORT 5')->and(a1()->overrideList())->toHaveKeys(['SPRICE1', 'OFFER'])->not->toHaveKey('ITDESC');
});

it('keeps the edits when the feed updates (full copy and automatic field update)', function () {
    editA1(['SPRICE1' => '420']);

    app(FeedDatabaseSync::class)->sync(full: true);
    expect(a1()->data['SPRICE1'])->toBe(420)->and((float) a1()->sprice1)->toBe(420.0);

    config(['feed.auto_db_fields' => ['SPRICE', 'SPRICE1']]);
    app(FeedDatabaseSync::class)->sync(full: false);
    expect(a1()->data['SPRICE1'])->toBe(420)->and(a1()->data['SPRICE'])->toBe(350); // SPRICE: the feed's
});

it('shows the edited values in the Shop, the cart and the API', function () {
    editA1(['SPRICE1' => '420', 'OFFER' => '2+1']);
    $user = CompanyUser::query()->create(['company_id' => $this->company->id, 'name' => 'Owner', 'email' => 'owner@pe.test', 'role' => 'owner', 'password' => 'Secret123!'])->refresh();

    Filament::setCurrentPanel(Filament::getPanel('portal'));
    Livewire::actingAs($user, 'company')->test(ProductBrowser::class)
        ->assertTableColumnStateSet('unit_price', 'AED 420', 'A1'); // the company's price: SPRICE1
    app(Cart::class)->add($this->company, 'A1', 1, $user);
    expect(app(Cart::class)->items($this->company)->first()->unit_price)->toBe('420.00');

    $this->withHeaders(['X-API-Key' => $this->key])->getJson('/api/v1/products/A1')->assertOk()
        ->assertJsonPath('data.SPRICE1', 420)->assertJsonPath('data.OFFER', '2+1')->assertJsonPath('data.SPRICE', 350);
    $file = $this->withHeaders(['X-API-Key' => $this->key])->get('/api/v1/products/download')->assertOk()->baseResponse->getFile();
    $rows = collect(json_decode(gzdecode(file_get_contents($file->getPathname())), true)['data'])->keyBy('ITCODE');
    expect($rows['A1']['SPRICE1'])->toBe(420)->and($rows['A1']['OFFER'])->toBe('2+1')->and($rows['A2']['ITCODE'])->toBe('A2');
});

it('follows the feed again when the feed value is typed back, or with Reset edits', function () {
    editA1(['SPRICE1' => '420', 'OFFER' => '2+1']);
    editA1(['SPRICE1' => '360']); // the feed value
    expect(a1()->overrideList())->toBe(['OFFER' => '2+1']);

    Livewire::actingAs(superAdmin(), 'web')->test(FeedProducts::class)
        ->assertTableColumnStateSet('overrides', '1 edited', a1())
        ->callAction(TestAction::make('resetEdits')->table(a1()));
    expect(a1()->overrideList())->toBe([])->and(a1()->overrides)->toBeNull()->and(a1()->data['OFFER'])->toBe('3+1');
});

it('searches Feed products by code, size code, brand, description, proposed name and origin', function () {
    $p = fn (string ...$codes) => Product::query()->whereIn('code', $codes)->get();
    Product::query()->where('code', 'A3')->update(['proposed_name' => 'Summer special 225']);

    Livewire::actingAs(superAdmin(), 'web')->test(FeedProducts::class)
        ->searchTable('2055516')->assertCanSeeTableRecords($p('A1', 'A2'))->assertCanNotSeeTableRecords($p('A3', 'A4', 'A5'))
        ->searchTable('2656517')->assertCanSeeTableRecords($p('A5'))->assertCanNotSeeTableRecords($p('A1', 'A2', 'A3', 'A4'))
        ->searchTable('PILOT SPORT 5')->assertCanSeeTableRecords($p('A1'))->assertCanNotSeeTableRecords($p('A3')) // ITDESC
        ->searchTable('A4')->assertCanSeeTableRecords($p('A4'))->assertCanNotSeeTableRecords($p('A1'))                  // ITCODE
        ->searchTable('ITALY')->assertCanSeeTableRecords($p('A5'))->assertCanNotSeeTableRecords($p('A1', 'A2'))         // ITORIGIN
        ->searchTable('MIC')->assertCanSeeTableRecords($p('A1'))->assertCanNotSeeTableRecords($p('A4', 'A5'))           // ITBRND
        ->searchTable('Summer special')->assertCanSeeTableRecords($p('A3'))->assertCanNotSeeTableRecords($p('A1'));     // proposed name
});
