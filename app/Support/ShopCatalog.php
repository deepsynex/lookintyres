<?php

namespace App\Support;

use App\Feed\FeedRepository;
use App\Feed\FieldSet;
use App\Feed\ProductQuery;
use App\Feed\ShopFeed;
use App\Feed\SizeSearch;
use App\Models\Brand;
use App\Models\CartItem;
use App\Models\Company;
use App\Models\CompanyUser;
use App\Models\Location;
use App\Portal\Pages\ProductBrowser;

/**
 * The customer Shop as data, for the mobile app API (/api/app/v1): the same products, prices, stock
 * and filters a portal user sees on the web Shop (App\Portal\Pages\ProductBrowser), without the
 * Livewire table. Rules kept the same:
 *  - only products with stock at the company's stores; brands switched off in the admin are hidden;
 *  - the price is the company's price field (default SPRICE1);
 *  - stock is per store, each store capped by the company's max qty, less what open orders and
 *    carts hold (the user's own cart too: 40 max, 39 in my cart = 1 left);
 *  - columns hidden for the company (Field access → Customer) come back as null.
 */
final class ShopCatalog
{
    public const PER_PAGE_DEFAULT = 20;

    public const PER_PAGE_MAX = 100;

    /** sort value in the API => label */
    public const SORTS = [
        'code' => 'Code', 'name' => 'Description', 'size' => 'Size', 'price' => 'Unit Price', 'origin' => 'Origin',
        'brand' => 'Brand', 'year' => 'Year', 'offer' => 'Offer', 'stock' => 'Stock',
    ];

    private FeedRepository $feed;

    /** @var array<string, array<string, array{stores: array<string, array{qty: int, more: bool}>, total: int, more: bool}>> visible stock per item, by store list */
    private array $visible = [];

    public function __construct(private readonly Company $company, private readonly ?CompanyUser $user)
    {
        $this->feed = ShopFeed::repo();
    }

    public static function for(CompanyUser $user): self
    {
        return new self($user->company, $user);
    }

    /** The user's stores narrowed to the one picked in the Location filter; null = every store. */
    private function allowed(?string $picked = null): ?array
    {
        $list = $this->user?->locationList();
        if (! filled($picked)) {
            return $list;
        }

        return $list === null || in_array((string) $picked, $list, true) ? [(string) $picked] : ['__none__'];
    }

    /** Is a Shop column shown to this company? (Company → Field access → Customer) */
    public function shows(string $column): bool
    {
        $shown = $this->company->shopColumnKeys();

        return $shown === null || in_array($column, $shown, true);
    }

    /**
     * Stock of every item as this user sees it at the given stores (one pass over the stock rows).
     * $viewer: ReservedStock::ALL_CARTS = the user's own cart is taken off too (the Shop);
     * null = only other customers' carts (the cart page).
     *
     * @param  list<string>|null  $codes  only these items; null = all
     * @return array<string, array{stores: array<string, array{qty: int, more: bool}>, total: int, more: bool}>
     */
    public function visible(?array $allowed, ?int $viewer = ReservedStock::ALL_CARTS, ?array $codes = null): array
    {
        $wanted = $codes === null ? null : array_flip($codes);
        $perStore = [];
        foreach ($this->feed->stock() as $r) {
            $code = (string) $r[FeedRepository::S_CODE];
            $store = (string) $r[FeedRepository::S_WAREHOUSE];
            if ($store !== '' && ($wanted === null || isset($wanted[$code]))) {
                $perStore[$code][$store] = ($perStore[$code][$store] ?? 0) + (int) ($r[FeedRepository::S_QTY] ?? 0);
            }
        }
        $held = ReservedStock::heldAll($perStore, $viewer);
        $keep = $allowed === null ? null : array_flip($allowed);
        $out = [];
        foreach ($perStore as $code => $stores) {
            $stores = $keep === null ? $stores : array_intersect_key($stores, $keep);
            ksort($stores, SORT_NATURAL);
            $out[(string) $code] = VisibleStock::forStores($stores, $this->user, $held[$code] ?? []);
        }

        return $out;
    }

