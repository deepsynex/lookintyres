<?php

namespace App\Logging;

use App\Models\ApiRequestLog;
use App\Models\Company;
use DeviceDetector\DeviceDetector;
use GeoIp2\Database\Reader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/**
 * Writes one api_request_logs row per call (PLAN §7). Runs after the response is sent.
 * Long values are kept compact; GeoIP + UA parsing results go in short columns.
 */
class ApiRequestLogger
{
    private const CLIENT_TOOLS = [
        'PostmanRuntime' => 'Postman',
        'insomnia' => 'Insomnia',
        'curl/' => 'curl',
        'Wget' => 'wget',
        'HTTPie' => 'HTTPie',
        'GuzzleHttp' => 'Guzzle',
        'Symfony HttpClient' => 'Symfony HttpClient',
        'axios' => 'axios',
        'node-fetch' => 'node-fetch',
        'undici' => 'Node fetch',
        'python-requests' => 'python-requests',
        'python-httpx' => 'httpx',
        'aiohttp' => 'aiohttp',
        'Python-urllib' => 'urllib',
        'okhttp' => 'OkHttp',
        'Java/' => 'Java',
        'Apache-HttpClient' => 'Apache HttpClient',
        'Go-http-client' => 'Go',
        'Dart' => 'Dart',
        'RestSharp' => 'RestSharp',
        '.NET' => '.NET',
        'PowerShell' => 'PowerShell',
        'Scribe' => 'Docs try-it-out',
    ];

    private static ?Reader $city = null;

    private static ?Reader $asn = null;

    public function log(Request $request, Response $response): void
    {
        try {
            $this->write($request, $response);
        } catch (Throwable $e) {
            report($e); // logging must never break the API
        }
    }

    private function write(Request $request, Response $response): void
    {
        /** @var Company|null $company */
        $company = $request->attributes->get('company');
        $started = $request->attributes->get('started_at');
        $ms = $started ? (int) ((hrtime(true) - $started) / 1e6) : 0;
        $ip = $request->ip();
        $ua = (string) $request->userAgent();
        $status = $response->getStatusCode();

        $query = $request->query();
        unset($query['filter']);

        $row = [
            'request_id' => $request->attributes->get('request_id') ?? (string) Str::uuid(),
            'company_id' => $company?->id,
            'api_key_prefix' => $request->attributes->get('api_key_prefix'),
            'method' => $request->method(),
            'endpoint' => $request->route()?->getName() ? preg_replace('/^api\.v1\.|^api\./', '', $request->route()->getName()) : 'unknown', // v2 calls: v2.products.index
            'path' => Str::limit('/'.ltrim($request->path(), '/'), 495, ''),
            'query_params' => $query ?: null,
            'filters_used' => $request->attributes->get('filters_used') ?: ($request->query('filter') ?: null),
            'fields_returned' => $request->attributes->get('fields_returned'),
            'status_code' => $status,
            'error_code' => $request->attributes->get('error_code'),
            'response_time_ms' => $ms,
            'rows_returned' => (int) $request->attributes->get('rows_returned', 0),
            'response_bytes' => (int) ($request->attributes->get('response_bytes') ?? strlen((string) $response->getContent())),
            'snapshot_hash' => $request->attributes->get('snapshot_hash'),
            'ip' => $ip,
            'x_forwarded_for' => Str::limit((string) $request->header('X-Forwarded-For'), 250, '') ?: null,
            'ip_allowed' => $request->attributes->get('ip_allowed', true),
            'host' => Str::limit($request->getHost(), 100, ''),
            'user_agent' => Str::limit($ua, 495, '') ?: null,
            'referer' => Str::limit((string) $request->header('Referer'), 250, '') ?: null,
            'origin' => Str::limit((string) $request->header('Origin'), 250, '') ?: null,
            'accept_language' => Str::limit((string) $request->header('Accept-Language'), 100, '') ?: null,
            'created_at' => now(),
        ];

        ApiRequestLog::query()->create(array_merge($row, $this->geo($ip), $this->agent($ua)));

        if ($company && $status < 400) {
            // cheap "last used" stamp, at most once a minute
            if (Cache::add('company-last-used:'.$company->id, 1, 60)) {
                Company::withoutTimestamps(fn () => Company::query()->whereKey($company->id)
                    ->update(['api_key_last_used_at' => now(), 'last_api_ip' => $ip]));
            }
        }
    }

