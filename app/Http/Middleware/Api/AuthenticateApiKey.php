<?php

namespace App\Http\Middleware\Api;

use App\Exceptions\ApiException;
use App\Models\Company;
use App\Support\Settings;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

/**
 * Steps 2–5 of the API pipeline (PLAN §6.1):
 *   2. key from X-API-Key (or Authorization: Bearer)
 *   3. company by key hash; reject unknown / inactive / deleted / outside contract dates
 *   4. IP whitelist (IPv4, IPv6, CIDR) when restriction is on
 *   5. hidden abuse guard (default 300/min/key, can be switched off). Not a customer rate limit.
 */
class AuthenticateApiKey
{
    public function handle(Request $request, Closure $next): Response
    {
        $key = $request->header('X-API-Key') ?: $request->bearerToken();
        if (! $key) {
            throw new ApiException('API_KEY_MISSING', 'Send your API key in the X-API-Key header.', 401);
        }

        $request->attributes->set('api_key_prefix', substr($key, 0, 8));
        $company = Company::findByApiKey($key);

        if (! $company) {
            throw new ApiException('API_KEY_INVALID', 'The API key is not valid.', 401);
        }
        $request->attributes->set('company', $company);

        if ($company->trashed() || ! $company->is_active) {
            throw new ApiException('ACCOUNT_INACTIVE', 'This account is inactive. Contact '.Settings::get('support_email').'.', 403);
        }
        if (! $company->hasApiAccess()) {
            throw new ApiException('API_DISABLED', 'API access is not enabled for this account. Contact '.Settings::get('support_email').'.', 403);
        }
        if (! $company->isWithinContract()) {
            throw new ApiException('CONTRACT_EXPIRED', 'This account is outside its contract period. Contact '.Settings::get('support_email').'.', 403);
        }

        $ip = $request->ip();
        if (! $company->ipAllowed($ip)) {
            $request->attributes->set('ip_allowed', false);
            throw new ApiException('IP_NOT_ALLOWED', "Calls from $ip are not allowed for this key. Add the IP to your whitelist in the customer portal.", 403);
        }

        if (Settings::get('abuse_guard_enabled', true)) {
            $limit = (int) Settings::get('abuse_guard_per_minute', 300);
            $bucket = 'api-abuse:'.$company->id;
            if (RateLimiter::tooManyAttempts($bucket, $limit)) {
                throw new ApiException('TOO_MANY_REQUESTS', 'Too many requests in a short time. Please slow down and use /products/download for full syncs.', 429, ['retry_after' => RateLimiter::availableIn($bucket)]);
            }
            RateLimiter::hit($bucket, 60);
        }

        return $next($request);
    }
}
