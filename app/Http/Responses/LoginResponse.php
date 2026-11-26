<?php

namespace App\Http\Responses;

use App\Portal\Pages\ProductBrowser;
use Filament\Auth\Http\Responses\Contracts\LoginResponse as Responsable;
use Filament\Facades\Filament;
use Illuminate\Http\RedirectResponse;
use Livewire\Features\SupportRedirects\Redirector;

/**
 * After login: dealers (customer portal) land on the Products page; admins on their dashboard.
 * A page the user was sent away from (e.g. the API docs) still wins ("intended").
 */
class LoginResponse implements Responsable
{
    public function toResponse($request): RedirectResponse|Redirector
    {
        $home = Filament::getCurrentPanel()?->getId() === 'portal'
            ? ProductBrowser::getUrl(panel: 'portal')
            : Filament::getUrl();

        return redirect()->intended($home);
    }
}
