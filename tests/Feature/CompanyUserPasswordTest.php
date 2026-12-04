<?php

/*
| Admin → Company → Portal users → "Change password" (key icon). Saved passwords are one-way hashed
| and never shown; the admin types or generates a new one and sees / copies it before saving.
*/

use App\Filament\Resources\Companies\Pages\EditCompany;
use App\Filament\Resources\Companies\RelationManagers\UsersRelationManager;
use App\Models\CompanyUser;
use Filament\Actions\Testing\TestAction;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;

beforeEach(function () {
    seedApp();
    [$this->company] = companyWithKey();
    $this->user = CompanyUser::query()->create(['company_id' => $this->company->id, 'name' => 'Pw user', 'email' => 'pw@a.test', 'role' => 'member', 'password' => 'OldSecret123'])->refresh();
    $this->lw = fn () => Livewire::actingAs(superAdmin())->test(UsersRelationManager::class, ['ownerRecord' => $this->company, 'pageClass' => EditCompany::class]);
});

it('lets an admin set a new password for a portal user', function () {
    ($this->lw)()->callAction(TestAction::make('setPassword')->table($this->user), ['password' => 'NewSecret456'])
        ->assertHasNoFormErrors()
        ->assertNotified('Password changed for pw@a.test');

    $hash = $this->user->refresh()->password;
    expect(Hash::check('NewSecret456', $hash))->toBeTrue()
        ->and(Hash::check('OldSecret123', $hash))->toBeFalse()
        ->and($hash)->not->toBe('NewSecret456'); // stored hashed, never as text

});

it('refuses an empty or short password and keeps the old one', function () {
    foreach (['', 'short'] as $bad) {
        ($this->lw)()->callAction(TestAction::make('setPassword')->table($this->user), ['password' => $bad])
            ->assertHasFormErrors(['password']);
    }
    expect(Hash::check('OldSecret123', $this->user->refresh()->password))->toBeTrue();
});

it('generates a password into the box', function () {
    $lw = ($this->lw)()->mountAction(TestAction::make('setPassword')->table($this->user))
        ->callAction(TestAction::make('generate')->schemaComponent('password', 'mountedActionSchema0'));
    $generated = $lw->get('mountedActions.0.data.password');
    expect($generated)->toBeString()->toHaveLength(12);

    $lw->callMountedAction()->assertHasNoFormErrors();
    expect(Hash::check($generated, $this->user->refresh()->password))->toBeTrue();
});

it('has no change-password button for a deleted user', function () {
    $this->user->delete();
    ($this->lw)()->assertActionHidden(TestAction::make('setPassword')->table($this->user));
});