    /** visible() for the whole Shop, remembered per store list for this request. */
    private function shopStock(?array $allowed): array
    {
        return $this->visible[json_encode($allowed)] ??= $this->visible($allowed);
    }

    /**
     * Stock of the cart's items (other customers' carts and open orders taken off, not this
     * company's own cart); an item of a brand switched off in the admin has none.
     *
     * @param  list<string>  $codes
     */
    public function cartStock(array $codes): array
    {
        $codes = array_values(array_filter(array_map('strval', $codes), fn (string $c) => ! Brand::isDisabled($this->raw($c)['ITBRND'] ?? null)));

        return $codes === [] ? [] : $this->visible($this->allowed(), null, $codes);
    }

    /** The item exactly as in the product file, or null when it is not in the feed. */
    public function raw(string $code): ?array
    {
        $row = $this->feed->available() ? $this->feed->product($code) : null;

        return $row ? $this->feed->rawProduct($row) : null;
    }

    /**
     * The Shop list.
     *
     * @param  array{keyword?: ?string, brand?: ?string, year?: ?string, origin?: ?string, location?: ?string, offer?: ?string, sort?: ?string, page?: int, per_page?: int}  $in
     * @return array{items: list<array<string, mixed>>, total: int, page: int, per_page: int}
     */
    public function products(array $in): array
    {
        $page = max(1, (int) ($in['page'] ?? 1));
        $perPage = min(self::PER_PAGE_MAX, max(1, (int) ($in['per_page'] ?? self::PER_PAGE_DEFAULT)));
        if (! $this->feed->available()) {
            return ['items' => [], 'total' => 0, 'page' => $page, 'per_page' => $perPage];
        }

        $allowed = $this->allowed($in['location'] ?? null);
        $f = ['in_stock' => '1']; // dealers only see what they can order
        if ($allowed) {
            $f['warehouse'] = implode(',', $allowed);
        }
        foreach (['brand' => 'ITBRND', 'origin' => 'ITORIGIN', 'year' => 'ITSCAT'] as $name => $column) {
            if (filled($in[$name] ?? null) && $this->shows($column)) {
                $f[$name] = (string) $in[$name];
            }
        }
        if (in_array($in['offer'] ?? null, ['with', 'without'], true) && $this->shows('OFFER')) {
            $f['offer'] = ['empty' => $in['offer'] === 'with' ? 'false' : 'true'];
        }
        // a tyre size typed any way (205/55R16, 205 55 16, 2055516 ...) matches that exact size
        $search = trim((string) ($in['keyword'] ?? ''));
        if ($search !== '') {
            [$size, $rest] = SizeSearch::split($search);
            if ($size !== null) {
                $f['size'] = $size;
                $search = $rest;
            }
        }

        $rows = (new ProductQuery(FieldSet::all(includeSensitive: false), $this->feed->columns()))
            ->filter($f)->search($search !== '' ? $search : null)->run($this->feed->products());

        $stock = $this->shopStock($allowed);
        $hiddenBrands = array_flip(Brand::disabledCodes());
        $soldOut = []; // all its stock is held by open orders and carts: nothing to order
        foreach (array_keys(ReservedStock::map(ReservedStock::ALL_CARTS)) as $code) {
            if (($stock[(string) $code]['total'] ?? 0) <= 0) {
                $soldOut[(string) $code] = true;
            }
        }

        $items = [];
        foreach ($rows as $code => $row) {
            $raw = $this->feed->rawProduct($row);
            if (isset($soldOut[(string) $code]) || isset($hiddenBrands[trim((string) ($raw['ITBRND'] ?? ''))])) {
                continue;
            }
            $items[(string) $code] = $raw;
        }

        $this->sort($items, (string) ($in['sort'] ?? ''), $stock);

        $total = count($items);
        $inCart = $this->inCart();
        $out = [];
        foreach (array_slice($items, ($page - 1) * $perPage, $perPage, true) as $code => $raw) {
            $out[] = $this->present($raw, $stock[(string) $code] ?? null, $inCart[(string) $code] ?? 0);
        }

        return ['items' => $out, 'total' => $total, 'page' => $page, 'per_page' => $perPage];
    }