    /** @return array<string, mixed> */
    public function agent(string $ua): array
    {
        if ($ua === '') {
            return [];
        }

        return Cache::remember('ua:'.md5($ua), 86400, function () use ($ua) {
            $tool = null;
            foreach (self::CLIENT_TOOLS as $needle => $name) {
                if (stripos($ua, $needle) !== false) {
                    $tool = $name;
                    break;
                }
            }

            $dd = new DeviceDetector($ua);
            $dd->discardBotInformation();
            $dd->parse();
            $client = $dd->getClient();
            $os = $dd->getOs();

            return [
                'browser' => Str::limit((string) (is_array($client) ? ($client['name'] ?? '') : ''), 40, '') ?: null,
                'browser_version' => Str::limit((string) (is_array($client) ? ($client['version'] ?? '') : ''), 20, '') ?: null,
                'os' => Str::limit((string) (is_array($os) ? ($os['name'] ?? '') : ''), 40, '') ?: null,
                'os_version' => Str::limit((string) (is_array($os) ? ($os['version'] ?? '') : ''), 20, '') ?: null,
                'device_type' => Str::limit($dd->getDeviceName(), 20, '') ?: ($tool ? 'script' : null),
                'device_brand' => Str::limit($dd->getBrandName(), 40, '') ?: null,
                'is_bot' => $dd->isBot(),
                'client_tool' => $tool ?? (is_array($client) && ($client['type'] ?? null) === 'library' ? Str::limit($client['name'], 30, '') : null),
            ];
        });
    }

    /** @return array<string, mixed> */
    public function geo(?string $ip): array
    {
        if (! $ip) {
            return [];
        }

        // nothing to look up yet: don't cache an empty answer (it would hide the location for a day)
        if (! $this->cityReader() && ! $this->asnReader()) {
            return [];
        }

        return Cache::remember('geo:'.self::geoVersion().':'.$ip, 86400, function () use ($ip) {
            $out = [];
            try {
                if ($reader = $this->cityReader()) {
                    $r = $reader->city($ip);
                    $out = [
                        'country_code' => $r->country->isoCode,
                        'country' => Str::limit((string) $r->country->name, 60, '') ?: null,
                        'region' => Str::limit((string) $r->mostSpecificSubdivision->name, 60, '') ?: null,
                        'city' => Str::limit((string) $r->city->name, 60, '') ?: null,
                        'lat' => $r->location->latitude,
                        'lng' => $r->location->longitude,
                        'timezone' => $r->location->timeZone,
                    ];
                }
            } catch (Throwable) {
                // private / unknown address
            }
            try {
                if ($reader = $this->asnReader()) {
                    $a = $reader->asn($ip);
                    $out['asn'] = $a->autonomousSystemNumber;
                    $out['isp'] = Str::limit((string) $a->autonomousSystemOrganization, 100, '') ?: null;
                }
            } catch (Throwable) {
            }

            return $out;
        });
    }

    /**
     * Where the location data comes from, e.g. "DB-IP" or "MaxMind" (null = no database installed).
     * The API logs page shows the DB-IP credit when it is DB-IP.
     */
    public static function geoSource(): ?string
    {
        foreach ([config('api.geoip_database'), config('api.geoip_asn_database')] as $path) {
            if (! is_file((string) $path)) {
                continue;
            }
            try {
                $type = (new Reader((string) $path))->metadata()->databaseType;
            } catch (Throwable) {
                continue;
            }

            return str_contains(strtoupper($type), 'DBIP') ? 'DB-IP' : 'MaxMind';
        }

        return null;
    }

    /** Changes when a new database is installed, so cached lookups are redone. */
    private static function geoVersion(): string
    {
        $path = (string) config('api.geoip_database');

        return is_file($path) ? (string) filemtime($path) : '0';
    }

    private function cityReader(): ?Reader
    {
        $path = config('api.geoip_database');

        return self::$city ??= (is_file($path) ? new Reader($path) : null);
    }

    private function asnReader(): ?Reader
    {
        $path = config('api.geoip_asn_database');

        return self::$asn ??= (is_file($path) ? new Reader($path) : null);
    }
}
