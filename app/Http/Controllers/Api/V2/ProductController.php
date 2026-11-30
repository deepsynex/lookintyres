<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Api\V1\ProductController as V1;

/**
 * @group Products (v2)
 *
 * Same as v1, but only products from **2015 onward** (year = `ITSCAT`, "above 2014"). Every v1 filter
 * works, incl. `filter[year]=2016-2020` and the stock filters `filter[in_stock]=1` and `filter[stock]`
 * (e.g. `filter[stock][gte]=10`, `filter[stock]=10-20`).
 */
class ProductController extends V1
{
    protected function minYear(): ?int
    {
        return (int) config('api.v2.min_year', 2015);
    }
}
