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

it('refuses blocked and dangerous commands', function (string $line, string $why) {
    expect(fn () => WebConsole::parse($line))->toThrow(InvalidArgumentException::class, $why);
    Livewire::actingAs(superAdmin())->test(Console::class)->set('command', $line)->call('run')->assertNotified('Not run');
    expect(Activity::query()->where('log_name', 'console')->count())->toBe(0);
})->with([
    ['migrate:fresh', 'drops every table'],
    ['php artisan db:wipe --force', 'drops every table'],
    ['tinker', 'interactive'],
    ['rm -rf /', 'deletes the whole server'],
    ['rm -rf *', 'deletes the whole server'],
    ['sudo shutdown now', 'stop the server'],
    ['', 'Type a command'],
]);

it('tells artisan from shell commands and asks only when something can change', function () {
    expect(WebConsole::parse('migrate'))->toBe(['mode' => 'artisan', 'name' => 'migrate', 'line' => 'migrate --force', 'confirm' => true])
        ->and(WebConsole::parse('php artisan migrate --pretend')['confirm'])->toBeFalse()   // only shows the SQL
        ->and(WebConsole::parse('artisan optimize:clear')['confirm'])->toBeFalse()
        ->and(WebConsole::parse('route:list')['confirm'])->toBeFalse()
        ->and(WebConsole::parse('make:model Foo')['confirm'])->toBeTrue()                   // any artisan command
        ->and(WebConsole::parse('ls -la'))->toBe(['mode' => 'shell', 'name' => 'ls', 'line' => 'ls -la', 'confirm' => false])
        ->and(WebConsole::parse('ls > x.txt')['confirm'])->toBeTrue()                       // writes a file
        ->and(WebConsole::parse('git pull')['confirm'])->toBeTrue();
});

it('asks before a migration, then runs it with --force', function () {
    Livewire::actingAs(superAdmin())->test(Console::class)
        ->set('command', 'migrate')->call('run')
        ->assertActionMounted('confirmRun')
        ->callMountedAction()
        ->assertSee('Nothing to migrate')->assertSee('$ php artisan migrate --force');
    expect(Activity::query()->where('log_name', 'console')->value('description'))->toBe('php artisan migrate --force');
});

it('asks for the password before the first shell command of a visit', function () {
    $lw = Livewire::actingAs(superAdmin())->test(Console::class);

    $lw->set('command', 'echo hello-from-shell')->call('run')->assertActionMounted('confirmRun')
        ->setActionData(['password' => 'wrong'])->callMountedAction()->assertNotified('Wrong password')
        ->assertDontSee('hello-from-shell</pre>', false);
    expect($lw->get('shellUnlocked'))->toBeFalse();

    $lw->call('run', 'echo hello-from-shell')->setActionData(['password' => 'Test-Only#Pass1'])->callMountedAction()
        ->assertSee('hello-from-shell')->assertSet('shellUnlocked', true);

    $lw->call('run', 'echo second-run')->assertSee('second-run'); // read-only, already unlocked: runs at once
    expect(Activity::query()->where('log_name', 'console')->where('event', 'shell')->count())->toBe(2);
})->skip(fn () => ! WebConsole::shellAvailable(), 'proc_open is disabled');

it('runs artisan only when shell commands are switched off', function () {
    config(['api.admin_console_shell' => false]);
    expect(fn () => WebConsole::parse('ls -la'))->toThrow(InvalidArgumentException::class, 'shell commands are switched off')
        ->and(WebConsole::parse('about')['mode'])->toBe('artisan');
});

it('hides passwords and keys in the saved output', function () {
    expect(WebConsole::redact("DB_PASSWORD=abc123\nAPP_KEY=base64:xyz\nMAIL_PASSWORD=\"msch rzdt\"\nAPP_NAME=Klever"))
        ->toBe("DB_PASSWORD=********\nAPP_KEY=********\nMAIL_PASSWORD=********\nAPP_NAME=Klever");
});

it('remembers the folder after cd for the next shell commands', function () {
    $lw = Livewire::actingAs(superAdmin())->test(Console::class);
    $lw->call('run', 'cd app')->assertSet('cwd', base_path('app'))->assertSee('~'.DIRECTORY_SEPARATOR.'app $');
    $lw->call('run', 'cd Support')->assertSet('cwd', base_path('app'.DIRECTORY_SEPARATOR.'Support'));
    $lw->call('run', 'cd ..')->assertSet('cwd', base_path('app'));
    $lw->call('run', 'cd nowhere-here')->assertNotified('Not run')->assertSet('cwd', base_path('app'));

    // the next shell command runs in app/
    $lw->call('run', 'echo in-app')->setActionData(['password' => 'Test-Only#Pass1'])->callMountedAction()->assertSee('in-app');
    expect(Activity::query()->where('log_name', 'console')->latest('id')->first()->properties['cwd'])->toBe(base_path('app'));

    $lw->call('run', 'cd ~')->assertSet('cwd', base_path());
    $lw->call('run', 'cls')->assertSet('runs', []);
})->skip(fn () => ! WebConsole::shellAvailable(), 'proc_open is disabled');

it('explains that a bare cmd / bash cannot run in a web page', function (string $line) {
    expect(fn () => WebConsole::parse($line))->toThrow(InvalidArgumentException::class, 'waits for typing');
    expect(WebConsole::parse('cmd /c ver')['mode'])->toBe('shell');
})->with(['cmd', 'bash', 'powershell']);

it('shows cd with the folder it was typed in', function () {
    $lw = Livewire::actingAs(superAdmin())->test(Console::class)->call('run', 'cd app');
    expect($lw->get('runs')[0]['where'])->toBe(base_path())   // prompt "~ $ cd app"
        ->and($lw->get('runs')[0]['cwd'])->toBe(base_path('app'))
        ->and(WebConsole::promptPath($lw->get('runs')[0]['where']))->toBe('~');
});
