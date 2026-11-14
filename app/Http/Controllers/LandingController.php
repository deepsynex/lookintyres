<?php

namespace App\Http\Controllers;

use App\Feed\FeedRepository;
use App\Support\Settings;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

/** Public landing page at "/" (Klever branding only, PLAN §15). */
class LandingController extends Controller
{
    public function __invoke(FeedRepository $feed): View
    {
        $meta = $feed->meta();
        // Marketing-friendly, rounded down: never exact business figures on a public page.
        $round = fn (int $n, int $to) => $n >= $to ? (int) (floor($n / $to) * $to) : $n;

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
        ]);
    }
}
