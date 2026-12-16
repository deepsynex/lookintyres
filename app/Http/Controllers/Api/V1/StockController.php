<?php

namespace App\Http\Controllers\Api\V1;

use App\Exceptions\ApiException;
use App\Feed\FeedRepository;
use App\Feed\FieldSet;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * @group Stock
 *
 * Stock rows exactly as in the stock JSON file (all keys, original names and values). Includes items that have no product (we send what is in the feed).
 * Negative quantities are sent as they are. Only your account's stock locations are listed, and a location's quantity is never above
 * the maximum quantity set for your account at that location.
 */
class StockController extends ApiController
{
    /**
     * List stock rows
     *
     * @queryParam filter[item_code] string One or more item codes. Example: 00001,00002
     * @queryParam filter[warehouse] string One or more warehouses (001–007). Example: 002
     * @queryParam filter[quantity][gte] number Minimum quantity. Example: 1
     * @queryParam filter[quantity][lte] number Maximum quantity. Example: 100
     * @queryParam page integer Page number. Example: 1
     * @queryParam per_page integer Rows per page, max 500. Example: 100
     */
    public function index(Request $request): Response
    {
        $this->feed->ensureAvailable();
        $this->requireStock($this->fields($request));
        $f = $this->filterInput($request);

        $codes = isset($f['item_code']) ? $this->list($f['item_code']) : null;
        $wh = $this->effectiveLocations($request, isset($f['warehouse']) ? $this->list($f['warehouse']) : null);
        $qty = is_array($f['quantity'] ?? null) ? $f['quantity'] : (isset($f['quantity']) ? ['eq' => $f['quantity']] : []);
        foreach ($qty as $op => $v) {
            if (! in_array($op, ['eq', 'gt', 'gte', 'lt', 'lte'], true) || ! is_numeric($v)) {
                throw ApiException::invalidFilter("filter[quantity][$op] must be a number; operators: eq, gt, gte, lt, lte.");
            }
        }
        $unknown = array_diff(array_keys($f), ['item_code', 'warehouse', 'quantity']);
        if ($unknown) {
            throw ApiException::invalidFilter('Unknown stock filter: '.implode(', ', $unknown).'. Use item_code, warehouse, quantity.');
        }
        $request->attributes->set('filters_used', $f ?: null);

        $caps = $this->caps($request);
        $rows = array_filter($this->feed->stock(), function ($r) use ($codes, $wh, $qty, $caps) {
            if ($this->minYear() !== null && ! $this->yearAllowed($this->feed->product((string) $r[FeedRepository::S_CODE]))) {
                return false; // older product (or no product) for this API version
            }
            if ($codes !== null && ! in_array($r[FeedRepository::S_CODE], $codes, true)) {
                return false;
            }
            if ($wh !== null && ! in_array($r[FeedRepository::S_WAREHOUSE], $wh, true)) {
                return false;
            }
            $q = self::qty($r, $caps); // the quantity filters test what the caller is shown
            foreach ($qty as $op => $v) {
                if ($q === null) {
                    return false;
                }
                $ok = match ($op) {
                    'eq' => $q == $v, 'gt' => $q > $v, 'gte' => $q >= $v, 'lt' => $q < $v, 'lte' => $q <= $v,
                };
                if (! $ok) {
                    return false;
                }
            }

            return true;
        });

        $perPage = $this->perPage($request);
        $page = $this->page($request);
        $total = count($rows);
        $slice = array_slice($rows, ($page - 1) * $perPage, $perPage);

        return $this->respond($request, [
            'data' => array_values(array_map(fn ($r) => $this->raw() ? $this->pickRaw($request, self::rawRow($r, $caps)) : self::row($r, $caps), $slice)),
            'meta' => [
                'page' => $page,
                'per_page' => $perPage,
                'total' => $total,
                'last_page' => max(1, (int) ceil($total / $perPage)),
                'feed_updated_at' => $this->feed->updatedAt(),
            ],
            'links' => $this->links($request, $page, $perPage, $total),
        ], null, count($slice));
    }

    /**
     * Stock for one item
     *
     * @urlParam item_code string required The item code. Example: 00001
     */
    public function show(Request $request, string $itemCode): Response
    {
        $this->feed->ensureAvailable();
        $this->requireStock($this->fields($request));

        $stocks = [];
        $raw = [];
        $locations = $this->locations($request);
        $caps = $this->caps($request);
        foreach ($this->feed->stock() as $r) {
            if ($r[FeedRepository::S_CODE] === $itemCode && ($locations === null || in_array($r[FeedRepository::S_WAREHOUSE], $locations, true))
                && ($this->minYear() === null || $this->yearAllowed($this->feed->product($itemCode)))) {
                $stocks[] = ['warehouse' => $r[FeedRepository::S_WAREHOUSE], 'quantity' => self::qty($r, $caps)];
                $raw[] = $this->pickRaw($request, self::rawRow($r, $caps));
            }
        }
        if ($this->raw() && $raw) {
            // every stock row of this item exactly as in the stock file
            return $this->respond($request, ['data' => $raw, 'meta' => ['feed_updated_at' => $this->feed->updatedAt()]], null, count($raw));
        }
        if (! $stocks) {
            throw new ApiException('NOT_FOUND', "No stock rows for item '$itemCode'.", 404);
        }
        usort($stocks, fn ($a, $b) => strcmp($a['warehouse'], $b['warehouse']));
        $total = array_sum(array_map(fn ($s) => $s['quantity'] ?? 0, $stocks));

        return $this->respond($request, [
            'data' => [
                'item_code' => $itemCode,
                'total_stock' => $total,
                'in_catalogue' => $this->feed->product($itemCode) !== null,
                'stocks' => $stocks,
            ],
            'meta' => ['feed_updated_at' => $this->feed->updatedAt()],
        ], null, count($stocks));
    }

    private static function row(array $r, array $caps = []): array
    {
        return ['item_code' => $r[FeedRepository::S_CODE], 'warehouse' => $r[FeedRepository::S_WAREHOUSE], 'quantity' => self::qty($r, $caps), 'in_catalogue' => ! $r[FeedRepository::S_ORPHAN]];
    }

    /** The row's quantity, at most the company's max qty for that store. */
    private static function qty(array $r, array $caps): int|float|null
    {
        $q = $r[FeedRepository::S_QTY];

        return is_int($q) || is_float($q) ? FeedRepository::capped($q, (string) $r[FeedRepository::S_WAREHOUSE], $caps) : $q;
    }

    /** The row as in the stock file, with STOCK at most the company's max qty for that store. */
    private static function rawRow(array $r, array $caps): array
    {
        $raw = FeedRepository::rawStock($r);
        if ($caps !== [] && array_key_exists('STOCK', $raw) && self::qty($r, $caps) !== $r[FeedRepository::S_QTY]) {
            $raw['STOCK'] = self::qty($r, $caps);
        }

        return $raw;
    }

    private function requireStock(FieldSet $fields): void
    {
        if (! $fields->has('total_stock') && ! $fields->has('stocks')) {
            throw new ApiException('FIELD_NOT_ALLOWED', 'Stock data is not available for your account.', 403);
        }
    }

    private function list(mixed $v): array
    {
        return array_values(array_filter(array_map('trim', is_array($v) ? $v : explode(',', (string) $v)), 'strlen'));
    }
}
