<?php

/* Public website: /all-brands (products; content of lookintyre.com/all-brands, new design). */

it('serves the products page with the Tyres heading and every tyre brand logo (no Brakes / Battery)', function () {
    $page = $this->get('/all-brands')->assertOk()
        ->assertSee('Our <span class="text-yellow">Products</span>', false)
        ->assertSee('Tyres')->assertDontSee('20 brands')
        ->assertDontSee('Brakes')->assertDontSee('Battery')->assertDontSee('Coming soon')->assertDontSee('role="tablist"', false);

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
    $this->get('/all-brands')->assertSee('aria-current="page" class="relative py-6 text-orange', false);
    expect(route('products'))->toEndWith('/all-brands');
    $this->get('/products')->assertRedirect('/all-brands')->assertStatus(301); // old links keep working
});
