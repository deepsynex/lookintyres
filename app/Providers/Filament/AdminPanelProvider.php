<?php

namespace App\Providers\Filament;

use App\Filament\Auth\EditProfile;
use App\Filament\Auth\ThrottledLogin;
use App\Filament\Pages\Dashboard;
use App\Filament\Widgets\ApiStats;
use App\Filament\Widgets\BreakdownChart;
use App\Filament\Widgets\CallsChart;
use App\Filament\Widgets\DatabaseSize;
use App\Filament\Widgets\FeedHealth;
use App\Http\Middleware\ApplyUserTimezone;
use Filament\FontProviders\GoogleFontProvider;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\Width;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

/** Klever admin panel at /admin (PLAN §8). Klever branding only (§15). */
class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin') // admin at /admin (/admin/login); the site root belongs to customers
            ->authGuard('web')
            ->login(ThrottledLogin::class)
            ->passwordReset()
            ->profile(EditProfile::class, isSimple: false)
            ->brandName('Look In Tyres')
            ->brandLogo(fn () => view('filament.brand-logo'))
            ->brandLogoHeight('2.5rem')
            ->favicon(asset('images/favicon.ico'))
            ->colors([
                'primary' => Color::hex('#DF0024'), // brand red
                'info' => Color::hex('#3B3B3B'),
                'gray' => Color::Neutral,
            ])
            ->font('Work Sans', provider: GoogleFontProvider::class)
            ->viteTheme('resources/css/app.css')
            ->maxContentWidth(Width::Full) // tables use the whole screen instead of scrolling sideways
            ->topNavigation() // menu in the header bar (groups open as dropdowns); phones keep the slide-out menu
            ->databaseNotifications()
            ->databaseNotificationsPolling('60s')
            ->globalSearch(false) // no search box in the header
            ->navigationGroups([
                NavigationGroup::make('Customers'),
                NavigationGroup::make('Products'), // one page: shown as a link, not a dropdown
                NavigationGroup::make('API'),
                NavigationGroup::make('Settings'), // brands, locations, slider (the Settings page itself is under System)
                NavigationGroup::make('Reports'),
                NavigationGroup::make('System')->collapsed(),
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([Dashboard::class])
            ->widgets([/* FeedHealth::class, */ ApiStats::class, CallsChart::class, BreakdownChart::class /* , DatabaseSize::class */]) // FeedHealth and DatabaseSize: hidden from the dashboard (see Dashboard::getWidgets); FeedHealth still heads the Feed builds page
            ->renderHook(PanelsRenderHook::HEAD_END, fn () => '<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@500;600;700&display=swap">')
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
