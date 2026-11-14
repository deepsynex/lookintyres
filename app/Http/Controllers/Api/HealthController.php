<?php

namespace App\Http\Controllers\Api;

use App\Feed\FeedRepository;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * @group Health
 *
 * @unauthenticated
 */
class HealthController extends Controller
{
    /**
     * Health check
     *
     * Public. `status` is `ok`, or `degraded` when the database is unreachable or the feed is older than 90 minutes.
     */
    public function __invoke(FeedRepository $feed): JsonResponse
    {
        try {
            DB::select('select 1');
            $db = true;
        } catch (Throwable) {
            $db = false;
        }

        $updated = $feed->updatedAt();
        $ageMin = $updated ? (int) now()->diffInMinutes($updated, true) : null;
        $fresh = $ageMin !== null && $ageMin <= (int) config('feed.stale_after_minutes', 90);

        return new JsonResponse([
            'status' => $db && $fresh ? 'ok' : 'degraded',
            'database' => $db ? 'ok' : 'down',
            'feed' => ['updated_at' => $updated, 'age_minutes' => $ageMin, 'fresh' => $fresh],
            'api_version' => config('api.contract_version'),
            'product_version' => config('api.product_version'),
            'build' => array_filter(['date' => config('api.build_date'), 'commit' => config('api.commit')]),
            'time' => now()->toIso8601String(),
        ], $db ? 200 : 503);
    }
}
