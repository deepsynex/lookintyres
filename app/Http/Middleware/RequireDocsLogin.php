<?php

namespace App\Http\Middleware;

use App\Models\CompanyUser;
use Closure;
use Filament\Facades\Filament;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * API docs (/docs, Postman collection, OpenAPI spec) are only for signed-in users: an active portal
 * user of an active company, or an admin. Guests go to the customer login (/portal/login) and come back here.
 */
class RequireDocsLogin
{
    public function handle(Request $request, Closure $next): Response
    {
        $client = auth('company')->user();
        $clientOk = $client instanceof CompanyUser && $client->is_active
            && $client->company?->is_active && ! $client->company->trashed();

        if ($clientOk || auth('web')->check()) {
            return $next($request);
        }

        // customers sign in on the portal login; without the portal, on the admin login
        $panel = array_key_exists('portal', Filament::getPanels()) ? 'portal' : 'admin';

        return redirect()->guest(Filament::getPanel($panel)->getLoginUrl());
    }
}
