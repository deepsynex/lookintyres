<?php

namespace App\Providers\Filament;

use App\Http\Middleware\ApplyUserTimezone;
use App\Portal\Auth\DealerLogin;
use App\Portal\Auth\DealerRegister;
use App\Portal\Auth\EditMyProfile;
use App\Portal\Pages\Dashboard;
use App\Portal\Portal;
use Filament\FontProviders\GoogleFontProvider;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationItem;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\Width;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Foundation\Vite;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;
use Illuminate\View\Middleware\ShareErrorsFromSession;

/**
 * Company portal at the site root — clients log in at /login, home is /dashboard (PLAN §8.4): separate login (guard "company", table company_users),
 * Klever branding with a "Customer Portal" label. Every query is scoped to the user's company.
 */
class PortalPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('portal')
            ->path('')
            ->authGuard('company')
            ->authPasswordBroker('company_users')
            ->login(DealerLogin::class) // website frame (admin keeps ThrottledLogin)
            ->registration(DealerRegister::class) // /register, website frame; accounts wait for admin approval
            ->passwordReset()
            ->profile(EditMyProfile::class, isSimple: false) // "Edit My Profile": dealer + company details
            ->brandName('Klever Customer Portal')
            ->brandLogo(fn () => view('filament.brand-logo'))
            ->brandLogoHeight('2.5rem')
            ->favicon(asset('images/favicon.svg'))
            ->colors([
                'primary' => Color::hex('#DF0024'), // brand red
                'info' => Color::hex('#3B3B3B'),
                'gray' => Color::Neutral,
            ])
            ->font('Work Sans', provider: GoogleFontProvider::class)
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->maxContentWidth(Width::Full) // tables use the whole screen instead of scrolling sideways
            ->topNavigation() // menu in the header bar; phones keep the slide-out menu
            ->databaseNotifications()
            ->databaseNotificationsPolling('60s')
            ->discoverResources(in: app_path('Portal/Resources'), for: 'App\Portal\Resources')
            ->discoverPages(in: app_path('Portal/Pages'), for: 'App\Portal\Pages')
            ->discoverWidgets(in: app_path('Portal/Widgets'), for: 'App\Portal\Widgets')
            ->pages([Dashboard::class])
            ->navigationItems([
                // "Profile" in the menu instead of "Users" (same page as the avatar menu)
                NavigationItem::make('Profile')->url(fn () => filament()->getProfileUrl())
                    ->icon('heroicon-o-user-circle')->sort(3)
                    ->isActiveWhen(fn () => request()->routeIs('filament.portal.auth.profile')),
                NavigationItem::make('Documentation')->url(fn () => url('/docs'), shouldOpenInNewTab: true)
                    ->icon('heroicon-o-book-open')->group('Help')->sort(1)
                    ->visible(fn () => Portal::apiEnabled()), // API docs: only with API access
            ])
            ->renderHook(PanelsRenderHook::HEAD_END, fn () => '<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@500;600;700&display=swap">')
            // the customer login page is shown in the website frame: website stylesheet + fonts there only
            ->renderHook(PanelsRenderHook::HEAD_END, fn () => new HtmlString('<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600&display=swap" rel="stylesheet">'.app(Vite::class)(['resources/css/landing.css'])->toHtml()), scopes: [DealerLogin::class, DealerRegister::class])
            // ...and always in light mode (the website has no dark design): keep Filament's `dark` class off
            ->renderHook(PanelsRenderHook::BODY_START, fn () => new HtmlString('<script>(()=>{const h=document.documentElement,f=()=>h.classList.contains("dark")&&h.classList.remove("dark");f();new MutationObserver(f).observe(h,{attributes:true,attributeFilter:["class"]});})()</script>'), scopes: [DealerLogin::class, DealerRegister::class])
            // cart icon + count in the top bar, next to the user menu
            ->renderHook(PanelsRenderHook::USER_MENU_BEFORE, fn () => Portal::user() ? Blade::render('@livewire(\App\Portal\Livewire\CartButton::class)') : '')
            ->renderHook(PanelsRenderHook::BODY_START, fn () => Portal::impersonating() && Portal::user() ? view('portal.impersonation-banner') : '')
            ->renderHook(PanelsRenderHook::FOOTER, fn () => Blade::render('<div class="px-4 py-3 text-center text-xs text-gray-500 dark:text-gray-400">Klever · v{{ config("api.product_version") }} · Support: {{ \App\Support\Settings::get("support_email") }}</div>'))
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
                ApplyUserTimezone::class,
            ], isPersistent: true);
    }
}
