<?php

namespace App\Http\Controllers\Api\V1;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * @group Filters
 */
class FilterController extends ApiController
{
    /**
     * List filter options
     *
     * **Lists the available options; it does not filter products.** Distinct values with counts for brand codes,
     * origin, sizes, offer and warehouse, plus min/max for number fields, for your dropdowns or a tyre finder.
     * Do the actual filtering on `GET /products`.
     */
    public function index(Request $request): Response
    {
        $this->feed->ensureAvailable();
        $fields = $this->fields($request);
        $facets = $this->feed->facets();

        $options = [];
        $ranges = [];
        foreach ($fields->fields as $apiKey => $f) {
            if (isset($facets[$f['json_key']])) {
                $options[$apiKey] = array_map(
                    fn ($value, $count) => ['value' => (string) $value, 'count' => $count],
                    array_keys($facets[$f['json_key']]),
                    $facets[$f['json_key']],
                );
            }
            if ($f['type'] === 'number' && isset($facets['_ranges'][$f['json_key']])) {
                $ranges[$apiKey] = $facets['_ranges'][$f['json_key']];
            }
        }
        if ($fields->has('total_stock') || $fields->has('stocks')) {
            $locations = $this->locations($request);
            $wh = array_filter($facets['_warehouse'] ?? [], fn ($n, $code) => $locations === null || in_array((string) $code, $locations, true), ARRAY_FILTER_USE_BOTH);
            $options['warehouse'] = array_map(
                fn ($value, $count) => ['value' => (string) $value, 'count' => $count],
                array_keys($wh),
                $wh,
            );
        }

        return $this->respond($request, [
            'data' => ['options' => $options, 'ranges' => $ranges],
            'meta' => ['feed_updated_at' => $this->feed->updatedAt(), 'currency' => config('api.currency')],
        ], $fields);
    }
}
