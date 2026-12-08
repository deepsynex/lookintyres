<?php

namespace Tests;

use App\Models\Brand;
use App\Models\Location;
use App\Models\Product;
use App\Support\ReservedStock;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        // per-request caches kept in static properties: every test starts clean
        Brand::flushMap();
        Location::flushMap();
        ReservedStock::flush();
        Product::flushProposedNames();
    }
}
