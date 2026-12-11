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
use Illuminate\Support\Facades\Blade;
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
            ->brandName('Klever')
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
            ->topNavigation() // menu in the header bar (groups open as dropdowns); phones keep the slide-out menu
            ->databaseNotifications()
            ->databaseNotificationsPolling('60s')
            ->globalSearchKeyBindings(['command+k', 'ctrl+k'])
            ->navigationGroups([
                NavigationGroup::make('Customers'),
                NavigationGroup::make('API'),
                NavigationGroup::make('Feed'),
                NavigationGroup::make('Reports'),
                NavigationGroup::make('System')->collapsed(),
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([Dashboard::class])
            ->widgets([FeedHealth::class, ApiStats::class, CallsChart::class, BreakdownChart::class, DatabaseSize::class])
            ->renderHook(PanelsRenderHook::HEAD_END, fn () => '<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@500;600;700&display=swap">')
            ->renderHook(PanelsRenderHook::FOOTER, fn () => Blade::render('<div class="px-4 py-3 text-center text-xs text-gray-500 dark:text-gray-400">Klever Item API · v{{ config("api.product_version") }} · API {{ config("api.contract_version") }}{{ config("api.commit") ? " · ".config("api.commit") : "" }}</div>'))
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
