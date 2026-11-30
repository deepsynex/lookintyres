<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/** Look In Tyres public website: home "/", "/about", "/services" and "/products". Dealers sign in at /login. */
class SiteController extends Controller
{
    public function home(): View
    {
        return view('site.home', ['contact' => config('site.contact')]);
    }

    public function about(): View
    {
        return view('site.about', ['contact' => config('site.contact')]);
    }

    public function services(): View
    {
        return view('site.services', ['contact' => config('site.contact')]);
    }

    public function products(): View
    {
        return view('site.products', ['contact' => config('site.contact')]);
    }
}
