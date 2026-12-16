<?php

namespace App\Http\Controllers\Api\V1;

use App\Exceptions\ApiException;
use App\Models\ApiRequestLog;
use App\Support\Changelog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

/**
 * @group Account
 */
class AccountController extends ApiController
{
    /**
     * Account info
     *
     * Your company, the API version, and the field names you can filter and sort on (`key`).
     */
    public function me(Request $request): Response
    {
        $c = $this->company($request);
        $fields = $this->fields($request);

        return new JsonResponse(['data' => [
            'company' => ['code' => $c->company_code, 'name' => $c->company_name],
            'api_key_prefix' => $c->api_key_prefix,
            'ip_restriction' => $c->ip_restriction,
            'valid_until' => $c->valid_until?->toDateString(),
            'api_version' => config('api.contract_version'),
            'fields' => collect($fields->fields)->map(fn ($f, $k) => [
                'key' => $k, 'label' => $f['label'], 'type' => $f['type'], 'group' => $f['group'], 'description' => $f['description'],
            ])->values(),
        ]], 200, [], JSON_UNESCAPED_SLASHES);
    }

    /**
     * Your usage
     *
     * Your own call statistics per day and endpoint.
     *
     * @queryParam from date Start date (YYYY-MM-DD). Defaults to 30 days ago. Example: 2026-11-01
     * @queryParam to date End date (YYYY-MM-DD). Defaults to today. Example: 2026-11-13
     */
    public function usage(Request $request): Response
    {
        try {
            $from = Carbon::parse($request->query('from', now()->subDays(29)->toDateString()))->startOfDay();
            $to = Carbon::parse($request->query('to', now()->toDateString()))->endOfDay();
        } catch (\Throwable) {
            throw ApiException::invalidFilter('from/to must be dates (YYYY-MM-DD).');
        }
        if ($from->gt($to) || $from->diffInDays($to) > 366) {
            throw ApiException::invalidFilter('Use a range of at most 366 days with from <= to.');
        }

        $rows = ApiRequestLog::query()
            ->where('company_id', $this->company($request)->id)
            ->whereBetween('created_at', [$from, $to])
            ->groupBy(DB::raw('DATE(created_at)'), 'endpoint')
            ->orderBy(DB::raw('DATE(created_at)'))
            ->get([
                DB::raw('DATE(created_at) as date'), 'endpoint',
                DB::raw('COUNT(*) as calls'),
                DB::raw('SUM(CASE WHEN status_code >= 400 THEN 1 ELSE 0 END) as errors'),
                DB::raw('ROUND(AVG(response_time_ms)) as avg_ms'),
                DB::raw('SUM(rows_returned) as rows_returned'),
            ]);

        return new JsonResponse([
            'data' => $rows->map(fn ($r) => [
                'date' => (string) $r->date, 'endpoint' => $r->endpoint, 'calls' => (int) $r->calls,
                'errors' => (int) $r->errors, 'avg_ms' => (int) $r->avg_ms, 'rows_returned' => (int) $r->rows_returned,
            ]),
            'meta' => [
                'from' => $from->toDateString(), 'to' => $to->toDateString(),
                'total_calls' => (int) $rows->sum('calls'), 'total_errors' => (int) $rows->sum('errors'),
            ],
        ]);
    }

    /**
     * Feed status
     *
     * When the feed was last updated and how many items it holds. The feed updates about every 30 minutes.
     */
    public function feedStatus(Request $request): Response
    {
        $this->feed->ensureAvailable();
        $m = $this->feed->meta();
        $locations = $this->locations($request); // only the account's stock locations

        return $this->respond($request, ['data' => [
            'feed_updated_at' => $m['built_at'] ?? null,
            'products' => $m['product_rows'] ?? 0,
            'products_in_stock' => $m['in_stock_products'] ?? 0,
            'stock_rows' => $m['stock_rows'] ?? 0,
            'warehouses' => array_values(array_filter((array) ($m['warehouses'] ?? []), fn ($w) => $locations === null || in_array((string) $w, $locations, true))),
            'update_frequency_minutes' => 30,
        ]]);
    }

    /**
     * API changelog
     *
     * Customer-facing API changes (Keep a Changelog format), newest first.
     */
    public function changelog(): JsonResponse
    {
        return new JsonResponse(['data' => Changelog::api(), 'meta' => ['api_version' => config('api.contract_version')]]);
    }
}
