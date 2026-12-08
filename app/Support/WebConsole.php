<?php

namespace App\Support;

use Illuminate\Support\Facades\Artisan;
use InvalidArgumentException;
use Symfony\Component\Console\Output\BufferedOutput;
use Throwable;

/**
 * Admin → System → Console: runs ARTISAN commands on the server (there is no SSH on the live host),
 * e.g. "migrate". Only the commands listed here; never shell commands. Commands that change data ask
 * for confirmation first; every run is written to the activity log (log "console").
 */
final class WebConsole
{
    /**
     * Allowed commands: name => [what it does, asks for confirmation, adds --force].
     *
     * @var array<string, array{0: string, 1: bool, 2: bool}>
     */
    public const COMMANDS = [
        'migrate:status' => ['List the migrations and whether each has run', false, false],
        'migrate' => ['Run the pending migrations (add --pretend to only show the SQL)', true, true],
        'migrate:rollback' => ['Undo the last batch of migrations', true, true],
        'db:seed' => ['Run a seeder, e.g. db:seed --class=LocationSeeder', true, true],
        'feed:build' => ['Build the feed now from the FTP files', true, false],
        'feed:sync-db' => ['Copy the current feed into the products / stocks tables', true, false],
        'orders:release-reservations' => ['Release the stock of pending orders older than RESERVE_RELEASE_MINUTES', false, false],
        'alerts:check' => ['Run the admin alert checks (feed age, database size)', false, false],
        'optimize:clear' => ['Clear every cache (config, routes, views, events, cache)', false, false],
        'cache:clear' => ['Clear the application cache', false, false],
        'config:clear' => ['Clear the config cache (after editing .env)', false, false],
        'route:clear' => ['Clear the route cache', false, false],
        'view:clear' => ['Clear the compiled views', false, false],
        'event:clear' => ['Clear the event cache', false, false],
        'queue:restart' => ['Restart the queue workers after a deploy', false, false],
        'queue:failed' => ['List the failed queue jobs (e.g. emails)', false, false],
        'queue:retry' => ['Retry failed jobs, e.g. queue:retry all', true, false],
        'schedule:list' => ['List the scheduled tasks and when they run next', false, false],
        'storage:link' => ['Create the public/storage link', false, false],
        'about' => ['Laravel, PHP and environment details', false, false],
        'up' => ['Bring the site out of maintenance mode', false, false],
    ];

    /** Refused with a reason (they wipe data, never end, or would lock everyone out). */
    public const BLOCKED = [
        'db:wipe' => 'drops every table',
        'migrate:fresh' => 'drops every table',
        'migrate:reset' => 'rolls back every migration',
        'migrate:refresh' => 'rolls back every migration',
        'down' => 'would lock the admin out too',
        'tinker' => 'is interactive',
        'db' => 'is interactive',
        'serve' => 'never ends',
        'queue:work' => 'is run by the cron every minute',
        'queue:listen' => 'never ends',
        'schedule:work' => 'never ends',
        'schedule:run' => 'is run by the cron every minute',
        'key:generate' => 'would log everyone out and break encrypted data',
    ];

    public static function enabled(): bool
    {
        return (bool) config('api.admin_console', true);
    }

    /**
     * Checks a typed line ("php artisan migrate --pretend" or "migrate --pretend") and returns
     * [command name, the line to run, needs confirmation].
     *
     * @return array{0: string, 1: string, 2: bool}
     */
    public static function parse(string $line): array
    {
        $line = trim(preg_replace('/\s+/', ' ', $line) ?? '');
        $line = preg_replace('/^(php\s+)?artisan\s+/i', '', $line) ?? '';
        if ($line === '') {
            throw new InvalidArgumentException('Type a command, e.g. migrate:status');
        }
        if (preg_match('/[;&|`$<>\\\\]|\r|\n/', $line)) {
            throw new InvalidArgumentException('Only one artisan command, without ; & | ` $ < > or \\ (this is not a shell).');
        }
        $name = strtolower(strtok($line, ' '));
        if (isset(self::BLOCKED[$name])) {
            throw new InvalidArgumentException("\"$name\" is not allowed here: it ".self::BLOCKED[$name].'.');
        }
        if (! isset(self::COMMANDS[$name])) {
            throw new InvalidArgumentException("\"$name\" is not in the allowed list. Allowed: ".implode(', ', array_keys(self::COMMANDS)).'.');
        }
        [, $confirm, $force] = self::COMMANDS[$name];
        $pretend = str_contains($line, '--pretend');
        if ($force && ! $pretend && ! str_contains($line, '--force')) {
            $line .= ' --force'; // production asks "Are you sure?" otherwise; the page asks instead
        }

        return [$name, $line, $confirm && ! $pretend];
    }

    /**
     * Runs a checked line and logs it.
     *
     * @return array{command: string, exit: int, output: string, ms: int, at: string}
     */
    public static function run(string $line): array
    {
        [$name, $line] = self::parse($line);
        @set_time_limit(600);
        $buffer = new BufferedOutput;
        $start = microtime(true);
        try {
            $exit = Artisan::call($line, [], $buffer);
            $output = $buffer->fetch();
        } catch (Throwable $e) {
            $exit = 1;
            $output = $buffer->fetch().get_class($e).': '.$e->getMessage();
        }
        $ms = (int) round((microtime(true) - $start) * 1000);
        $output = rtrim($output) === '' ? '(no output)' : rtrim($output);

        activity('console')->causedBy(auth('web')->user())->event('command')
            ->withProperties(['command' => $line, 'exit' => $exit, 'ms' => $ms, 'output' => mb_substr($output, 0, 5000)])
            ->log('php artisan '.$line);

        return ['command' => $line, 'exit' => $exit, 'output' => $output, 'ms' => $ms, 'at' => now()->format('H:i:s')];
    }
}
