<?php

namespace App\Http\Controllers\Api\V1;

use App\Feed\FeedRepository;
use App\Feed\FieldSet;
use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Shared helpers for API v1 controllers. Controllers live under Api\V1 so a V2 can run
 * next to it; the snapshot and filter engine are shared (PLAN §10.1).
 */
abstract class ApiController extends Controller
{
    public function __construct(protected readonly FeedRepository $feed) {}

    protected function company(Request $request): Company
    {
        return $request->attributes->get('company');
    }

    protected function fields(Request $request): FieldSet
    {
        // the fields this company may get (admin → company → Field access → API); nothing ticked = all
        return FieldSet::forJsonKeys($this->jsonKeys($request));
    }

    /**
     * Product file keys this company's API returns; null = every key (Company → Field access → API).
     *
     * @return list<string>|null
     */
    protected function jsonKeys(Request $request): ?array
    {
        return $request->attributes->get('company')?->apiFieldKeys();
    }

    /** A product row as the API returns it: with PROPOSED_NAME and BRAND_NAME, only the company's keys, then `fields=` (exact names). */
    protected function pickProduct(Request $request, array $row): array
    {
        $code = (string) ($row['ITCODE'] ?? '');
        $row = array_replace($row, array_intersect_key(Product::overrides()[$code] ?? [], $row)); // fields changed in Products → Edit
        $row[Product::PROPOSED_KEY] = Product::proposedNames()[$code] ?? null; // typed in Products
        $row[Product::BRAND_KEY] = \App\Models\Brand::nameFor(isset($row['ITBRND']) ? (string) $row['ITBRND'] : null); // full brand name (Settings → Brands)
        $keys = $this->jsonKeys($request);

        return $this->pickRaw($request, $keys === null ? $row : array_intersect_key($row, array_flip($keys)));
    }

    /**
     * Stock locations the API caller may see; null = all. The same stores as the company's portal
     * users (Company → Edit → Shop → Stock locations; nothing ticked = all), without the stores
     * switched off in Settings → Locations.
     *
     * @return list<string>|null
     */
    protected function locations(Request $request): ?array
    {
        $company = $request->attributes->get('company');
        if (! $company) {
            return null;
        }
        if (! $request->attributes->has('api_locations')) {
            $request->attributes->set('api_locations', $company->locationList());
        }

        return $request->attributes->get('api_locations');
    }

    /**
     * Max qty per store of the company (same form, same rule as the Shop): a store's quantity is never
     * sent above the typed max qty, or above 100 when the box is empty. Stock held by orders is not taken off.
     *
     * @return array<string, int>
     */
    protected function caps(Request $request): array
    {
        return $request->attributes->get('company')?->storeCaps() ?? [];
    }

    /** Part of every ETag: the answer changes when the admin changes the company's stores or max qty. */
    protected function storeAccessHash(Request $request): string
    {
        $locations = $this->locations($request);
        $caps = $this->caps($request);

        return $locations === null && $caps === [] ? '' : substr(sha1(json_encode([$locations, $caps])), 0, 8);
    }

    /**
     * Requested locations (filter[warehouse]) limited to the allowed ones; null = no limit at all.
     *
     * @return list<string>|null
     */
    protected function effectiveLocations(Request $request, ?array $requested): ?array
    {
        $allowed = $this->locations($request);
        if ($allowed === null) {
            return $requested;
        }

        return $requested === null ? $allowed : (array_values(array_intersect($requested, $allowed)) ?: ['__none__']);
    }

    /** Products from this year on only (v2); null = every year (v1). */
    protected function minYear(): ?int
    {
        return null;
    }

    /** The year limit as a filter for the query engine. */
    protected function yearFilter(): array
    {
        return $this->minYear() === null ? [] : ['year' => ['gte' => $this->minYear()]];
    }

    /** Is this packed product row within the year limit? (year = ITSCAT) */
    protected function yearAllowed(?array $row): bool
    {
        if ($row === null || $this->minYear() === null) {
            return $row !== null;
        }
        $year = $row[$this->feed->columns()['ITSCAT'] ?? -1] ?? null;

        return is_numeric($year) && (float) $year >= $this->minYear();
    }

    /** API_OUTPUT=raw: rows exactly as in the JSON files. */
    protected function raw(): bool
    {
        return config('api.output') === 'raw';
    }

    /** `fields=ITCODE,ITDESC` keeps only those JSON keys (exact names) of a raw row. */
    protected function pickRaw(Request $request, array $row): array
    {
        $wanted = array_filter(array_map('trim', explode(',', (string) $request->query('fields'))));

        return $wanted ? array_intersect_key($row, array_flip($wanted)) : $row;
    }

    /** `fields=a,b,c` subset of the visible list (hidden names silently dropped). */
    protected function requestedFields(Request $request, FieldSet $visible): FieldSet
    {
        $wanted = array_filter(array_map('trim', explode(',', (string) $request->query('fields'))));

        return $visible->only($wanted ?: null);
    }

    /**
     * JSON with ETag = snapshot hash + caller's field list + query (PLAN §6.3 "Caching").
     * Answers 304 Not Modified when nothing changed.
     */
    protected function respond(Request $request, array $payload, ?FieldSet $fields = null, int $rows = 0): Response
    {
        $request->attributes->set('snapshot_hash', $this->feed->hash());
        $request->attributes->set('rows_returned', $rows);
        if ($fields) {
            $request->attributes->set('fields_returned', $fields->keys());
        }

        $etag = '"'.substr(sha1(implode('|', [
            $this->feed->hash(),
            $fields?->hash(),
            $this->company($request)->id ?? '',
            $this->storeAccessHash($request),
            $request->path(),
            http_build_query($request->query()),
            config('api.contract_version'),
        ])), 0, 32).'"';

        $headers = ['ETag' => $etag, 'Cache-Control' => 'private, must-revalidate'];
        if (trim((string) $request->header('If-None-Match')) === $etag) {
            $request->attributes->set('rows_returned', 0);

            return response('', 304, $headers);
        }

        return new JsonResponse($payload, 200, $headers, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION);
    }

    protected function perPage(Request $request): int
    {
        return max(1, min((int) config('api.per_page_max'), (int) $request->query('per_page', config('api.per_page_default'))));
    }

    protected function page(Request $request): int
    {
        return max(1, (int) $request->query('page', 1));
    }

    protected function links(Request $request, int $page, int $perPage, int $total): array
    {
        $last = max(1, (int) ceil($total / $perPage));
        $url = fn (int $p) => $request->fullUrlWithQuery(['page' => $p]);

        return [
            'first' => $url(1),
            'last' => $url($last),
            'prev' => $page > 1 ? $url(min($page - 1, $last)) : null,
            'next' => $page < $last ? $url($page + 1) : null,
        ];
    }

    protected function filterInput(Request $request): array
    {
        $f = $request->query('filter', []);

        return is_array($f) ? $f : [];
    }
}
