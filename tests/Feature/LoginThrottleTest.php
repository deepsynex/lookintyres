<?php

/*
| Login throttling (App\Filament\Auth\ThrottledLogin): an IP lock that gets longer each time
| (15 min -> 1 h -> 24 h) and a per-account lock (10 failures in 24 h from any IP -> 1 h).
*/

use App\Filament\Auth\ThrottledLogin;
use App\Models\CompanyUser;
use Filament\Facades\Filament;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Log;
use Livewire\Livewire;

beforeEach(function () {
    skipWithoutPortal();
    seedApp();
    [$company] = companyWithKey();
    $this->user = CompanyUser::query()->create(['company_id' => $company->id, 'name' => 'Dealer', 'email' => 'dealer@a.test', 'role' => 'owner', 'password' => 'Secret123!'])->refresh();
    Filament::setCurrentPanel(Filament::getPanel('portal'));
    fromIp('203.0.113.10');
});

/** The login page, seen from the IP set with fromIp(). */
class LoginFromIp extends ThrottledLogin
{
    public static string $ip = '127.0.0.1';

    protected function clientIp(): string
    {
        return static::$ip;
    }
}

function fromIp(string $ip): void
{
    LoginFromIp::$ip = $ip;
}

function loginPage()
{
    return Livewire::test(LoginFromIp::class);
}

/** One login attempt on the current panel; returns true when it logged in. */
function tryLogin(string $email, string $password): bool
{
    auth('company')->logout();
    auth('web')->logout();
    loginPage()->fillForm(['email' => $email, 'password' => $password])->call('authenticate');

    return auth('company')->check() || auth('web')->check();
}

function failTimes(int $n, string $email = 'dealer@a.test'): void
{
    for ($i = 0; $i < $n; $i++) {
        expect(tryLogin($email, 'wrong-password'))->toBeFalse();
    }
}

it('locks the IP for 15 minutes after 5 failed logins, even for the right password', function () {
    failTimes(5);
    expect(tryLogin('dealer@a.test', 'Secret123!'))->toBeFalse();

    $this->travel(14)->minutes();
    expect(tryLogin('dealer@a.test', 'Secret123!'))->toBeFalse();

    $this->travel(2)->minutes();
    expect(tryLogin('dealer@a.test', 'Secret123!'))->toBeTrue();
});

it('locks the same IP for longer each time: 15 minutes, then 1 hour, then 24 hours', function () {
    // 1st lockout: 15 min
    failTimes(5);
    $this->travel(16)->minutes();

    // 2nd lockout: 1 hour
    failTimes(5, 'other@a.test');
    $this->travel(30)->minutes();
    expect(tryLogin('dealer@a.test', 'Secret123!'))->toBeFalse();
    $this->travel(31)->minutes();

    // 3rd lockout: 24 hours
    failTimes(5, 'third@a.test');
    $this->travel(23)->hours();
    expect(tryLogin('dealer@a.test', 'Secret123!'))->toBeFalse();
    $this->travel(61)->minutes();
    expect(tryLogin('dealer@a.test', 'Secret123!'))->toBeTrue();
});

it('locks an account for 1 hour after 10 failures from different IPs', function () {
    foreach (['198.51.100.1', '198.51.100.2', '198.51.100.3'] as $i => $ip) {
        fromIp($ip);
        failTimes($i < 2 ? 4 : 2); // 4 + 4 + 2 = 10, no IP reaches 5
    }

    // a fresh IP with the right password is still refused: the account is locked
    fromIp('198.51.100.99');
    expect(tryLogin('dealer@a.test', 'Secret123!'))->toBeFalse();

    $this->travel(61)->minutes();
    expect(tryLogin('dealer@a.test', 'Secret123!'))->toBeTrue();
});

it('locks unknown emails the same way, so the lock does not reveal which accounts exist', function () {
    foreach (['198.51.100.1', '198.51.100.2', '198.51.100.3'] as $i => $ip) {
        fromIp($ip);
        failTimes($i < 2 ? 4 : 2, 'nobody@a.test');
    }
    fromIp('198.51.100.99');
    loginPage()->fillForm(['email' => 'nobody@a.test', 'password' => 'x'])->call('authenticate')
        ->assertNotified('Login temporarily blocked');
});

it('unlocks the account after a password reset', function () {
    foreach (['198.51.100.1', '198.51.100.2', '198.51.100.3'] as $i => $ip) {
        fromIp($ip);
        failTimes($i < 2 ? 4 : 2);
    }
    fromIp('198.51.100.99');
    expect(tryLogin('dealer@a.test', 'Secret123!'))->toBeFalse();

    event(new PasswordReset($this->user));
    expect(tryLogin('dealer@a.test', 'Secret123!'))->toBeTrue();
});

it('resets the IP counter after a successful login', function () {
    failTimes(4);
    expect(tryLogin('dealer@a.test', 'Secret123!'))->toBeTrue();
    failTimes(4);
    expect(tryLogin('dealer@a.test', 'Secret123!'))->toBeTrue();
});

it('counts the admin and portal login pages separately', function () {
    failTimes(5); // portal locked for this IP

    Filament::setCurrentPanel(Filament::getPanel('admin'));
    $admin = superAdmin();
    $admin->forceFill(['password' => 'AdminPass123!'])->save();
    expect(tryLogin($admin->email, 'AdminPass123!'))->toBeTrue();
});

it('tells the user how long to wait and alerts the admins', function () {
    Log::spy();
    failTimes(5);

    loginPage()->fillForm(['email' => 'dealer@a.test', 'password' => 'Secret123!'])->call('authenticate')
        ->assertNotified('Login temporarily blocked');

    Log::shouldHaveReceived('warning')->withArgs(fn ($m) => str_contains($m, 'Login locked for IP 203.0.113.10 (portal)') && str_contains($m, 'locked for 15 minutes'));
});
