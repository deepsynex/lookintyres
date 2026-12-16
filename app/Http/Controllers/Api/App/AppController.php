<?php

namespace App\Http\Controllers\Api\App;

use App\Exceptions\ApiException;
use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\CompanyUser;
use App\Portal\Pages\ProductBrowser;
use App\Support\ShopCatalog;
use Illuminate\Http\JsonResponse;

/**
 * Base of the mobile app API (/api/app/v1): the same data and rules as the customer portal on the
 * web, as JSON. Every answer is {"data": ...} (lists add "meta"); errors use the API's one format
 * {"error":{"code","message","request_id"}}.
 */
abstract class AppController extends Controller
{
    protected function user(): CompanyUser
    {
        $user = auth('company')->user();
        if (! $user instanceof CompanyUser) {
            throw new ApiException('UNAUTHENTICATED', 'Sign in first.', 401);
        }

        return $user;
    }

    protected function company(): Company
    {
        return $this->user()->company;
    }

    protected function catalog(): ShopCatalog
    {
        return ShopCatalog::for($this->user());
    }

    protected function ok(mixed $data, array $meta = [], int $status = 200): JsonResponse
    {
        return new JsonResponse(['data' => $data] + ($meta ? ['meta' => $meta] : []), $status, [], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    /** "AED 1,250" / "AED 99.50"; zero and empty amounts as "AED 0". */
    protected static function money(float|int|string|null $amount): string
    {
        return ProductBrowser::price($amount) ?? config('api.currency', 'AED').' 0';
    }

    /** @return array{current_page: int, per_page: int, total: int, last_page: int} */
    protected static function pageMeta(int $page, int $perPage, int $total): array
    {
        return ['current_page' => $page, 'per_page' => $perPage, 'total' => $total, 'last_page' => max(1, (int) ceil($total / $perPage))];
    }
}
