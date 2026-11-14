<?php

use App\Http\Controllers\ExportDownloadController;
use App\Http\Controllers\PortalImpersonationController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/docs');

// Background feed exports: signed link from the panel notification, kept 7 days (PLAN §8.1).
Route::get('exports/{file}', ExportDownloadController::class)
    ->middleware(['web', 'signed'])
    ->where('file', '[A-Za-z0-9_\-\.]+')
    ->name('exports.download');

// Admin "Login as" a portal user: signed 1-minute link, runs in the portal session (PLAN §8.4).
Route::middleware(['web', 'signed'])->group(function () {
    Route::get('portal/impersonate/{user}', [PortalImpersonationController::class, 'start'])->name('portal.impersonate');
});
Route::middleware('web')->post('portal/impersonate/stop', [PortalImpersonationController::class, 'stop'])->name('portal.impersonate.stop');
