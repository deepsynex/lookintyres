<?php

namespace App\Http\Controllers;

use App\Exceptions\ApiException;
use App\Feed\FeedRepository;
use App\Feed\FieldSet;
use App\Feed\ProductQuery;
use App\Feed\Transformer;
use App\Models\ApiField;
use App\Models\CompanyUser;
use App\Reports\UsageReport;
use App\Support\Settings;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

/**
 * Public landing page at "/" (Klever branding only, PLAN §15).
 *
 * Only REAL data is shown — no sample products, fake numbers or example IPs:
 *  - everyone: feed facts (freshness, rounded counts, warehouses, most common brands / size,
 *    the field list a standard account receives)
 *  - a logged-in portal user: their own company's live data (usage, key prefix, IP list) and a
 *    real product rendered with exactly the fields their account receives.
 */
class LandingController extends Controller
{
    public function __invoke(FeedRepository $feed): View
    {
        $meta = $feed->meta();
        $round = fn (int $n, int $to) => $n >= $to ? (int) (floor($n / $to) * $to) : $n;
        $facets = $feed->available() ? $feed->facets() : [];

        return view('landing', [
            'stats' => [
                'products' => $round((int) ($meta['product_rows'] ?? 0), 1000),
                'inStock' => $round((int) ($meta['in_stock_products'] ?? 0), 100),
                'warehouses' => count($meta['warehouses'] ?? []),
            ],
            'updatedAt' => isset($meta['built_at']) ? Carbon::parse($meta['built_at']) : null,
            'apiVersion' => config('api.contract_version'),
            'baseUrl' => rtrim(url('/api/v1'), '/'),
            'supportEmail' => Settings::get('support_email'),
            'feedFacts' => $this->feedFacts($facets),
            'standardFields' => ApiField::query()->where('is_active', true)->where('is_default', true)->where('is_sensitive', false)
                ->orderBy('sort_order')->get(['api_key', 'type', 'group'])->all(),
            'account' => $this->account($feed),
        ]);
    }

    /** Warehouses (share of stock rows), most common brands and most common size, from the snapshot. */
    private function feedFacts(array $facets): array
    {
        $brands = $facets['ITBRND'] ?? [];
        arsort($brands);
        $sizes = $facets['ITCATE'] ?? [];
        arsort($sizes);
        $topSize = null;
        foreach (array_keys($sizes) as $code) {
            if (preg_match('/^(\d{3})(\d{2})(\d{2})$/', (string) $code, $m)) {
                $topSize = "{$m[1]}/{$m[2]}R{$m[3]}";
                break;
            }
        }
        $wh = $facets['_warehouse'] ?? [];
        $max = max([1, ...array_values($wh)]);

        return [
            'brands' => array_slice(array_map('strval', array_keys($brands)), 0, 2),
            'brandCount' => count($brands),
            'topSize' => $topSize,
            'warehouses' => collect($wh)->map(fn ($n, $code) => ['code' => (string) $code, 'pct' => max(8, (int) round(100 * $n / $max))])->values()->all(),
        ];
    }

    /** The logged-in portal user's own live data, or null for visitors. */
    private function account(FeedRepository $feed): ?array
    {
        $user = auth('company')->user();
        $company = $user instanceof CompanyUser ? $user->company : null;
        if (! $company || ! $user->is_active || ! $company->is_active || $company->trashed()) {
            return null;
        }

        $report = fn (int $days) => new UsageReport(['company_id' => $company->id, 'from' => now()->subDays($days - 1)->toDateString(), 'to' => now()->toDateString()]);
        $totals30 = $report(30)->totals();
        $perDay = array_column($report(12)->perDay(), 'calls');
        $peak = max([1, ...$perDay]);

        $fields = FieldSet::forCompany($company);
        $product = null;
        if ($feed->available() && ! $fields->isEmpty()) {
            $query = new ProductQuery($fields, $feed->columns());
            try {
                $query->filter($fields->has('total_stock') ? ['in_stock' => '1'] : []);
            } catch (ApiException) {
                // stock not visible for this account: any product will do
            }
            $row = array_values(array_slice($query->run($feed->products()), 0, 1))[0] ?? null;
            if ($row) {
                $product = (new Transformer($fields->without('stocks'), $feed->columns()))->product($row);
            }
        }

        return [
            'name' => $user->name,
            'company' => $company->company_name,
            'isOwner' => $user->isOwner(),
            'keyPrefix' => $company->api_key_prefix,
            'ipRestriction' => (bool) $company->ip_restriction,
            'ips' => $company->allowedIpList(),
            'lastCall' => $company->api_key_last_used_at,
            'callsToday' => $report(1)->raw()->count(),
            'calls30' => $totals30['calls'],
            'errorRate' => $totals30['error_rate'],
            'perDay' => array_map(fn ($n) => ['n' => $n, 'pct' => max(4, (int) round(100 * $n / $peak))], $perDay),
            'fieldCount' => count($fields->fields),
            'product' => $product,
        ];
    }
}
