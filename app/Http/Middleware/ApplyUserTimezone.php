<?php

namespace App\Http\Middleware;

use App\Support\UserTime;
use Closure;
use Filament\Facades\Filament;
use Filament\Support\Facades\FilamentTimezone;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Show every date in the admin / portal in the signed-in user's own time zone. */
class ApplyUserTimezone
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Filament::auth()->user();
        $tz = $user instanceof Model ? $user->getAttribute('timezone') : null;
        FilamentTimezone::set(UserTime::isValid($tz) ? $tz : config('app.timezone'));

        return $next($request);
    }
}
