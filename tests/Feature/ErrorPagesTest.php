<?php

/* Error pages render their message (no raw Blade like "@section(...)" on the page). */

it('renders the 404 and 403 pages with their messages', function () {
    $this->get('/this-page-does-not-exist')->assertNotFound()
        ->assertSee("This page doesn't exist")->assertDontSee('@section', false);

    $html = view('errors.403')->render();
    expect($html)->toContain('You don&#039;t have access to this page')->not->toContain('@section');
});
