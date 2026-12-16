<?php

/*
| Customer /login in the website frame: Login + Register. A registration creates the company and its
| owner login INACTIVE, emails the admin; Company → "Approve registration" activates both and emails
| the owner. The admin login (/admin/login) is unchanged.
*/

use App\Filament\Auth\ThrottledLogin;
use App\Filament\Resources\Companies\CompanyResource;
use App\Filament\Resources\Companies\Pages\ViewCompany;
use App\Mail\DealerApprovedMail;
use App\Mail\DealerRegisteredMail;
use App\Models\Company;
use App\Models\CompanyUser;
use App\Portal\Auth\DealerLogin;
use App\Portal\Auth\DealerRegister;
use Filament\Facades\Filament;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

beforeEach(function () {
    skipWithoutPortal();
    seedApp();
    Mail::fake();
    config(['site.enquiry_email' => 'admin@lookintyre.test', 'site.enquiry_cc' => null]);
    Filament::setCurrentPanel(Filament::getPanel('portal'));
});

function registration(array $override = []): array
{
    return array_merge([
        'first_name' => 'Parth', 'last_name' => 'Shah', 'company_name' => 'Tyres Vision LLC', 'emirate' => 'Dubai',
        'whatsapp' => '+971 50 111 2222', 'phone' => '06 555 1234', 'email' => 'Parth@TyresVision.test', 'password' => 'Secret123!',
        'vat_number' => 'VAT-55555', 'trade_license_number' => 'TL-6546',
        'trade_license_expiry' => now()->addYear()->toDateString(), 'seller_type' => 'business',
    ], $override);
}

it('shows Login on /login and the registration form on its own /register page, both in the website frame', function () {
    $login = $this->get('/login')->assertOk();
    expect($login->getContent())->toMatch('#app[^"]*\.css#') // the one stylesheet of the app (built file or dev server)
        ->not->toMatch('#landing[^"]*\.css#');
    $login
        ->assertSee('Dealer <span class="text-yellow">Portal</span>', false)
        ->assertSee('Login')->assertSee('Forgot password?')->assertSee('href="'.url('/register').'"', false)
        ->assertDontSee('Trade License Number')
        ->assertSee('Quick Links'); // website footer

    $register = $this->get('/register')->assertOk();
    expect($register->getContent())->toMatch('#app[^"]*\.css#');
    $register
        ->assertSee('Register')->assertSee('href="'.url('/login').'"', false)
        ->assertSee('Trade License Number')->assertSee('VAT Number')->assertSee('Whatsapp Number')->assertSee('Private seller')
        ->assertDontSee('Forgot password?')
        ->assertSee('Quick Links');
    expect(Filament::getPanel('portal')->getRegistrationRouteAction())->toBe(DealerRegister::class)
        ->and(Filament::getPanel('admin')->hasRegistration())->toBeFalse();

    // the admin login keeps its own page
    expect(Filament::getPanel('admin')->getLoginRouteAction())->toBe(ThrottledLogin::class)
        ->and(Filament::getPanel('portal')->getLoginRouteAction())->toBe(DealerLogin::class);
});

it('registers a dealer as inactive, saves the documents and emails the admin', function () {
    Storage::fake('local');
    Livewire::test(DealerRegister::class)
        ->fillForm(registration())
        ->assertFormFieldDoesNotExist('trn') // no TRN box
        ->set('data.vat_document', [UploadedFile::fake()->create('vat.pdf', 120, 'application/pdf')])
        ->set('data.trade_license_document', [UploadedFile::fake()->image('licence.jpg')])
        ->call('register')->assertHasNoFormErrors()
        ->assertSet('registered', true)->assertNotified('Thank you for registering!');

    $company = Company::query()->where('company_name', 'Tyres Vision LLC')->sole();
    $user = CompanyUser::query()->where('email', 'parth@tyresvision.test')->sole();
    expect($company->is_active)->toBeFalse()->and($company->isPendingApproval())->toBeTrue()
        ->and($company->registered_at)->not->toBeNull()
        ->and($company->only(['trn', 'vat_number', 'trade_license_number', 'emirate', 'seller_type']))
        ->toBe(['trn' => null, 'vat_number' => 'VAT-55555', 'trade_license_number' => 'TL-6546', 'emirate' => 'Dubai', 'seller_type' => 'business'])
        ->and($company->vat_document)->toStartWith('company-documents/')
        ->and($company->trade_license_document)->toStartWith('company-documents/')
        ->and($company->trn_document)->toBeNull()
        ->and($user->is_active)->toBeFalse()->and($user->role)->toBe('owner')
        ->and($user->company_id)->toBe($company->id)->and($user->whatsapp)->toBe('+971 50 111 2222')
        ->and(Hash::check('Secret123!', $user->password))->toBeTrue();
    Storage::disk('local')->assertExists($company->vat_document);

    Mail::assertQueued(DealerRegisteredMail::class, fn (DealerRegisteredMail $m) => $m->hasTo('admin@lookintyre.test')
        && $m->hasReplyTo('parth@tyresvision.test') && $m->company->is($company));
    expect(CompanyResource::getNavigationBadge())->toBe('1');
});

