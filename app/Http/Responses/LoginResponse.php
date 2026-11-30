<?php

namespace App\Http\Responses;

use App\Portal\Pages\ProductBrowser;
use Filament\Auth\Http\Responses\Contracts\LoginResponse as Responsable;
use Filament\Facades\Filament;
use Illuminate\Http\RedirectResponse;
use Livewire\Features\SupportRedirects\Redirector;

/**
 * After login: dealers (customer portal) land on the Products page; admins on their dashboard.
 * A page the user was sent away from (e.g. the API docs) still wins ("intended"), but only when
 * it belongs to the panel they just logged in to: the intended URL is shared by the whole browser
 * session, so an /admin page remembered earlier must not send a portal user to the admin login
 * (and a portal page must not catch an admin).
 */
class LoginResponse implements Responsable
{
    public function toResponse($request): RedirectResponse|Redirector
    {
        $panel = Filament::getCurrentPanel()?->getId();
        $home = $panel === 'portal' ? ProductBrowser::getUrl(panel: 'portal') : Filament::getUrl();

        $intended = session()->pull('url.intended');
        if (is_string($intended) && self::belongsToPanel($intended, $panel)) {
            return redirect()->to($intended);
        }

        return redirect()->to($home);
    }

    /** Is this URL on this site and inside the given panel (admin = /admin/…, portal = everything else)? */
    public static function belongsToPanel(string $url, ?string $panel): bool
    {
        $host = parse_url($url, PHP_URL_HOST);
        if ($host !== null && $host !== request()->getHost()) {
            return false;
        }
        $adminPath = '/'.trim(Filament::getPanel('admin')->getPath(), '/');
        $path = '/'.ltrim((string) parse_url($url, PHP_URL_PATH), '/');
        $inAdmin = $path === $adminPath || str_starts_with($path, $adminPath.'/');

        return $panel === 'admin' ? $inAdmin : ! $inAdmin;
    }
}
