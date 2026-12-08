<?php

namespace App\Filament\Pages;

use App\Filament\Support\Standard;
use App\Support\WebConsole;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Hash;
use InvalidArgumentException;
use UnitEnum;

/**
 * Admin → System → Console: type an artisan or shell command and see its output. Super Admin only.
 * Commands that change data or files ask first; the first shell command of a visit also asks for
 * the admin's password. .env ADMIN_CONSOLE=false hides the page, ADMIN_CONSOLE_SHELL=false allows
 * artisan commands only (App\Support\WebConsole).
 */
class Console extends Page
{
    protected string $view = 'filament.pages.console';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCommandLine;

    protected static string|UnitEnum|null $navigationGroup = 'System';

    protected static ?int $navigationSort = 10;

    protected static ?string $title = 'Console';

    public string $command = '';

    /** @var list<array{mode: string, command: string, exit: int, output: string, ms: int, at: string}> this visit's runs, newest last */
    public array $runs = [];

    /** Folder shell commands run in (changed with "cd"); empty = the app folder. */
    public string $cwd = '';

    /** Password given for shell commands on this visit. */
    public bool $shellUnlocked = false;

    public static function canAccess(): bool
    {
        return Standard::isSuperAdmin() && WebConsole::enabled();
    }

    /** Commands shown as buttons under the prompt. */
    public function quickCommands(): array
    {
        $artisan = ['migrate:status', 'migrate --pretend', 'migrate', 'optimize:clear', 'queue:failed', 'schedule:list', 'about'];

        return WebConsole::shellEnabled() ? [...$artisan, 'ls -la', 'tail -n 50 storage/logs/laravel.log', 'php -v', 'df -h'] : $artisan;
    }

    /** Enter / Run: checks the command; asks first when it changes data or files (and for the password before shell). */
    public function run(?string $line = null): void
    {
        $line ??= $this->command;
        try {
            $p = WebConsole::parse($line);
        } catch (InvalidArgumentException $e) {
            Notification::make()->danger()->title('Not run')->body($e->getMessage())->send();

            return;
        }
        $this->command = $line;
        if ($p['mode'] === 'clear') {
            $this->clearRuns();
            $this->command = '';

            return;
        }
        $needsPassword = $p['mode'] === 'shell' && ! $this->shellUnlocked;
        if ($p['confirm'] || $needsPassword) {
            $this->mountAction('confirmRun', ['line' => $line, 'shown' => ($p['mode'] === 'artisan' ? 'php artisan ' : '').$p['line'], 'password' => $needsPassword, 'confirm' => $p['confirm']]);

            return;
        }
        $this->execute($line);
    }

    public function confirmRunAction(): Action
    {
        return Action::make('confirmRun')->color('danger')->icon('heroicon-o-command-line')
            ->modalIcon('heroicon-o-command-line')->modalIconColor('danger')
            ->modalHeading(fn (array $arguments) => ($arguments['confirm'] ?? true) ? 'Run this on the server?' : 'Confirm it is you')
            ->modalDescription(fn (array $arguments) => '$ '.($arguments['shown'] ?? '').(($arguments['confirm'] ?? true)
                ? ' — this can change the live database or files. Check the command before you run it.'
                : ' — shell commands need your password once per visit.'))
            ->schema(fn (array $arguments) => ($arguments['password'] ?? false) ? [
                TextInput::make('password')->label('Your admin password')->password()->revealable()->required()
                    ->helperText('Asked before the first shell command of this visit.'),
            ] : [])
            ->modalSubmitActionLabel('Run it')
            ->action(function (array $arguments, array $data, Action $action) {
                if ($arguments['password'] ?? false) {
                    if (! Hash::check((string) ($data['password'] ?? ''), (string) auth('web')->user()?->getAuthPassword())) {
                        Notification::make()->danger()->title('Wrong password')->body('The command was not run.')->send();
                        $action->halt();
                    }
                    $this->shellUnlocked = true;
                }
                $this->execute((string) ($arguments['line'] ?? ''));
            });
    }

    public function clearRuns(): void
    {
        $this->runs = [];
    }

    private function execute(string $line): void
    {
        try {
            $run = WebConsole::run($line, $this->cwd);
        } catch (InvalidArgumentException $e) {
            Notification::make()->danger()->title('Not run')->body($e->getMessage())->send();

            return;
        }
        if ($run['mode'] === 'cd') {
            $this->cwd = $run['cwd'];
        }
        $this->runs[] = $run;
        $this->runs = array_slice($this->runs, -20);
        $this->command = '';
        $this->dispatch('console-ran');
    }
}
