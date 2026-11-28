<?php

namespace App\Http\Middleware\Api;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Deprecation policy (PLAN §10.1): deprecated endpoints send `Deprecation: true`,
 * `Sunset: <date>` and a `Link` to the migration guide. Configure in config/api.php:
 *   'deprecations' => ['products.index' => ['sunset' => '2027-06-01', 'link' => 'https://…/migrate-v2']]
 * The admin can see who still calls them in API logs (filter by endpoint).
 */
class DeprecationHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $name = preg_replace('/^api\.v1\.|^api\./', '', (string) $request->route()?->getName()); // v1: products.index, v2: v2.products.index
        $dep = config('api.deprecations')[$name] ?? null;
        if ($dep) {
            $response->headers->set('Deprecation', 'true');
            if (! empty($dep['sunset'])) {
                $response->headers->set('Sunset', gmdate('D, d M Y H:i:s \G\M\T', strtotime($dep['sunset'])));
            }
            if (! empty($dep['link'])) {
                $response->headers->set('Link', '<'.$dep['link'].'>; rel="deprecation"');
            }
        }

        return $response;
    }
}
