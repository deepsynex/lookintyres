<?php

use App\Exceptions\ApiException;
use App\Http\Controllers\Api\HealthController;
use App\Http\Controllers\Api\V1\AccountController;
use App\Http\Controllers\Api\V1\FilterController;
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\Api\V1\StockController;
use App\Http\Controllers\Api\V2;
use App\Http\Middleware\Api\AuthenticateApiKey;
use App\Http\Middleware\Api\DeprecationHeaders;
use App\Http\Middleware\Api\LogApiRequest;
use App\Http\Middleware\Api\PrepareApiRequest;
use Illuminate\Support\Facades\Route;

/*
| Customer API (PLAN §6). GET only. Middleware order (§6.1):
|   log (outermost, after response) → prepare (HTTPS/JSON/request id) → key + IP + abuse guard
*/

Route::prefix('v1')->name('api.v1.')->middleware([LogApiRequest::class, PrepareApiRequest::class, DeprecationHeaders::class])->group(function () {
    Route::get('health', HealthController::class)->name('health');

    Route::middleware(AuthenticateApiKey::class)->group(function () {
        Route::get('products', [ProductController::class, 'index'])->name('products.index');
        Route::get('products/download', [ProductController::class, 'download'])->name('products.download');
        Route::get('products/{itemCode}', [ProductController::class, 'show'])->name('products.show')->where('itemCode', '[^/]+');

        Route::get('stock', [StockController::class, 'index'])->name('stock.index');
        Route::get('stock/{itemCode}', [StockController::class, 'show'])->name('stock.show')->where('itemCode', '[^/]+');

        Route::get('filters', [FilterController::class, 'index'])->name('filters');
        Route::get('me', [AccountController::class, 'me'])->name('me');
        Route::get('me/usage', [AccountController::class, 'usage'])->name('me.usage');
        Route::get('feed/status', [AccountController::class, 'feedStatus'])->name('feed.status');
        Route::get('changelog', [AccountController::class, 'changelog'])->name('changelog');
    });

    Route::fallback(fn () => throw new ApiException('NOT_FOUND', 'Unknown endpoint. See /docs.', 404));
});

// API v2: same as v1, but products (and their stock) from 2015 onward only (config api.v2.min_year).
Route::prefix('v2')->name('api.v2.')->middleware([LogApiRequest::class, PrepareApiRequest::class, DeprecationHeaders::class])->group(function () {
    Route::get('health', HealthController::class)->name('health');

    Route::middleware(AuthenticateApiKey::class)->group(function () {
        Route::get('products', [V2\ProductController::class, 'index'])->name('products.index');
        Route::get('products/download', [V2\ProductController::class, 'download'])->name('products.download');
        Route::get('products/{itemCode}', [V2\ProductController::class, 'show'])->name('products.show')->where('itemCode', '[^/]+');

        Route::get('stock', [V2\StockController::class, 'index'])->name('stock.index');
        Route::get('stock/{itemCode}', [V2\StockController::class, 'show'])->name('stock.show')->where('itemCode', '[^/]+');

        Route::get('filters', [FilterController::class, 'index'])->name('filters');
        Route::get('me', [AccountController::class, 'me'])->name('me');
        Route::get('me/usage', [AccountController::class, 'usage'])->name('me.usage');
        Route::get('feed/status', [AccountController::class, 'feedStatus'])->name('feed.status');
        Route::get('changelog', [AccountController::class, 'changelog'])->name('changelog');
    });

    Route::fallback(fn () => throw new ApiException('NOT_FOUND', 'Unknown endpoint. See /docs.', 404));
});
