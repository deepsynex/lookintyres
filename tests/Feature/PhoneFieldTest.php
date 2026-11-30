<?php

/*
| Phone / mobile / WhatsApp boxes (App\Filament\Support\PhoneField): digits, spaces and "-",
| one "+" at the start; blocked while typing in the browser and checked on the server.
*/

use App\Filament\Resources\Companies\Pages\EditCompany;
use App\Filament\Resources\Companies\RelationManagers\UsersRelationManager;
use App\Filament\Support\PhoneField;
use App\Models\CompanyUser;
use Filament\Actions\Testing\TestAction;
use Livewire\Livewire;

beforeEach(function () {
    seedApp();
    [$this->company] = companyWithKey();
    $this->user = CompanyUser::query()->create(['company_id' => $this->company->id, 'name' => 'Phone user', 'email' => 'phone@a.test', 'role' => 'member', 'password' => 'Secret123!'])->refresh();
});

it('matches real phone numbers and nothing else', function (string $number, bool $ok) {
    expect((bool) preg_match(PhoneField::REGEX, $number))->toBe($ok);
})->with([
    ['+971 50 123 4567', true],
    ['0501234567', true],
    ['9426352701', true],
    ['+91-94263-52701', true],
    ['abc1234567', false],
    ['050 123 abcd', false],
    ['12345', false],             // too short
    ['+97150+1234567', false],    // + only at the start
    ['050.123.4567', false],
    ['+', false],
]);

it('saves a valid phone and refuses letters in the admin user form', function () {
    $lw = fn () => Livewire::actingAs(superAdmin())->test(UsersRelationManager::class, ['ownerRecord' => $this->company, 'pageClass' => EditCompany::class]);

    $lw()->callAction(TestAction::make('edit')->table($this->user), ['phone' => '+971 50 123 4567'])->assertHasNoFormErrors();
    expect($this->user->refresh()->phone)->toBe('+971 50 123 4567');

    foreach (['abcdefgh', '050-12x-4567', '123'] as $bad) {
        $lw()->callAction(TestAction::make('edit')->table($this->user), ['phone' => $bad])->assertHasFormErrors(['phone']);
    }
    expect($this->user->refresh()->phone)->toBe('+971 50 123 4567');
});

it('blocks letters while typing in every phone box', function () {
    expect(PhoneField::make('phone')->getExtraInputAttributes())
        ->toMatchArray(['inputmode' => 'tel'])->toHaveKey('x-on:keydown')->toHaveKey('x-on:paste');

    // no plain phone TextInput left anywhere
    $plain = collect(File::allFiles(app_path()))
        ->filter(fn ($f) => preg_match("/TextInput::make\('(phone|whatsapp|mobile|[a-z_]*_phone)'\)/", $f->getContents()))
        ->map->getRelativePathname()->values()->all();
    expect($plain)->toBe([]);
});
