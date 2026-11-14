<?php

namespace App\Http\Middleware\Api;

use App\Exceptions\ApiException;
use App\Http\ApiError;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

/**
 * Step 1 of the API pipeline (PLAN §6.1): force HTTPS + JSON, attach a request id,
 * add version headers, strip server fingerprint headers, gzip large JSON bodies.
 */
class PrepareApiRequest
{
    public function handle(Request $request, Closure $next): Response
    {
        $request->attributes->set('request_id', (string) Str::uuid());
        $request->attributes->set('started_at', hrtime(true));
        $request->headers->set('Accept', 'application/json');

        try {
            if (app()->isProduction() && ! $request->secure()) {
                throw new ApiException('HTTPS_REQUIRED', 'Use https:// to call the API.', 403);
            }

            // Keys are never accepted in the URL (§6.1 step 2).
            foreach (['api_key', 'apikey', 'key', 'token', 'access_token'] as $param) {
                if ($request->query->has($param)) {
                    throw new ApiException('KEY_IN_URL', 'Send your API key in the X-API-Key header, never in the URL. Please regenerate the key in the portal if it was shared.', 400);
                }
            }
        } catch (ApiException $e) {
            return self::decorate($request, ApiError::fromException($request, $e));
        }

        $response = $next($request);

        return self::decorate($request, $response);
    }

    public static function decorate(Request $request, Response $response): Response
    {
        $response->headers->set('X-Request-Id', (string) $request->attributes->get('request_id'));
        $response->headers->set('X-API-Version', config('api.contract_version'));
        $response->headers->remove('X-Powered-By');
        $response->headers->remove('Server');
        if (function_exists('header_remove')) {
            @header_remove('X-Powered-By');
        }

        // Gzip JSON when the client accepts it (shared hosts don't always compress PHP output).
        $content = $response->getContent();
        if ($content !== false && strlen($content) > 1024
            && ! $response->headers->has('Content-Encoding')
            && str_contains((string) $request->header('Accept-Encoding'), 'gzip')
            && str_contains((string) $response->headers->get('Content-Type'), 'json')) {
            $response->setContent(gzencode($content, 5));
            $response->headers->set('Content-Encoding', 'gzip');
            $response->headers->set('Vary', 'Accept-Encoding', false);
            $response->headers->remove('Content-Length');
        }
        $request->attributes->set('response_bytes', strlen((string) $response->getContent()));

        return $response;
    }
}
