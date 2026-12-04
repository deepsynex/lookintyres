<?php

/*
| created_by / updated_by on the data tables (App\Support\Actor): admin id, -1 = automatic,
| null = customer / website visitor.
*/

use App\Feed\FeedBuilder;
use App\Filament\Resources\Brands\Pages\ManageBrands;
use App\Filament\Resources\Locations\Pages\ManageLocations;
use App\Models\Brand;
use App\Models\CompanyUser;
use App\Models\Enquiry;
use App\Models\FeedBuild;
use App\Models\Location;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Stock;
use App\Support\Actor;
use App\Support\Settings;
use Filament\Actions\Testing\TestAction;
use Livewire\Livewire;

beforeEach(function () {
    Settings::flush();
    seedApp();
    useTestFeed();
});

it('marks rows written by an automatic build with -1', function () {
    buildTestFeed(); // scheduler / command: nobody signed in

    expect(Product::query()->distinct()->pluck('created_by')->all())->toBe([-1])
        ->and(Product::query()->distinct()->pluck('updated_by')->all())->toBe([-1])
        ->and(Stock::query()->distinct()->pluck('created_by')->all())->toBe([-1])
        ->and(Location::query()->distinct()->pluck('created_by')->all())->toBe([-1])
        ->and(FeedBuild::query()->latest('id')->value('created_by'))->toBe(-1)
        ->and(Actor::label(-1))->toBe('Automatic');
});

it('records the admin who pressed Rebuild, and -1 again for the next automatic update', function () {
    buildTestFeed();
    $admin = superAdmin();
    $this->actingAs($admin);
    app(FeedBuilder::class)->build(force: true, userId: $admin->id); // manual: Rebuild now

    $a1 = Product::query()->where('code', 'A1')->firstOrFail();
    expect($a1->created_by)->toBe(-1)          // created automatically, kept
        ->and($a1->updated_by)->toBe($admin->id)
        ->and(Stock::query()->distinct()->pluck('updated_by')->all())->toBe([$admin->id])
        ->and(Actor::label($admin->id))->toBe($admin->name);

    auth('web')->logout();
    $p = json_decode(file_get_contents(base_path('tests/Fixtures/product.json')), true);
    $p[0]['SPRICE'] = 777;
    $this->travel(5)->minutes();
    expect(autoBuild($p)['status'])->toBe('built');

    expect(Product::query()->where('code', 'A1')->value('updated_by'))->toBe(-1)       // changed automatically
        ->and(Product::query()->where('code', 'A2')->value('updated_by'))->toBe($admin->id); // not changed: not written
});

it('records the admin for changes made in the admin panel', function () {
    $admin = superAdmin();
    Livewire::actingAs($admin)->test(ManageBrands::class)
        ->callAction('create', ['code' => 'ZZQ', 'name' => 'ZED'])->assertHasNoActionErrors();
    $brand = Brand::query()->where('code', 'ZZQ')->firstOrFail();
    expect($brand->created_by)->toBe($admin->id)->and($brand->updated_by)->toBe($admin->id);

    $staff = staffUser();
    Livewire::actingAs($staff)->test(ManageBrands::class)
        ->callAction(TestAction::make('edit')->table($brand), ['code' => 'ZZQ', 'name' => 'ZED 2'])->assertHasNoActionErrors();
    expect($brand->fresh()->created_by)->toBe($admin->id)->and($brand->fresh()->updated_by)->toBe($staff->id);

    $this->actingAs($admin);
    Settings::set(['support_email' => 'help@example.test']);
    expect(Setting::query()->where('key', 'support_email')->value('updated_by'))->toBe($admin->id);
});

it('leaves the columns empty for customers and website visitors', function () {
    [$company] = companyWithKey();
    $user = CompanyUser::query()->create(['company_id' => $company->id, 'name' => 'Buyer', 'email' => 'buyer@a.test', 'role' => 'owner', 'password' => 'Secret123!']);
    $this->actingAs($user, 'company');
    expect(Actor::id())->toBeNull();

    $enquiry = Enquiry::query()->create(['name' => 'Visitor', 'email' => 'v@a.test', 'message' => 'Hi', 'status' => 0]);
    expect($enquiry->created_by)->toBeNull()->and(Actor::label(null))->toBeNull();
});

it('shows Created by / Updated by in the admin tables', function () {
    buildTestFeed();
    Livewire::actingAs(superAdmin())->test(ManageLocations::class)
        ->assertTableColumnExists('created_by')
        ->assertTableColumnFormattedStateSet('created_by', 'Automatic', Location::query()->first());
});
