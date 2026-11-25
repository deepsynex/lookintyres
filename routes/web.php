<?php

use App\Http\Controllers\ExportDownloadController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PortalImpersonationController;
use App\Models\CompanyUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Background feed exports: signed link from the panel notification, kept 7 days (PLAN §8.1).
Route::get('exports/{file}', ExportDownloadController::class)
    ->middleware(['web', 'signed'])
    ->where('file', '[A-Za-z0-9_\-\.]+')
    ->name('exports.download');

// Public landing page at "/". Customers log in at /portal/login, admins at /login (dashboard at /dashboard).
Route::get('/', LandingController::class)->name('home');

// The admin panel lives at the site root (/login, /dashboard, ...): old /admin links still work.
Route::get('admin/{path?}', fn (Request $request, string $path = '') => redirect('/'.($path === '' ? 'dashboard' : $path).($request->getQueryString() ? '?'.$request->getQueryString() : ''), 301))
    ->where('path', '.*');

// Admin "Login as" a portal user: signed 1-minute link, runs in the portal session (PLAN §8.4).
Route::middleware(['web', 'signed'])->group(function () {
    Route::get('portal/impersonate/{user}', [PortalImpersonationController::class, 'start'])->name('portal.impersonate');
});
Route::middleware('web')->post('portal/impersonate/stop', [PortalImpersonationController::class, 'stop'])->name('portal.impersonate.stop');

// The portal's API changelog page was removed: the changelog is part of the API docs.
Route::redirect('api-changelog', '/docs#api-changelog', 301);

// API docs: pre-fill "Try it out" for logged-in portal owners (key never baked into the static docs).
Route::middleware('web')->get('docs/prefill.js', function () {
    $user = auth('company')->user();
    $key = $user instanceof CompanyUser && $user->isOwner() && $user->company?->is_active && ! $user->company->trashed()
        ? $user->company->plainApiKey() : null;
    $js = $key
        ? 'document.addEventListener("DOMContentLoaded",()=>{document.querySelectorAll("input.auth-value").forEach(i=>{i.value='.json_encode($key).'})});'
        : '/* log in to the Customer Portal as an owner to pre-fill your key */';

    return response($js, 200, ['Content-Type' => 'application/javascript', 'Cache-Control' => 'no-store, private']);
})->name('docs.prefill');
