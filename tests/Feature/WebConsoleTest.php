<?php

/*
| Admin → System → Console: artisan commands from the browser (no SSH on the live host). Super Admin
| only, allowed commands only, data-changing ones confirmed first, every run in the activity log.
*/

use App\Filament\Pages\Console;
use App\Support\WebConsole;
use Filament\Facades\Filament;
use Livewire\Livewire;
use Spatie\Activitylog\Models\Activity;

beforeEach(function () {
    seedApp();
    Filament::setCurrentPanel(Filament::getPanel('admin'));
});

it('opens for Super Admins', function () {
    $this->actingAs(superAdmin())->get(Console::getUrl())->assertOk()->assertSee('php artisan')->assertSee('migrate:status');
});

it('is closed to Staff', function () {
    $this->actingAs(staffUser())->get(Console::getUrl())->assertForbidden();
});

it('can be switched off in .env (ADMIN_CONSOLE=false)', function () {
    config(['api.admin_console' => false]);
    $this->actingAs(superAdmin())->get(Console::getUrl())->assertForbidden();
});

it('runs an allowed command, shows its output and logs it', function () {
    Livewire::actingAs(superAdmin())->test(Console::class)
        ->set('command', 'php artisan migrate:status')->call('run')
        ->assertSee('2026_12_07_130000_create_stock_reservations_table')->assertSee('exit 0')
        ->assertSet('command', '');

    $log = Activity::query()->where('log_name', 'console')->latest('id')->first();
    expect($log->description)->toBe('php artisan migrate:status')
        ->and($log->properties['exit'])->toBe(0)
        ->and($log->causer_id)->toBe(superAdmin()->id);
});

it('refuses shell commands, blocked and unknown commands', function (string $line, string $why) {
    expect(fn () => WebConsole::parse($line))->toThrow(InvalidArgumentException::class, $why);
    Livewire::actingAs(superAdmin())->test(Console::class)->set('command', $line)->call('run')->assertNotified('Not run');
    expect(Activity::query()->where('log_name', 'console')->count())->toBe(0);
})->with([
    ['migrate:fresh', 'drops every table'],
    ['db:wipe --force', 'drops every table'],
    ['tinker', 'interactive'],
    ['migrate:status; rm -rf /', 'not a shell'],
    ['ls -la', 'not in the allowed list'],
    ['', 'Type a command'],
]);

it('asks before a command that changes data, adding --force', function () {
    expect(WebConsole::parse('migrate'))->toBe(['migrate', 'migrate --force', true])
        ->and(WebConsole::parse('migrate --pretend'))->toBe(['migrate', 'migrate --pretend', false]) // only shows the SQL
        ->and(WebConsole::parse('artisan optimize:clear'))->toBe(['optimize:clear', 'optimize:clear', false]);

    Livewire::actingAs(superAdmin())->test(Console::class)
        ->set('command', 'migrate')->call('run')
        ->assertActionMounted('confirmRun')
        ->callMountedAction()
        ->assertSee('Nothing to migrate')->assertSee('$ php artisan migrate --force');
    expect(Activity::query()->where('log_name', 'console')->value('description'))->toBe('php artisan migrate --force');
});