    /** One product as in the list, or null when this user cannot see it. */
    public function product(string $code): ?array
    {
        $raw = $this->raw($code);
        if ($raw === null || Brand::isDisabled($raw['ITBRND'] ?? null)) {
            return null;
        }
        $stock = $this->shopStock($this->allowed())[$code] ?? null;
        $inCart = $this->inCart()[$code] ?? 0;
        if (($stock['total'] ?? 0) <= 0 && $inCart <= 0) {
            return null; // not on the Shop: no stock at the user's stores
        }

        return $this->present($raw, $stock, $inCart);
    }

    /**
     * "code" / "-code": sorts in place; an unknown sort keeps the feed's order. Empty values last.
     *
     * @param  array<string, array<string, mixed>>  $items
     */
    private function sort(array &$items, string $sort, array $stock): void
    {
        $desc = str_starts_with($sort, '-');
        $key = ltrim($sort, '-+');
        $value = match ($key) {
            'code' => fn (array $r) => (string) ($r['ITCODE'] ?? ''),
            'name' => fn (array $r) => Cart::lineName($r),
            'size' => function (array $r) {
                $size = ProductBrowser::size($r['ITDESC'] ?? null);

                return $size && preg_match('#(\d+)/(\d+)Z?R(\d+(?:\.\d)?)#', $size, $m) ? [(int) $m[1], (int) $m[2], (float) $m[3]] : null;
            },
            'price' => fn (array $r) => ProductBrowser::unitPrice($r, $this->user),
            'origin' => fn (array $r) => self::text($r['ITORIGIN'] ?? null),
            'brand' => fn (array $r) => Brand::label($r['ITBRND'] ?? null),
            'year' => fn (array $r) => self::text(rtrim((string) ($r['ITSCAT'] ?? ''), '.')),
            'offer' => fn (array $r) => self::text($r['OFFER'] ?? null),
            'stock' => fn (array $r) => $stock[(string) ($r['ITCODE'] ?? '')]['total'] ?? 0,
            default => null,
        };
        if ($value === null) {
            return;
        }
        $dir = $desc ? -1 : 1;
        uasort($items, function (array $a, array $b) use ($value, $dir) {
            [$x, $y] = [$value($a), $value($b)];
            if ($x === null || $y === null) {
                return ($x === null) <=> ($y === null);
            }

            return $dir * (is_string($x) && is_string($y) ? strnatcasecmp($x, $y) : $x <=> $y);
        });
    }

    private static function text(mixed $v): ?string
    {
        $v = trim((string) (is_scalar($v) ? $v : ''));

        return $v === '' ? null : $v;
    }

    /** @return array<string, int> quantity per item code in the company's cart */
    private function inCart(): array
    {
        return $this->inCart ??= CartItem::query()->where('customer_id', $this->company->id)->pluck('quantity', 'sku')
            ->map(fn ($q) => (int) $q)->all();
    }

    private ?array $inCart = null;

