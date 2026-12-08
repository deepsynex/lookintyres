<?php

namespace App\Filament\Pages;

use App\Filament\Support\Standard;
use App\Support\WebConsole;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use InvalidArgumentException;
use UnitEnum;

/**
 * Admin → System → Console: type an artisan command (e.g. "migrate") and see its output. Super Admin
 * only; allowed commands only (App\Support\WebConsole); data-changing ones ask first. .env
 * ADMIN_CONSOLE=false hides the page.
 */
class Console extends Page
{
    protected string $view = 'filament.pages.console';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCommandLine;

    protected static string|UnitEnum|null $navigationGroup = 'System';

    protected static ?int $navigationSort = 10;

    protected static ?string $title = 'Console';

    public string $command = '';

    /** @var list<array{command: string, exit: int, output: string, ms: int, at: string}> this visit's runs, newest last */
    public array $runs = [];

    public static function canAccess(): bool
    {
        return Standard::isSuperAdmin() && WebConsole::enabled();
    }

    /** Commands shown as buttons under the prompt. */
    public function quickCommands(): array
    {
        return ['migrate:status', 'migrate --pretend', 'migrate', 'optimize:clear', 'config:clear', 'queue:failed', 'schedule:list', 'about'];
    }

    public function allowedCommands(): array
    {
        return WebConsole::COMMANDS;
    }

    /** Enter / Run: checks the command; asks first when it changes data. */
    public function run(?string $line = null): void
    {
        $line ??= $this->command;
        try {
            [, $checked, $confirm] = WebConsole::parse($line);
        } catch (InvalidArgumentException $e) {
            Notification::make()->danger()->title('Not run')->body($e->getMessage())->send();

            return;
        }
        $this->command = $line;
        if ($confirm) {
            $this->mountAction('confirmRun', ['line' => $checked]);

            return;
        }
        $this->execute($checked);
    }

    public function confirmRunAction(): Action
    {
        return Action::make('confirmRun')->requiresConfirmation()->color('danger')->icon('heroicon-o-command-line')
            ->modalHeading('Run this on the server?')
            ->modalDescription(fn (array $arguments) => 'php artisan '.($arguments['line'] ?? '').' — this changes the live database or files. Check the command before you run it.')
            ->modalSubmitActionLabel('Run it')
            ->action(fn (array $arguments) => $this->execute((string) ($arguments['line'] ?? '')));
    }

    public function clearRuns(): void
    {
        $this->runs = [];
    }

    private function execute(string $line): void
    {
        try {
            $run = WebConsole::run($line);
        } catch (InvalidArgumentException $e) {
            Notification::make()->danger()->title('Not run')->body($e->getMessage())->send();

            return;
        }
        $this->runs[] = $run;
        $this->runs = array_slice($this->runs, -20);
        $this->command = '';
        $this->dispatch('console-ran');
    }
}
