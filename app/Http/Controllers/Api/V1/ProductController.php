<?php

namespace App\Http\Controllers\Api\V1;

use App\Exceptions\ApiException;
use App\Feed\FullDownload;
use App\Feed\ProductQuery;
use App\Feed\SnapshotStore;
use App\Feed\Transformer;
use App\Models\Product;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * @group Products
 *
 * Tyre catalogue from the item feed. Every item is returned **exactly as in the product JSON file**: all keys,
 * with their original names (`ITCODE`, `ITDESC`, `ITBRND`, `WPRICE`, …) and values.
 */
class ProductController extends ApiController
{
    /**
     * List products
     *
     * Filtered, sorted, paginated products, each exactly as in the product file. Filters use the field names below
     * (brand, price, size, …), in any combination. String fields: exact (`filter[brand]=MIC`), any-of (`filter[brand]=MIC,BR`), `[not]`, `[like]`, `[empty]`.
     * Number fields: `[gt]`, `[gte]`, `[lt]`, `[lte]`, `[between]=min,max`, `[empty]`.
     * Specials: `filter[in_stock]=1`, `filter[stock][gte]=4`, `filter[warehouse]=002,003`, `filter[size]=205/55R16`.
     *
     * @queryParam filter[brand] string Brand code(s), exactly as in the feed. Example: BR
     * @queryParam filter[year] string Year (ITSCAT): one year, or a range from-to. Also filter[year][between]=2014,2016, filter[year][gte]=2020. Example: 2014-2016
     * @queryParam filter[price][gte] number Minimum price (AED). Example: 300
     * @queryParam filter[price][lte] number Maximum price (AED). Example: 1000
     * @queryParam filter[in_stock] boolean Only items with total_stock > 0. Example: 1
     * @queryParam filter[stock] string Stock quantity (total_stock): one number, a range from-to, or filter[stock][gte]=50 / filter[stock][lte]=5. With filter[warehouse] only those warehouses are counted. Example: 10-20
     * @queryParam filter[size] string Size shortcut: matches width/ratio/diameter or the description. Example: 205/55R16
     * @queryParam filter[warehouse] string Only stock in these warehouses (total_stock recalculated). Example: 002,003
     * @queryParam search string All words must match description, code, brand or category. Example: turanza 205
     * @queryParam sort string Comma separated, `-` = descending. Example: -price,brand
     * @queryParam fields string Return only these JSON keys (exact names). Example: ITCODE,ITDESC,ITBRND,STOCK
     * @queryParam page integer Page number. Example: 1
     * @queryParam per_page integer Items per page, max 500. Example: 100
     */
    public function index(Request $request): Response
    {
        $this->feed->ensureAvailable();
        $visible = $this->fields($request);
        $caps = $this->caps($request);
        $query = (new ProductQuery($visible, $this->feed->columns(), $this->jsonKeys($request)))
            ->caps($caps)
            ->filter($this->yearFilter())
            ->filter($this->withLocations($request, $this->filterInput($request)))
            ->search($request->query('search'))
            ->sort($request->query('sort'));
        $request->attributes->set('filters_used', $query->used ?: null);

        $rows = $query->run($this->feed->products());
        $perPage = $this->perPage($request);
        $page = $this->page($request);
        [$slice, $total] = ProductQuery::paginate($rows, $page, $perPage);

        $out = $this->requestedFields($request, $visible);
        if ($this->raw()) {
            $locations = $this->locations($request);
            $data = array_values(array_map(fn ($row) => $this->pickProduct($request, $this->feed->rawProductAt($row, $locations, $caps)), $slice));
        } else {
            $includeStocks = in_array('stocks', explode(',', (string) $request->query('include')), true) && $out->has('stocks');
            $t = new Transformer($out, $this->feed->columns(), $includeStocks, $query->warehouses(), $caps);
            $data = array_values(array_map([$t, 'product'], $slice));
        }

        return $this->respond($request, [
            'data' => $data,
            'meta' => [
                'page' => $page,
                'per_page' => $perPage,
                'total' => $total,
                'last_page' => max(1, (int) ceil($total / $perPage)),
                'feed_updated_at' => $this->feed->updatedAt(),
            ],
            'links' => $this->links($request, $page, $perPage, $total),
        ], $out, count($slice));
    }