it('refuses a registered email, an expired licence and missing required fields', function () {
    CompanyUser::query()->create(['company_id' => companyWithKey()[0]->id, 'name' => 'X', 'email' => 'taken@a.test', 'role' => 'owner', 'password' => 'Secret123!']);

    Livewire::test(DealerRegister::class)
        ->fillForm(registration(['email' => 'taken@a.test', 'trade_license_expiry' => now()->subDay()->toDateString(), 'company_name' => '', 'whatsapp' => 'abc']))
        ->call('register')
        ->assertHasFormErrors(['email', 'trade_license_expiry', 'company_name', 'whatsapp']);

    expect(Company::query()->where('company_name', 'Tyres Vision LLC')->exists())->toBeFalse();
    Mail::assertNothingQueued();
});

it('tells a waiting dealer that the account is pending, and logs them in once approved', function () {
    Livewire::test(DealerRegister::class)->fillForm(registration())->call('register');
    $company = Company::query()->where('company_name', 'Tyres Vision LLC')->sole();

    Livewire::test(DealerLogin::class)->fillForm(['email' => 'parth@tyresvision.test', 'password' => 'Secret123!'])->call('authenticate')
        ->assertHasFormErrors(['email' => 'Your registration is waiting for approval. We will email you as soon as your account is active.']);
    expect(auth('company')->check())->toBeFalse();

    // a wrong password does not reveal the pending account
    Livewire::test(DealerLogin::class)->fillForm(['email' => 'parth@tyresvision.test', 'password' => 'wrong-pass'])->call('authenticate')
        ->assertHasFormErrors(['email' => __('filament-panels::auth/pages/login.messages.failed')]);

    // admin approves
    Filament::setCurrentPanel(Filament::getPanel('admin'));
    Livewire::actingAs(superAdmin())->test(ViewCompany::class, ['record' => $company->getRouteKey()])
        ->assertActionVisible('approve')->callAction('approve')->assertHasNoActionErrors();
    expect($company->refresh()->is_active)->toBeTrue()->and($company->isPendingApproval())->toBeFalse()
        ->and(CompanyUser::query()->where('email', 'parth@tyresvision.test')->value('is_active'))->toBeTrue()
        ->and(CompanyResource::getNavigationBadge())->toBeNull();
    Mail::assertQueued(DealerApprovedMail::class, fn (DealerApprovedMail $m) => $m->hasTo('parth@tyresvision.test'));

    // now the dealer can log in
    auth('web')->logout();
    Filament::setCurrentPanel(Filament::getPanel('portal'));
    Livewire::test(DealerLogin::class)->fillForm(['email' => 'parth@tyresvision.test', 'password' => 'Secret123!'])->call('authenticate')
        ->assertHasNoFormErrors();
    expect(auth('company')->check())->toBeTrue();
});

it('renders the admin and customer registration emails', function () {
    Livewire::test(DealerRegister::class)->fillForm(registration())->call('register');
    $company = Company::query()->where('company_name', 'Tyres Vision LLC')->sole();
    $user = $company->users()->sole();

    expect((new DealerRegisteredMail($company, $user))->render())
        ->toContain('Tyres Vision LLC wants a dealer account')->toContain('VAT-55555')->toContain('Business seller')->toContain('Review and approve');
    expect((new DealerApprovedMail($user))->render())
        ->toContain('Your account is active')->toContain('Log in to the dealer portal')->toContain('parth@tyresvision.test');
});
