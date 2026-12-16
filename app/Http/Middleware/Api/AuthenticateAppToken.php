<?php

namespace App\Http\Middleware\Api;

use App\Exceptions\ApiException;
use App\Models\CompanyUser;
use App\Models\CompanyUserToken;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Mobile app API (/api/app/v1): signs the request in from "Authorization: Bearer <token>"
 * (App\Models\CompanyUserToken). The same rule as the portal login: the user AND its company must
 * be active and not deleted. The user becomes the "company" guard's user for this request, so the
 * portal's own classes (App\Portal\Portal, App\Support\Cart, ReservedStock) work unchanged.
 */
class AuthenticateAppToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = CompanyUserToken::findByPlain($request->bearerToken());
        $user = $token?->user;
        if (! $token || ! $user instanceof CompanyUser) {
            throw new ApiException('UNAUTHENTICATED', 'Sign in again: the login token is missing, wrong or has expired.', 401);
        }
        if (! self::mayUse($user)) {
            $token->delete();
            throw new ApiException('ACCOUNT_INACTIVE', 'This account is not active. Please contact Look In Tyres.', 403);
        }

        // at most one write a minute per device
        if ($token->last_used_at === null || $token->last_used_at->lt(now()->subMinute())) {
            $token->forceFill(['last_used_at' => now(), 'last_used_ip' => $request->ip()])->saveQuietly();
        }

        auth('company')->setUser($user);
        $request->attributes->set('app_token', $token);

        return $next($request);
    }

    /** Portal rule (CompanyUser::canAccessPanel): user and company active, neither deleted. */
    public static function mayUse(CompanyUser $user): bool
    {
        $company = $user->company;

        return (bool) $user->is_active && ! $user->trashed()
            && $company && $company->is_active && ! $company->trashed();
    }
}
