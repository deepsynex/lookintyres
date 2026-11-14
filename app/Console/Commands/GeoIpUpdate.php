<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use PharData;

#[Signature('geoip:update')]
#[Description('Download the free MaxMind GeoLite2 City + ASN databases (monthly, needs MAXMIND_ACCOUNT_ID and MAXMIND_LICENSE_KEY)')]
class GeoIpUpdate extends Command
{
    public function handle(): int
    {
        $account = config('services.maxmind.account_id');
        $key = config('services.maxmind.license_key');
        if (! $account || ! $key) {
            $this->warn('MAXMIND_ACCOUNT_ID / MAXMIND_LICENSE_KEY not set; GeoIP columns stay empty. Create a free account at maxmind.com.');

            return self::SUCCESS;
        }

        $dir = storage_path('app/private/geoip');
        File::ensureDirectoryExists($dir);
        foreach (['GeoLite2-City', 'GeoLite2-ASN'] as $edition) {
            $tgz = "$dir/$edition.tar.gz";
            $res = Http::withBasicAuth($account, $key)->timeout(120)->withOptions(['sink' => $tgz])
                ->get("https://download.maxmind.com/geoip/databases/$edition/download", ['suffix' => 'tar.gz']);
            if (! $res->successful()) {
                $this->error("$edition: HTTP ".$res->status());

                continue;
            }
            $tmp = "$dir/tmp-$edition";
            File::deleteDirectory($tmp);
            (new PharData($tgz))->extractTo($tmp, null, true);
            foreach (File::allFiles($tmp) as $f) {
                if ($f->getExtension() === 'mmdb') {
                    rename($f->getPathname(), "$dir/$edition.mmdb");
                }
            }
            File::deleteDirectory($tmp);
            @unlink($tgz);
            $this->info("$edition updated");
        }

        return self::SUCCESS;
    }
}
