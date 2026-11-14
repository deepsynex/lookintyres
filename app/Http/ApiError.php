<?php

namespace App\Http;

use App\Exceptions\ApiException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The one API error format: {"error":{"code","message","request_id"}} (PLAN §6.3). */
final class ApiError
{
    public static function response(Request $request, string $code, string $message, int $status, array $details = []): JsonResponse
    {
        $request->attributes->set('error_code', $code);

        $body = ['error' => array_filter([
            'code' => $code,
            'message' => $message,
            'request_id' => $request->attributes->get('request_id'),
            'details' => $details ?: null,
        ], fn ($v) => $v !== null)];

        $response = new JsonResponse($body, $status, [], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        if (isset($details['retry_after'])) {
            $response->headers->set('Retry-After', (string) $details['retry_after']);
        }

        return $response;
    }

    public static function fromException(Request $request, ApiException $e): JsonResponse
    {
        return self::response($request, $e->errorCode, $e->getMessage(), $e->status, $e->details);
    }
}