    /**
     * One product for the app.
     *
     * @param  array{stores: array<string, array{qty: int, more: bool}>, total: int, more: bool}|null  $stock
     * @return array<string, mixed>
     */
    public function present(array $raw, ?array $stock, int $inCart = 0): array
    {
        $price = ProductBrowser::unitPrice($raw, $this->user);
        $total = (int) ($stock['total'] ?? 0); // also the most that can still be added to the cart
        $stores = [];
        foreach ($stock['stores'] ?? [] as $store => $s) {
            if ($s['qty'] > 0) {
                $stores[] = ['code' => (string) $store, 'name' => Location::nameFor((string) $store), 'quantity' => (int) $s['qty']];
            }
        }
        $extra = [];
        foreach ($this->company->shopExtraKeys() as $key) {
            $extra[$key] = FeedRepository::jsonCell($raw[$key] ?? null);
        }
        $showStock = $this->shows('stock');

        return [
            'code' => (string) ($raw['ITCODE'] ?? ''),
            'name' => $this->shows('ITDESC') ? Cart::lineName($raw) : null,
            'description' => $this->shows('ITDESC') ? self::text($raw['ITDESC'] ?? null) : null,
            'size' => $this->shows('size') ? ProductBrowser::size($raw['ITDESC'] ?? null) : null,
            'brand_code' => $this->shows('ITBRND') ? self::text($raw['ITBRND'] ?? null) : null,
            'brand' => $this->shows('ITBRND') ? Brand::label($raw['ITBRND'] ?? null) : null,
            'origin' => $this->shows('ITORIGIN') ? self::text($raw['ITORIGIN'] ?? null) : null,
            'year' => $this->shows('ITSCAT') ? self::text(rtrim((string) ($raw['ITSCAT'] ?? ''), '.')) : null,
            'offer' => $this->shows('OFFER') ? self::text($raw['OFFER'] ?? null) : null,
            'unit_price' => $this->shows('unit_price') ? $price : null,
            'unit_price_label' => $this->shows('unit_price') ? ProductBrowser::price($price) : null,
            'currency' => config('api.currency', 'AED'),
            'tax_percent' => (float) ($raw['VATPER'] ?? 0),
            'stock' => $showStock ? $total : null,
            'stores' => $showStock ? $stores : [],
            'in_cart' => $inCart,
            'can_order' => $price !== null && $total > 0,
            'max_quantity' => $total,
            'default_quantity' => max(1, min(ProductBrowser::DEFAULT_QTY, ProductBrowser::QTY_LIST_LIMIT, $total)),
            'extra' => (object) $extra,
        ];
    }

    /**
     * The filter lists of the Shop: only values of products this user can see. A filter whose
     * column is hidden for the company is left out (null).
     *
     * @return array<string, mixed>
     */
    public function filters(): array
    {
        $values = ['ITBRND' => [], 'ITSCAT' => [], 'ITORIGIN' => []];
        $allowed = $this->allowed();
        if ($this->feed->available()) {
            foreach ($this->shopStock($allowed) as $code => $stock) {
                $raw = $stock['total'] > 0 ? $this->raw((string) $code) : null;
                if ($raw === null || Brand::isDisabled($raw['ITBRND'] ?? null)) {
                    continue;
                }
                foreach (['ITBRND', 'ITORIGIN'] as $k) {
                    if (($v = trim((string) ($raw[$k] ?? ''))) !== '') {
                        $values[$k][$v] = $v;
                    }
                }
                $year = rtrim(trim((string) ($raw['ITSCAT'] ?? '')), '.');
                if (ctype_digit($year)) {
                    $values['ITSCAT'][$year] = $year;
                }
            }
        }
        uksort($values['ITBRND'], 'strnatcasecmp');
        uksort($values['ITORIGIN'], 'strnatcasecmp');
        krsort($values['ITSCAT'], SORT_NUMERIC);

        // one brand option per full name: codes sharing a name (CL and CON = CONTINENTAL) become "CL,CON"
        $byName = [];
        foreach ($values['ITBRND'] as $code) {
            $byName[mb_strtoupper((string) Brand::label($code))][] = $code;
        }
        $brands = [];
        foreach ($byName as $codes) {
            $brands[implode(',', $codes)] = (string) Brand::label($codes[0]);
        }
        natcasesort($brands);

        $codes = $this->user?->locationList()
            ?? array_map('strval', array_keys($this->feed->available() ? ($this->feed->facets()['_warehouse'] ?? []) : []));
        $codes = array_values(array_diff($codes, ['__none__'], Location::disabledCodes()));
        natsort($codes);

        $options = fn (array $map) => array_map(fn ($value, $label) => ['value' => (string) $value, 'label' => (string) $label], array_keys($map), array_values($map));

        return [
            'brands' => $this->shows('ITBRND') ? $options($brands) : null,
            'years' => $this->shows('ITSCAT') ? $options($values['ITSCAT']) : null,
            'origins' => $this->shows('ITORIGIN') ? $options($values['ITORIGIN']) : null,
            'offers' => $this->shows('OFFER') ? [['value' => 'with', 'label' => 'With Offer'], ['value' => 'without', 'label' => 'Without Offer']] : null,
            'locations' => array_values(array_map(fn (string $c) => ['value' => $c, 'label' => (string) (Location::nameFor($c) ?? $c)], $codes)),
            'sorts' => $options(self::SORTS),
        ];
    }
}
