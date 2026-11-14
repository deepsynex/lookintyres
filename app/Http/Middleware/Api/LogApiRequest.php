<?php

namespace App\Http\Middleware\Api;

use App\Logging\ApiRequestLogger;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Step 6 (PLAN §6.1): the logger runs AFTER the response is sent (terminate), so it adds
 * no delay. It is the outermost API middleware, so rejected calls are logged too.
 */
class LogApiRequest
{
    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        app(ApiRequestLogger::class)->log($request, $response);
    }
}
