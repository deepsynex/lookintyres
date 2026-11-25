<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/** Public home page at "/" (Look In Tyres corporate design). Dealers sign in at /login. */
class LandingController extends Controller
{
    public function __invoke(): View
    {
        return view('landing', [
            'contact' => [
                'address' => 'Look in Tyres Trading LLC Al Nahda , Sharjah - UAE',
                'phone' => '+971 6 539 5029',
                'email' => 'info@lookintyres.com',
            ],
        ]);
    }
}
