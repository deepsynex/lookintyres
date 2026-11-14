<?php

namespace App\Console\Commands;

use App\Models\ApiRequestLog;
use App\Support\Settings;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

#[Signature('logs:archive {--force : Run even when the archive is switched off in Settings}')]
#[Description('Move API log rows older than one month into compressed monthly CSV files (PLAN §7). Off by default.')]
class LogsArchive extends Command
{
    public function handle(): int
    {
        if (! $this->option('force') && ! Settings::get('log_archive_enabled')) {
            $this->info('Log archive is off (Settings).');

            return self::SUCCESS;
        }

        $cutoff = now()->subMonthNoOverflow()->startOfMonth();
        $dir = storage_path('app/private/log-archive');
        File::ensureDirectoryExists($dir);

        $months = ApiRequestLog::query()->where('created_at', '<', $cutoff)
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as m")->distinct()->pluck('m');

        foreach ($months as $m) {
            $file = "$dir/api_request_logs_$m.csv.gz";
            $gz = gzopen($file, 'ab6');
            $header = ! filesize($file);
            $moved = 0;
            ApiRequestLog::query()->whereRaw("DATE_FORMAT(created_at, '%Y-%m') = ?", [$m])->orderBy('id')
                ->chunkById(2000, function ($rows) use ($gz, &$header, &$moved) {
                    foreach ($rows as $r) {
                        $a = $r->getAttributes();
                        if ($header) {
                            gzwrite($gz, "\xEF\xBB\xBF".self::csv(array_keys($a)));
                            $header = false;
                        }
                        gzwrite($gz, self::csv(array_values($a)));
                    }
                    DB::table('api_request_logs')->whereIn('id', $rows->pluck('id'))->delete();
                    $moved += $rows->count();
                });
            gzclose($gz);
            $this->info("$m: archived $moved rows to ".basename($file));
        }

        return self::SUCCESS;
    }

    private static function csv(array $values): string
    {
        $h = fopen('php://temp', 'r+');
        fputcsv($h, $values, escape: '');
        rewind($h);

        return stream_get_contents($h);
    }
}
