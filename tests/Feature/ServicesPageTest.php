<?php

/* Public website: /services (content of lookintyre.com/services, new design). */

it('serves the services page with every service, its points and the brand tiers', function () {
    $page = $this->get('/services')->assertOk()
        ->assertSee('Which service do you need?'); // shown in capitals by CSS, as on the old page

    foreach ([
        'Bulk Tyre Supply', 'Competitive Wholesale Pricing', 'Fast &amp; Reliable Delivery', 'B2B Ordering Portal',
        'Wide Brand Selection', 'Marketing &amp; Retail Support', 'Warranty &amp; Product Support', 'Custom Import &amp; Special Orders',
        'Industrial, agricultural, and OTR vehicles', 'Enjoy exclusive dealer rates with tier-based discounts.',
        'Same-day delivery across Emirates', 'Order history, invoices &amp; quotations', 'Register Now for Access',
        'Continental', 'Laufenn', 'Windforce', 'Co-branded marketing support', 'Training &amp; catalogues',
        'We arrange special import or container shipments for specific brands or large volumes.',
    ] as $text) {
        $page->assertSee($text, false);
    }

    // jump links to each service card
    $page->assertSee('href="#bulk-tyre-supply"', false)->assertSee('id="bulk-tyre-supply"', false)
        ->assertSee('id="custom-import-special-orders"', false);
});

it('links Services in the menu and footer to the new page and marks it active', function () {
    $this->get('/')->assertSee('href="'.route('services').'"', false)->assertDontSee('#services"', false);
    $this->get('/services')->assertSee('aria-current="page" class="relative py-6 text-orange', false);
});

it('plays the hero video on the home page (muted, looping, inline, with the photo as poster)', function () {
    $this->get('/')->assertOk()
        ->assertSee('<source src="/videos/lookintyre.mp4" type="video/mp4">', false)
        ->assertSee('autoplay muted loop playsinline', false)
        ->assertSee('poster="/images/home/hero-racks.jpg"', false);
    expect(file_exists(public_path('videos/lookintyre.mp4')))->toBeTrue();
});

it('shows the floating WhatsApp button on the website pages and the customer login', function () {
    $link = 'https://api.whatsapp.com/send?phone=97165505045&amp;text=I%20am%20contacting%20via%20www.lookintyre.com';
    foreach (['/', '/about', '/services', '/all-brands', '/contact-us', '/login'] as $page) {
        $this->get($page)->assertOk()->assertSee($link, false)->assertSee('aria-label="Chat with us on WhatsApp"', false);
    }
    $this->get('/admin/login')->assertDontSee('Chat with us on WhatsApp'); // not on the admin side
});
