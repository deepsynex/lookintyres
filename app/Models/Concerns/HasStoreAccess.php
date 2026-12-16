<?php

namespace App\Models\Concerns;

use App\Feed\FeedRepository;
use App\Models\CompanyUser;
use App\Models\Location;

/**
 * A company's Shop settings (Company → Edit → Shop), the same for all its portal users: the stores
 * they see (allowed_locations; none ticked = all), the max qty per store (store_max_qty; empty =
 * 100) and the product price shown (price_field; default SPRICE1). The API follows the stores and the
 * max qty too (ApiController::locations / caps); the price is a portal setting only.
 */
trait HasStoreAccess
{
    /**
     * Stock locations (STKLOC) seen in the portal; null (nothing ticked) = every location.
     *
     * @return list<string>|null
     */
    public function locationList(): ?array
    {
        $own = array_values(array_unique(array_filter(array_map('strval', (array) $this->allowed_locations), fn ($l) => $l !== '')));
        $off = Location::disabledCodes(); // stores switched off in Admin → Settings → Locations
        if ($off === []) {
            return $own === [] ? null : $own;
        }
        if ($own === []) {
            // "all stores" = every store in the feed except the disabled ones
            $own = array_map('strval', array_keys(app(FeedRepository::class)->available() ? (app(FeedRepository::class)->facets()['_warehouse'] ?? []) : []));
        }
        $list = array_values(array_diff($own, $off));

        return $list === [] ? ['__none__'] : $list; // every store disabled: nothing (a code no stock has)
    }

    /** The product price shown and ordered at (SPRICE1 unless the admin chose another). */
    public function priceField(): string
    {
        $field = strtoupper((string) $this->price_field);

        return isset(CompanyUser::PRICE_FIELDS[$field]) ? $field : CompanyUser::DEFAULT_PRICE_FIELD;
    }

    /** Most of an item seen / orderable from one store. */
    public function storeMax(string $store): int
    {
        $max = ((array) $this->store_max_qty)[$store] ?? null;

        return is_numeric($max) && (int) $max > 0 ? (int) $max : CompanyUser::DEFAULT_STORE_MAX;
    }

    /**
     * The max qty per store, for the API: a store's quantity is never shown above it. The same
     * rule as the Shop (storeMax): the typed max qty, and 100 for every store with an empty box
     * (the "*" entry).
     *
     * @return array<string, int> e.g. ["001" => 40, "*" => 100]
     */
    public function storeCaps(): array
    {
        $caps = [];
        foreach ((array) $this->store_max_qty as $store => $max) {
            if (is_numeric($max) && (int) $max > 0) {
                $caps[(string) $store] = (int) $max;
            }
        }
        ksort($caps);
        $caps['*'] = CompanyUser::DEFAULT_STORE_MAX; // every other store

        return $caps;
    }

    /**
     * Form value: per store whether it is ticked and its max qty,
     * e.g. ["001" => ["on" => true, "max" => 100], "004" => ["on" => false, "max" => null]].
     *
     * @return array<string, array{on: bool, max: ?int}>
     */
    public function getStoreAccessAttribute(): array
    {
        $on = array_map('strval', (array) $this->allowed_locations);
        $max = (array) $this->store_max_qty;
        $out = [];
        foreach (array_unique(array_merge($on, array_map('strval', array_keys($max)))) as $store) {
            $out[$store] = ['on' => in_array($store, $on, true), 'max' => isset($max[$store]) ? (int) $max[$store] : null];
        }

        return $out;
    }

    /** Saves the form value into allowed_locations (ticked stores) and store_max_qty (filled boxes). */
    public function setStoreAccessAttribute(mixed $value): void
    {
        $on = [];
        $max = [];
        foreach ((array) $value as $store => $row) {
            $store = (string) $store;
            if (! empty($row['on'])) {
                $on[] = $store;
            }
            if (isset($row['max']) && is_numeric($row['max']) && (int) $row['max'] > 0) {
                $max[$store] = (int) $row['max'];
            }
        }
        ksort($max, SORT_NATURAL);
        $this->allowed_locations = $on ?: null;
        $this->store_max_qty = $max ?: null;
    }
}
