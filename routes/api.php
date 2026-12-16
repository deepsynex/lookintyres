<?php

use App\Exceptions\ApiException;
use App\Http\Controllers\Api\App;
use App\Http\Controllers\Api\HealthController;
use App\Http\Controllers\Api\V1\AccountController;
use App\Http\Controllers\Api\V1\FilterController;
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\Api\V1\StockController;
use App\Http\Controllers\Api\V2;
use App\Http\Middleware\Api\AuthenticateApiKey;
use App\Http\Middleware\Api\AuthenticateAppToken;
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

/*
| Mobile app API (/api/app/v1): what the customer portal does on the web, as JSON, for the dealer app.
| Login with the portal email + password gives a token; every other call sends it as
| "Authorization: Bearer <token>". See MOBILE-API.md in the project root.
*/
Route::prefix('app/v1')->name('api.app.v1.')->middleware(PrepareApiRequest::class)->group(function () {
    Route::post('auth/login', [App\AuthController::class, 'login'])->name('auth.login');
    Route::post('auth/forgot-password', [App\AuthController::class, 'forgotPassword'])->name('auth.forgot');

    Route::middleware(AuthenticateAppToken::class)->group(function () {
        Route::post('auth/logout', [App\AuthController::class, 'logout'])->name('auth.logout');
        Route::get('me', [App\AuthController::class, 'me'])->name('me');
        Route::put('me', [App\AuthController::class, 'update'])->name('me.update');
        Route::put('me/password', [App\AuthController::class, 'changePassword'])->name('me.password');

        Route::get('home', [App\ShopController::class, 'home'])->name('home');
        Route::get('slider', [App\ShopController::class, 'slider'])->name('slider');
        Route::get('filters', [App\ShopController::class, 'filters'])->name('filters');
        Route::get('products', [App\ShopController::class, 'products'])->name('products.index');
        Route::get('products/{code}', [App\ShopController::class, 'product'])->name('products.show')->where('code', '[^/]+');

        Route::get('cart', [App\CartController::class, 'show'])->name('cart.show');
        Route::post('cart/items', [App\CartController::class, 'add'])->name('cart.add');
        Route::put('cart/items/{line}', [App\CartController::class, 'update'])->name('cart.update')->whereNumber('line');
        Route::delete('cart/items/{line}', [App\CartController::class, 'remove'])->name('cart.remove')->whereNumber('line');
        Route::delete('cart', [App\CartController::class, 'clear'])->name('cart.clear');

        Route::get('checkout', [App\CartController::class, 'checkout'])->name('checkout.show');
        Route::post('checkout', [App\CartController::class, 'placeOrder'])->name('checkout.place');

        Route::get('orders', [App\OrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [App\OrderController::class, 'show'])->name('orders.show')->whereNumber('order');
        Route::post('orders/{order}/cancel', [App\OrderController::class, 'cancel'])->name('orders.cancel')->whereNumber('order');
    });

    Route::fallback(fn () => throw new ApiException('NOT_FOUND', 'Unknown endpoint. See MOBILE-API.md.', 404));
});
