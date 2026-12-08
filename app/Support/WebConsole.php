<?php

namespace App\Support;

use Illuminate\Support\Facades\Artisan;
use InvalidArgumentException;
use Symfony\Component\Console\Output\BufferedOutput;
use Symfony\Component\Process\Process;
use Throwable;

/**
 * Admin → System → Console (there is no SSH on the live host): runs an artisan command
 * ("php artisan migrate", "artisan migrate" or just "migrate") or a shell command ("ls -la",
 * "git status", "composer show") in the app folder. Commands that can change data or files ask
 * first; a few that wipe the database, never end or wreck the server are refused. Every run is
 * written to the activity log (log "console"), with passwords and keys hidden.
 */
final class WebConsole
{
    /** Artisan commands that only read or clear caches: run without asking. */
    public const SAFE_ARTISAN = [
        'about', 'list', 'help', 'env', 'inspire', 'migrate:status', 'schedule:list', 'route:list', 'event:list',
        'queue:failed', 'queue:monitor', 'model:show', 'db:show', 'db:table', 'db:monitor', 'config:show', 'channel:list',
        'optimize:clear', 'cache:clear', 'config:clear', 'route:clear', 'view:clear', 'event:clear', 'queue:restart',
        'orders:release-reservations', 'alerts:check', 'storage:link', 'up', 'permission:show',
    ];

    /** Artisan commands refused, with the reason. */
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

    /** Shell commands that only read: run without asking (when not chained or writing to a file). */
    public const SAFE_SHELL = ['ls', 'pwd', 'whoami', 'id', 'date', 'uptime', 'df', 'du', 'free', 'cat', 'head', 'tail', 'grep', 'wc', 'which', 'echo', 'stat', 'file', 'dir', 'type'];

    /** Shell patterns refused outright. */
    private const DANGEROUS_SHELL = [
        '/\brm\s+(-[a-z]*\s+)*(\/|~|\*|\.\.?)(\s|$)/i' => 'deletes the whole server, home or app folder',
        '/\b(mkfs|fdisk|shutdown|reboot|halt|poweroff|init\s+0)\b/i' => 'can destroy or stop the server',
        '/\bdd\s+if=/i' => 'can overwrite disks',
        '/:\(\)\s*\{/' => 'is a fork bomb',
        '/\bchmod\s+(-R\s+)?[0-7]*7{2,3}\s+\/(\s|$)/i' => 'opens the whole server',
    ];

    /** Shells and programs that wait for typing: refused when typed alone (a web page cannot type into them). */
    private const INTERACTIVE = ['cmd', 'cmd.exe', 'bash', 'sh', 'zsh', 'powershell', 'pwsh', 'python', 'python3', 'node', 'php', 'mysql', 'vi', 'vim', 'nano', 'top', 'htop', 'less', 'more', 'ssh', 'ftp'];

    /** Seconds a shell command may run. */
    public const SHELL_TIMEOUT = 120;

    public static function enabled(): bool
    {
        return (bool) config('api.admin_console', true);
    }

    public static function shellEnabled(): bool
    {
        return self::enabled() && (bool) config('api.admin_console_shell', true);
    }

    /** Can PHP start processes here (shared hosts often disable proc_open)? */
    public static function shellAvailable(): bool
    {
        $off = array_map('trim', explode(',', (string) ini_get('disable_functions')));

        return function_exists('proc_open') && ! in_array('proc_open', $off, true);
    }

    /**
     * Checks a typed line.
     *
     * @return array{mode: 'artisan'|'shell', name: string, line: string, confirm: bool}
     */
    public static function parse(string $line): array
    {
        $line = trim(str_replace(["\r", "\n"], ' ', $line));
        if ($line === '') {
            throw new InvalidArgumentException('Type a command, e.g. migrate:status or ls -la');
        }
        if (preg_match('/^(cls|clear)$/i', $line)) {
            return ['mode' => 'clear', 'name' => 'clear', 'line' => $line, 'confirm' => false];
        }
        if (preg_match('/^(cd|chdir)(\s+(\/d\s+)?(.*))?$/i', $line, $m) && ! preg_match('/(;|&&|\|\|)/', $line)) {
            return ['mode' => 'cd', 'name' => 'cd', 'line' => trim($m[4] ?? ''), 'confirm' => false];
        }
        $explicit = preg_match('/^(php\s+)?artisan(\s+|$)/i', $line) === 1;
        $rest = trim((string) preg_replace('/^(php\s+)?artisan(\s+|$)/i', '', $line));
        $first = strtolower((string) strtok($explicit ? $rest : $line, ' '));

        if ($explicit || isset(Artisan::all()[$first])) {
            return self::parseArtisan($explicit ? $rest : $line);
        }

        return self::parseShell($line, $first);
    }

    /** @return array{mode: 'artisan', name: string, line: string, confirm: bool} */
    private static function parseArtisan(string $line): array
    {
        $line = trim(preg_replace('/\s+/', ' ', $line) ?? '');
        if ($line === '') {
            $line = 'list';
        }
        $name = strtolower((string) strtok($line, ' '));
        if (isset(self::BLOCKED[$name])) {
            throw new InvalidArgumentException("\"$name\" is not allowed here: it ".self::BLOCKED[$name].'.');
        }
        $pretend = str_contains($line, '--pretend');
        $readOnly = in_array($name, self::SAFE_ARTISAN, true) || str_ends_with($name, ':status') || str_ends_with($name, ':list') || str_ends_with($name, ':show');
        $confirm = ! $readOnly && ! $pretend;
        $command = Artisan::all()[$name] ?? null;
        if ($confirm && $command && $command->getDefinition()->hasOption('force') && ! str_contains($line, '--force')) {
            $line .= ' --force'; // production asks "Are you sure?" otherwise; the page asks instead
        }

        return ['mode' => 'artisan', 'name' => $name, 'line' => $line, 'confirm' => $confirm];
    }

