<?php

use App\Filament\Pages\ApiFields;
use App\Filament\Resources\ApiRequestLogs\ApiRequestLogResource;
use App\Filament\Resources\Companies\CompanyResource;
use App\Filament\Resources\Orders\OrderResource;
use App\Filament\Resources\Users\Pages\ManageUsers;
use App\Filament\Resources\Users\UserResource;
use App\Models\User;
use App\Support\AdminAccess;
use Filament\Facades\Filament;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;

/*
| System → Admin users: the one Super Admin ticks, per admin user, what that user can see.
*/

beforeEach(function () {
    seedApp();
    Filament::setCurrentPanel(Filament::getPanel('admin'));
});

function sectionIds(string ...$keys): array
{
    AdminAccess::ensurePermissions();

    return array_map(fn ($k) => Permission::findByName(AdminAccess::permission($k), 'web')->id, $keys);
}

it('lets the Super Admin tick what each admin user sees', function () {
    $this->actingAs(superAdmin());
    Livewire::test(ManageUsers::class)
        ->callAction('create', data: ['name' => 'Sam', 'email' => 'sam@klever.ae', 'password' => 'Password1!xY', 'role' => 'staff', 'is_active' => true,
            'permissions' => sectionIds('orders', 'enquiries')])
        ->assertHasNoActionErrors();

    $sam = User::query()->where('email', 'sam@klever.ae')->firstOrFail();
    expect($sam->getRoleNames()->all())->toBe(['staff'])
        ->and($sam->getDirectPermissions()->pluck('name')->sort()->values()->all())->toBe(['section.enquiries', 'section.orders']);

    $this->actingAs($sam)->get(OrderResource::getUrl())->assertOk();
    $this->actingAs($sam)->get(CompanyResource::getUrl())->assertForbidden();
    $this->actingAs($sam)->get(UserResource::getUrl())->assertForbidden();
    $this->actingAs($sam)->get('/admin')->assertOk()->assertSee('Orders')->assertSee('Enquiries')->assertDontSee('Companies');

});

it('lets two users with the same role see different things', function () {
    $this->actingAs(superAdmin());
    Livewire::test(ManageUsers::class)
        ->callAction('create', data: ['name' => 'Kim', 'email' => 'kim@klever.ae', 'password' => 'Password1!xY', 'role' => 'staff', 'is_active' => true,
            'permissions' => sectionIds('companies')])
        ->assertHasNoActionErrors();
    $kim = User::query()->where('email', 'kim@klever.ae')->firstOrFail();
    $this->actingAs($kim)->get(CompanyResource::getUrl())->assertOk();
    $this->actingAs($kim)->get(OrderResource::getUrl())->assertForbidden();
});

it('changes what a user sees from Edit', function () {
    $user = staffUser();
    $user->syncPermissions([AdminAccess::permission('orders')]);
    $this->actingAs(superAdmin());
    Livewire::test(ManageUsers::class)
        ->callTableAction('edit', $user, data: ['permissions' => sectionIds('companies')])
        ->assertHasNoTableActionErrors();
    expect($user->fresh()->getDirectPermissions()->pluck('name')->all())->toBe(['section.companies']);
});

it('has only one Super Admin: never offered to other users', function () {
    $this->actingAs(superAdmin());
    Livewire::test(ManageUsers::class)
        ->callAction('create', data: ['name' => 'New', 'email' => 'new@klever.ae', 'password' => 'Password1!xY', 'role' => 'super_admin', 'is_active' => true])
        ->assertHasActionErrors(['role']);
    expect(AdminAccess::roleOptions())->toHaveKeys(['admin', 'staff'])->not->toHaveKey('super_admin');
});

it('hides the API parts of the company pages and the dashboard without those ticks', function () {
    [$company] = companyWithKey(['company_name' => 'Tyres Vision', 'api_enabled' => true]);
    $user = User::query()->create(['name' => 'Shivam', 'email' => 'shivam@klever.ae', 'password' => 'Password1!'])->refresh();
    $user->syncRoles(['staff']);
    $user->syncPermissions([AdminAccess::permission('companies')]);

    $this->actingAs($user)->get(CompanyResource::getUrl('view', ['record' => $company]))->assertOk()
        ->assertSee('Tyres Vision')->assertDontSee('API access')->assertDontSee('API calls')->assertDontSee('Usage');
    $this->actingAs($user)->get(CompanyResource::getUrl('edit', ['record' => $company]))->assertOk()
        ->assertDontSee('Enable API access');
    $this->actingAs($user)->get('/admin')->assertOk()->assertDontSee('API calls')->assertDontSee('Export report');
});

it('shows them with "API access & API calls" and "API logs" ticked', function () {
    [$company] = companyWithKey(['company_name' => 'Tyres Vision', 'api_enabled' => true]);
    $user = User::query()->create(['name' => 'Shivam', 'email' => 'shivam@klever.ae', 'password' => 'Password1!'])->refresh();
    $user->syncRoles(['staff']);
    AdminAccess::ensurePermissions();
    $user->syncPermissions(array_map([AdminAccess::class, 'permission'], ['companies', 'company_api', 'api_logs']));

    $this->actingAs($user)->get(CompanyResource::getUrl('view', ['record' => $company]))->assertOk()->assertSee('API access')->assertSee('Usage');
    $this->actingAs($user)->get('/admin')->assertOk()->assertSee('API calls')->assertDontSee('Export report'); // the Export report button is switched off for everybody
});

it('lists API logs under System and API fields under API in the menu', function () {
    expect(ApiRequestLogResource::getNavigationGroup())->toBe('System')
        ->and(ApiFields::getNavigationGroup())->toBe('API');
});
