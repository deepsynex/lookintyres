<?php

use App\Filament\Auth\EditProfile;
use App\Models\CompanyUser;
use App\Support\UserTime;
use Filament\Facades\Filament;
use Filament\Support\Facades\FilamentTimezone;
use Livewire\Livewire;

beforeEach(fn () => seedApp());

it('saves a time zone from the admin profile page', function () {
    $user = superAdmin();
    Filament::setCurrentPanel('admin');

    Livewire::actingAs($user)->test(EditProfile::class)
        ->fillForm(['timezone' => 'Asia/Kolkata'])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($user->fresh()->timezone)->toBe('Asia/Kolkata');
});

it('rejects an unknown time zone', function () {
    Filament::setCurrentPanel('admin');

    Livewire::actingAs(superAdmin())->test(EditProfile::class)
        ->fillForm(['timezone' => 'Mars/Olympus'])
        ->call('save')
        ->assertHasFormErrors(['timezone']);
});

it('shows panel dates in the user\'s time zone, default otherwise', function () {
    $user = superAdmin();
    $this->actingAs($user)->get('/dashboard')->assertOk();
    expect(FilamentTimezone::get())->toBe(config('app.timezone'));

    $user->update(['timezone' => 'Asia/Kolkata']);
    $this->actingAs($user->fresh())->get('/dashboard')->assertOk();
    expect(FilamentTimezone::get())->toBe('Asia/Kolkata')
        ->and(UserTime::format('2026-01-01 12:00:00'))->toBe('2026-01-01 13:30'); // Dubai 12:00 = India 13:30
});

it('opens the profile page in both panels', function () {
    $this->actingAs(superAdmin())->get('/profile')->assertOk()->assertSee('Time zone');
    if (! portalEnabled()) {
        return; // client portal switched off
    }

    [$company] = companyWithKey();
    $owner = CompanyUser::query()->create(['company_id' => $company->id, 'name' => 'O', 'email' => 'o@o.test', 'role' => 'owner', 'password' => 'Secret123!', 'timezone' => 'Europe/London'])->refresh();
    $this->actingAs($owner, 'company')->get('/portal/profile')->assertOk()->assertSee('Time zone');
    expect(FilamentTimezone::get())->toBe('Europe/London');
});