    /** @return array{mode: 'shell', name: string, line: string, confirm: bool} */
    private static function parseShell(string $line, string $first): array
    {
        if (! self::shellEnabled()) {
            throw new InvalidArgumentException("\"$first\" is not an artisan command, and shell commands are switched off (ADMIN_CONSOLE_SHELL=false).");
        }
        if (in_array(strtolower(trim($line)), self::INTERACTIVE, true)) {
            throw new InvalidArgumentException("\"$line\" on its own opens a program that waits for typing, which a web page cannot do. Type the commands here directly (e.g. dir, ls, php -v), or give it a command: cmd /c ver, bash -c \"ls\".");
        }
        foreach (self::DANGEROUS_SHELL as $pattern => $why) {
            if (preg_match($pattern, $line)) {
                throw new InvalidArgumentException("Not allowed: this command $why.");
            }
        }
        $chained = preg_match('/(;|&&|\|\||>|`|\$\()/', $line) === 1;
        $readOnly = in_array($first, self::SAFE_SHELL, true) && ! $chained;

        return ['mode' => 'shell', 'name' => $first, 'line' => $line, 'confirm' => ! $readOnly];
    }

    /**
     * Runs a checked line and logs it.
     *
     * @param  string|null  $cwd  folder shell commands run in (the console remembers "cd"); null = the app folder
     * @return array{mode: string, command: string, exit: int, output: string, ms: int, at: string, cwd: string, where: string}
     */
    public static function run(string $line, ?string $cwd = null): array
    {
        $p = self::parse($line);
        $cwd = self::folder($cwd);
        if ($p['mode'] === 'cd') {
            $to = self::changeDir($cwd, $p['line']); // throws when the folder does not exist

            return ['mode' => 'cd', 'command' => 'cd '.$p['line'], 'exit' => 0, 'output' => $to, 'ms' => 0, 'at' => now()->format('H:i:s'), 'cwd' => $to, 'where' => $cwd];
        }
        @set_time_limit(600);
        $start = microtime(true);
        if ($p['mode'] === 'artisan') {
            $buffer = new BufferedOutput;
            try {
                $exit = Artisan::call($p['line'], [], $buffer);
                $output = $buffer->fetch();
            } catch (Throwable $e) {
                $exit = 1;
                $output = $buffer->fetch().get_class($e).': '.$e->getMessage();
            }
        } elseif (! self::shellAvailable()) {
            $exit = 1;
            $output = 'Shell commands cannot run on this server: PHP\'s proc_open is disabled by the host. Artisan commands still work.';
        } else {
            try {
                $process = Process::fromShellCommandline($p['line'], $cwd, null, '', self::SHELL_TIMEOUT);
                $process->run();
                $exit = (int) $process->getExitCode();
                $output = $process->getOutput().$process->getErrorOutput();
            } catch (Throwable $e) {
                $exit = 1;
                $output = get_class($e).': '.$e->getMessage();
            }
        }
        $ms = (int) round((microtime(true) - $start) * 1000);
        $output = rtrim($output) === '' ? '(no output)' : rtrim($output);
        $shown = ($p['mode'] === 'artisan' ? 'php artisan ' : '').$p['line'];

        activity('console')->causedBy(auth('web')->user())->event($p['mode'])
            ->withProperties(['command' => $shown, 'mode' => $p['mode'], 'cwd' => $cwd, 'exit' => $exit, 'ms' => $ms, 'output' => mb_substr(self::redact($output), 0, 5000)])
            ->log($shown);

        return ['mode' => $p['mode'], 'command' => $shown, 'exit' => $exit, 'output' => $output, 'ms' => $ms, 'at' => now()->format('H:i:s'), 'cwd' => $cwd, 'where' => $cwd];
    }

    /** An existing folder, else the app folder. */
    public static function folder(?string $cwd): string
    {
        return $cwd !== null && $cwd !== '' && is_dir($cwd) ? $cwd : base_path();
    }

    /**
     * "cd": the folder $to (relative to $from, absolute, ".." or "~" = the app folder), which must exist.
     * "cd" alone just shows where you are.
     */
    public static function changeDir(string $from, string $to): string
    {
        $to = trim($to, " \t\"'");
        if ($to === '') {
            return $from;
        }
        if ($to === '~') {
            return base_path();
        }
        $absolute = str_starts_with($to, '/') || str_starts_with($to, '\\') || preg_match('/^[A-Za-z]:[\\\\\/]?/', $to);
        $path = realpath($absolute ? $to : $from.DIRECTORY_SEPARATOR.$to);
        if ($path === false || ! is_dir($path)) {
            throw new InvalidArgumentException("cd: no such folder: $to");
        }

        return $path;
    }

    /** The folder as shown in the prompt: relative to the app folder ("~" = the app folder). */
    public static function promptPath(?string $cwd): string
    {
        $cwd = self::folder($cwd);
        $base = base_path();
        if ($cwd === $base) {
            return '~';
        }

        return str_starts_with($cwd, $base.DIRECTORY_SEPARATOR) ? '~'.DIRECTORY_SEPARATOR.substr($cwd, strlen($base) + 1) : $cwd;
    }

    /** Hides values of passwords, keys, secrets and tokens before the output is saved in the log. */
    public static function redact(string $text): string
    {
        return (string) preg_replace('/\b([A-Z0-9_]*(PASSWORD|PASS|SECRET|KEY|TOKEN)[A-Z0-9_]*\s*[=:]\s*)("[^"]*"|\'[^\']*\'|\S+)/i', '$1********', $text);
    }
}
