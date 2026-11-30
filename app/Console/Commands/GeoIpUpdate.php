<?php

namespace App\Console\Commands;

use GeoIp2\Database\Reader;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use PharData;
use Throwable;

/**
 * IP geolocation databases for the API logs (country, region, city, ISP / ASN), kept on this
 * server so lookups are instant, unlimited and never leave it:
 *
 *  - DB-IP Lite (default): free, no account; monthly files from download.db-ip.com
 *    (CC BY 4.0 – the API logs page shows "IP geolocation by DB-IP").
 *  - MaxMind GeoLite2: used instead when MAXMIND_ACCOUNT_ID and MAXMIND_LICENSE_KEY are set.
 *
 * A downloaded file only replaces the current one after it opens as a valid database.
 */
#[Signature('geoip:update {--source= : dbip or maxmind (default: maxmind when its keys are set, otherwise dbip)}')]
#[Description('Download the IP geolocation databases (DB-IP Lite, or MaxMind GeoLite2 when its keys are set)')]
class GeoIpUpdate extends Command
{
    public function handle(): int
    {
        @set_time_limit(900);
        File::ensureDirectoryExists(dirname((string) config('api.geoip_database')));

        $maxmind = config('services.maxmind.account_id') && config('services.maxmind.license_key');
        $source = $this->option('source') ?: ($maxmind ? 'maxmind' : 'dbip');

        $ok = $source === 'maxmind' ? $this->maxmind() : $this->dbip();

        return $ok ? self::SUCCESS : self::FAILURE;
    }

    /** DB-IP Lite: this month's files, or last month's when this month's are not published yet. */
    private function dbip(): bool
    {
        $targets = ['city' => config('api.geoip_database'), 'asn' => config('api.geoip_asn_database')];
        $ok = true;
        foreach ($targets as $edition => $target) {
            $done = false;
            foreach ([now(), now()->subMonthNoOverflow()] as $month) {
                $url = sprintf('https://download.db-ip.com/free/dbip-%s-lite-%s.mmdb.gz', $edition, $month->format('Y-m'));
                $gz = "$target.download.gz";
                try {
                    $res = Http::timeout(600)->withOptions(['sink' => $gz])->get($url);
                } catch (Throwable $e) {
                    $this->warn("$url: ".$e->getMessage());

                    continue;
                }
                if (! $res->successful()) {
                    @unlink($gz);
                    $this->line("$url: HTTP {$res->status()}");

                    continue;
                }
                if ($this->install($gz, $target, gzip: true)) {
                    $this->info("DB-IP $edition lite {$month->format('Y-m')} installed");
                    $done = true;
                    break;
                }
            }
            if (! $done) {
                $this->error("DB-IP $edition: no valid file could be downloaded; the current database (if any) is kept.");
                $ok = false;
            }
        }

        return $ok;
    }

    private function maxmind(): bool
    {
        $account = config('services.maxmind.account_id');
        $key = config('services.maxmind.license_key');
        if (! $account || ! $key) {
            $this->error('MAXMIND_ACCOUNT_ID / MAXMIND_LICENSE_KEY are not set.');

            return false;
        }

        $ok = true;
        foreach (['GeoLite2-City' => config('api.geoip_database'), 'GeoLite2-ASN' => config('api.geoip_asn_database')] as $edition => $target) {
            $dir = dirname($target);
            $tgz = "$dir/$edition.tar.gz";
            $res = Http::withBasicAuth($account, $key)->timeout(600)->withOptions(['sink' => $tgz])
                ->get("https://download.maxmind.com/geoip/databases/$edition/download", ['suffix' => 'tar.gz']);
            if (! $res->successful()) {
                @unlink($tgz);
                $this->error("$edition: HTTP ".$res->status());
                $ok = false;

                continue;
            }
            $tmp = "$dir/tmp-$edition";
            File::deleteDirectory($tmp);
            (new PharData($tgz))->extractTo($tmp, null, true);
            $installed = false;
            foreach (File::allFiles($tmp) as $f) {
                if ($f->getExtension() === 'mmdb') {
                    $installed = $this->install($f->getPathname(), $target, gzip: false);
                }
            }
            File::deleteDirectory($tmp);
            @unlink($tgz);
            $installed ? $this->info("$edition installed") : $ok = false;
        }

        return $ok;
    }

    /** Unpacks (gzip) to a temporary file, checks it opens as a database, then swaps it in. */
    private function install(string $file, string $target, bool $gzip): bool
    {
        $tmp = "$target.new";
        try {
            if ($gzip) {
                $in = gzopen($file, 'rb');
                $out = fopen($tmp, 'wb');
                while (! gzeof($in)) {
                    fwrite($out, (string) gzread($in, 1 << 20));
                }
                gzclose($in);
                fclose($out);
                @unlink($file);
            } else {
                copy($file, $tmp);
            }
            $reader = new Reader($tmp); // throws when the file is not a valid database
            $type = $reader->metadata()->databaseType;
            $reader->close();
            rename($tmp, $target);
            $this->line("  $type → ".basename($target).' ('.round(filesize($target) / 1048576).' MB)');

            return true;
        } catch (Throwable $e) {
            @unlink($tmp);
            @unlink($file);
            $this->error('  invalid database file: '.$e->getMessage());

            return false;
        }
    }
}
