<?php

namespace App\Console\Commands;

use App\Logging\ApiRequestLogger;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Fills in country / region / city / ISP for API calls logged before the geolocation database
 * was installed. Only empty location fields of rows whose location was never found are filled;
 * nothing else in the (append-only) log is changed.
 */
#[Signature('geoip:backfill {--chunk=500 : IP addresses per batch}')]
#[Description('Fill in the location of past API calls from their IP (after geoip:update)')]
class GeoIpBackfill extends Command
{
    private const GEO_COLUMNS = ['country_code', 'country', 'region', 'city', 'lat', 'lng', 'timezone', 'asn', 'isp'];

    public function handle(ApiRequestLogger $logger): int
    {
        if (ApiRequestLogger::geoSource() === null) {
            $this->error('No geolocation database installed. Run geoip:update first.');

            return self::FAILURE;
        }

        $empty = fn () => DB::table('api_request_logs')->whereNotNull('ip')->whereNull('country_code')->whereNull('asn');
        $ips = $empty()->distinct()->orderBy('ip')->pluck('ip');
        $found = 0;
        $rows = 0;
        foreach ($ips->chunk((int) $this->option('chunk')) as $chunk) {
            foreach ($chunk as $ip) {
                $geo = array_intersect_key($logger->geo($ip), array_flip(self::GEO_COLUMNS));
                if ($geo === []) {
                    continue; // private / unknown address
                }
                $found++;
                $rows += $empty()->where('ip', $ip)->update($geo);
            }
        }

        $this->info(sprintf('%d of %d IP addresses located; %d logged calls filled in.', $found, $ips->count(), $rows));

        return self::SUCCESS;
    }
}
