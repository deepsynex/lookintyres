<?php

namespace App\Http\Middleware;

use App\Models\CompanyUser;
use Closure;
use Filament\Facades\Filament;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * API docs (/docs, Postman collection, OpenAPI spec) are only for signed-in users: an active portal
 * user of an active company with API access, or an admin. Guests go to the customer login (/login) and come back here.
 */
class RequireDocsLogin
{
    public function handle(Request $request, Closure $next): Response
    {
        $client = auth('company')->user();
        $clientActive = $client instanceof CompanyUser && $client->is_active
            && $client->company?->is_active && ! $client->company->trashed();

        if (($clientActive && $client->company->hasApiAccess()) || auth('web')->check()) {
            return $next($request);
        }
        // a signed-in customer whose company has no API access: no docs
        abort_if($clientActive, 403, 'API access is not enabled for your account.');

        // customers sign in on the portal login; without the portal, on the admin login
        $panel = array_key_exists('portal', Filament::getPanels()) ? 'portal' : 'admin';

        return redirect()->guest(Filament::getPanel($panel)->getLoginUrl());
    }
}