    /**
     * Get one product
     *
     * One product exactly as in the product file.
     *
     * @urlParam item_code string required The item code. Example: 00001
     */
    public function show(Request $request, string $itemCode): Response
    {
        $row = $this->feed->product($itemCode);
        $locations = $this->locations($request);
        if ($row && $locations !== null && ! isset($this->feed->codesAt($locations)[$itemCode])) {
            $row = null; // not stocked at this company's locations
        }
        if ($row && ! $this->yearAllowed($row)) {
            $row = null; // older than this API version shows
        }
        if (! $row) {
            throw new ApiException('NOT_FOUND', "Item '$itemCode' was not found in the current feed.", 404);
        }
        $out = $this->requestedFields($request, $this->fields($request));

        return $this->respond($request, [
            'data' => $this->raw() ? $this->pickProduct($request, $this->feed->rawProductAt($row, $locations, $this->caps($request))) : (new Transformer($out, $this->feed->columns(), $out->has('stocks'), $locations, $this->caps($request)))->product($row),
            'meta' => ['feed_updated_at' => $this->feed->updatedAt()],
        ], $out, 1);
    }

    /**
     * Download full catalogue
     *
     * The whole catalogue (every item exactly as in the product file) as one pre-built gzip file (`application/gzip`, JSON inside:
     * `{"data":[…],"meta":{…}}`). Same data as `/products` without paging. **Recommended way to sync everything**
     * (the feed updates about every 30 minutes). Send `If-None-Match` with the previous ETag to get `304` when unchanged.
     *
     * @response 200 scenario="application/gzip (shown decompressed)" {"data":[{"ITCODE":"0036","ITCATE":"2456018","ITGRP":"TYRE","ITBRND":"LFN","ITDESC":"LAUFEN 245/60R18 105T LD01-2024 S","STOCK":0,"SPRICE":270,"WPRICE":390,"ITORIGIN":"KOREA"}],"meta":{"total":7528,"feed_updated_at":"2026-11-25T13:10:54+04:00"}}
     * @response 304 scenario="unchanged since your last download (If-None-Match)" ""
     */
    /** The company's locations become a warehouse filter (stock counted there; only products stocked there). */
    private function withLocations(Request $request, array $filters): array
    {
        $requested = isset($filters['warehouse'])
            ? array_values(array_filter(array_map('trim', is_array($filters['warehouse']) ? $filters['warehouse'] : explode(',', (string) $filters['warehouse']))))
            : null;
        $locations = $this->effectiveLocations($request, $requested);
        if ($locations !== null) {
            $filters['warehouse'] = implode(',', $locations);
        }

        return $filters;
    }

    public function download(Request $request, SnapshotStore $store): Response
    {
        $this->feed->ensureAvailable();
        $fields = $this->fields($request);
        $locations = $this->locations($request);
        $caps = $this->caps($request);     // max qty per store; [] = none
        $keys = $this->jsonKeys($request); // the company's API fields; null = all
        $names = Product::proposedNames(); // PROPOSED_NAME (Feed → Products → Edit)
        $edits = Product::overrides();     // fields changed there
        $path = match (true) {
            $this->raw() => (new FullDownload($store))->ensureRawForLocations($this->feed, $locations, $this->minYear(), $keys, $names, $edits, $caps),
            default => (new FullDownload($store))->ensure($this->feed, $fields),
        };

        $etag = '"'.$this->feed->hash().'-'.$fields->hash().($locations ? '-'.substr(sha1(implode(',', $locations)), 0, 8) : '').($caps ? '-m'.substr(sha1(json_encode($caps)), 0, 8) : '').($this->minYear() ? '-y'.$this->minYear() : '').($keys !== null ? '-k'.substr(sha1(implode(',', $keys)), 0, 8) : '').'-n'.substr(sha1(json_encode([$names, $edits])), 0, 8).'"';
        $request->attributes->set('snapshot_hash', $this->feed->hash());
        $request->attributes->set('fields_returned', $fields->keys());
        $request->attributes->set('response_bytes', filesize($path));

        if (trim((string) $request->header('If-None-Match')) === $etag) {
            return response('', 304, ['ETag' => $etag]);
        }
        $request->attributes->set('rows_returned', (int) ($this->feed->meta()['product_rows'] ?? 0));

        $response = new BinaryFileResponse($path, 200, [
            'Content-Type' => 'application/gzip',
            'ETag' => $etag,
            'Cache-Control' => 'private, must-revalidate',
            'X-Feed-Updated-At' => (string) $this->feed->updatedAt(),
        ]);
        $response->setContentDisposition('attachment', 'catalogue-'.date('Ymd-Hi', strtotime((string) $this->feed->updatedAt())).'.json.gz');

        return $response;
    }
}
