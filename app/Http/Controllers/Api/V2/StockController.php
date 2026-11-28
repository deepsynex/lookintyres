<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Api\V1\StockController as V1;

/**
 * @group Stock (v2)
 *
 * Same as v1, but only stock rows of products from **2015 onward** (year = `ITSCAT`).
 */
class StockController extends V1
{
    protected function minYear(): ?int
    {
        return (int) config('api.v2.min_year', 2015);
    }
}
