<?php

namespace App\Http\Controllers\Api\V1;

use App\Exceptions\ApiException;
use App\Feed\FullDownload;
use App\Feed\ProductQuery;
use App\Feed\SnapshotStore;
use App\Feed\Transformer;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * @group Products
 *
 * Tyre catalogue from the item feed. Which fields you receive depends on your account (see `GET /me`).
 */
class ProductController extends ApiController
{
    /**
     * List products
     *
     * Filtered, sorted, paginated products with `total_stock`. Filters work on every field your account can see,
     * in any combination. String fields: exact (`filter[brand]=MIC`), any-of (`filter[brand]=MIC,BR`), `[not]`, `[like]`, `[empty]`.
     * Number fields: `[gt]`, `[gte]`, `[lt]`, `[lte]`, `[between]=min,max`, `[empty]`.
     * Specials: `filter[in_stock]=1`, `filter[stock][gte]=4`, `filter[warehouse]=002,003`, `filter[size]=205/55R16`.
     * Filtering or sorting on a field your account can't see returns `422 FIELD_NOT_ALLOWED`.
     *
     * @queryParam filter[brand] string Brand code(s), exactly as in the feed. Example: BR
     * @queryParam filter[price][gte] number Minimum price (AED). Example: 300
     * @queryParam filter[price][lte] number Maximum price (AED). Example: 1000
     * @queryParam filter[in_stock] boolean Only items with total_stock > 0. Example: 1
     * @queryParam filter[size] string Size shortcut: matches width/ratio/diameter or the description. Example: 205/55R16
     * @queryParam filter[warehouse] string Only stock in these warehouses (total_stock recalculated). Example: 002,003
     * @queryParam search string All words must match description, code, brand or category. Example: turanza 205
     * @queryParam sort string Comma separated, `-` = descending. Example: -price,brand
     * @queryParam fields string Return only these fields. Example: item_code,description,price,total_stock
     * @queryParam include string `stocks` adds per-warehouse stock. Example: stocks
     * @queryParam page integer Page number. Example: 1
     * @queryParam per_page integer Items per page, max 500. Example: 100
     */
    public function index(Request $request): Response
    {
        $this->feed->ensureAvailable();
        $visible = $this->fields($request);
        $query = (new ProductQuery($visible, $this->feed->columns()))
            ->filter($this->filterInput($request))
            ->search($request->query('search'))
            ->sort($request->query('sort'));
        $request->attributes->set('filters_used', $query->used ?: null);

        $rows = $query->run($this->feed->products());
        $perPage = $this->perPage($request);
        $page = $this->page($request);
        [$slice, $total] = ProductQuery::paginate($rows, $page, $perPage);

        $out = $this->requestedFields($request, $visible);
        $includeStocks = in_array('stocks', explode(',', (string) $request->query('include')), true) && $out->has('stocks');
        $t = new Transformer($out, $this->feed->columns(), $includeStocks, $query->warehouses());

        return $this->respond($request, [
            'data' => array_values(array_map([$t, 'product'], $slice)),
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
     * One product with stock per warehouse.
     *
     * @urlParam item_code string required The item code. Example: 00001
     */
    public function show(Request $request, string $itemCode): Response
    {
        $row = $this->feed->product($itemCode);
        if (! $row) {
            throw new ApiException('NOT_FOUND', "Item '$itemCode' was not found in the current feed.", 404);
        }
        $out = $this->requestedFields($request, $this->fields($request));

        return $this->respond($request, [
            'data' => (new Transformer($out, $this->feed->columns(), includeStocks: $out->has('stocks')))->product($row),
            'meta' => ['feed_updated_at' => $this->feed->updatedAt()],
        ], $out, 1);
    }

    /**
     * Download full catalogue
     *
     * The whole catalogue for your account's fields as one pre-built gzip file (`application/gzip`, JSON inside:
     * `{"data":[…],"meta":{…}}`). Same data as `/products` without paging. **Recommended way to sync everything**
     * (the feed updates about every 30 minutes). Send `If-None-Match` with the previous ETag to get `304` when unchanged.
     *
     * @response 200 scenario="application/gzip (shown decompressed)" {"data":[{"item_code":"00001","description":"BR  275/40R20 106Y D-SPORT XL NO P -2016","brand":"BR","price":354.38,"currency":"AED","total_stock":0,"stocks":[]}],"meta":{"total":39765,"feed_updated_at":"2026-11-14T10:17:30+04:00","fields":["item_code","description","brand","price","total_stock","stocks"]}}
     * @response 304 scenario="unchanged since your last download (If-None-Match)" ""
     */
    public function download(Request $request, SnapshotStore $store): Response
    {
        $this->feed->ensureAvailable();
        $fields = $this->fields($request);
        $path = (new FullDownload($store))->ensure($this->feed, $fields);

        $etag = '"'.$this->feed->hash().'-'.$fields->hash().'"';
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
