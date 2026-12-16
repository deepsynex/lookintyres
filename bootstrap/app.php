<?php

use App\Exceptions\ApiException;
use App\Http\ApiError;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Behind Cloudflare / a host proxy, set TRUSTED_PROXIES (comma list or "*") so $request->ip() is the real client (§6.1 step 4).
        $proxies = env('TRUSTED_PROXIES');
        if ($proxies) {
            $middleware->trustProxies(at: $proxies === '*' ? '*' : array_map('trim', explode(',', $proxies)));
        }
        $middleware->append(SecurityHeaders::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $isApi = fn (Request $r) => $r->is('api/*');

        // Every API error uses {"error":{"code","message","request_id"}} (PLAN §6.3).
        $exceptions->render(function (ApiException $e, Request $request) use ($isApi) {
            return $isApi($request) ? ApiError::fromException($request, $e) : null;
        });
        $exceptions->render(function (ValidationException $e, Request $request) use ($isApi) {
            return $isApi($request) ? ApiError::response($request, 'VALIDATION_ERROR', $e->getMessage(), 422, $e->errors()) : null;
        });
        $exceptions->render(function (NotFoundHttpException $e, Request $request) use ($isApi) {
            return $isApi($request) ? ApiError::response($request, 'NOT_FOUND', 'Not found.', 404) : null;
        });
        $exceptions->render(function (MethodNotAllowedHttpException $e, Request $request) use ($isApi) {
            return $isApi($request) ? ApiError::response($request, 'METHOD_NOT_ALLOWED', $request->is('api/app/*') ? 'This method is not allowed on this endpoint.' : 'The API is read-only: use GET.', 405) : null;
        });
        $exceptions->render(function (HttpExceptionInterface $e, Request $request) use ($isApi) {
            return $isApi($request) ? ApiError::response($request, 'HTTP_'.$e->getStatusCode(), $e->getMessage() ?: 'Request failed.', $e->getStatusCode()) : null;
        });
        $exceptions->render(function (Throwable $e, Request $request) use ($isApi) {
            if (! $isApi($request) || config('app.debug')) {
                return null;
            }

            return ApiError::response($request, 'INTERNAL_ERROR', 'Something went wrong on our side. Quote the request_id when contacting support.', 500);
        });
    })->create();
