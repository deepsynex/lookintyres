<?php

/* Public website: /products (content of lookintyre.com/all-brands, new design). */

it('serves the products page with the categories and every tyre brand logo', function () {
    $page = $this->get('/products')->assertOk()
        ->assertSee('Our <span class="text-yellow">Products</span>', false)
        ->assertSee('role="tablist"', false)
        ->assertSee('id="tab-tyres"', false)->assertSee('id="tab-brakes"', false)->assertSee('id="tab-battery"', false)
        ->assertSee('Coming soon');

    foreach (['Matrax', 'Tracmax', 'Bridgestone', 'Windforce', 'Laufenn', 'Dunlop', 'Pirelli', 'Yokohama', 'Continental', 'Hankook',
        'Kumho Tire', 'Goodyear', 'Nexen Tire', 'BFGoodrich', 'Cooper Tires', 'General Tire', 'Mastercraft Tires', 'Maxxis', 'Roadstone', 'Falken Tires'] as $brand) {
        $page->assertSee('alt="'.$brand.'"', false);
    }
    foreach (glob(public_path('images/brands/*.png')) as $logo) {
        $page->assertSee('/images/brands/'.basename($logo), false);
    }
    expect(glob(public_path('images/brands/*.png')))->toHaveCount(20);
});

it('links Products in the menu and footer to the new page and marks it active', function () {
    $this->get('/')->assertSee('href="'.route('products').'"', false);
    $this->get('/products')->assertSee('aria-current="page" class="relative py-6 text-orange', false);
});
