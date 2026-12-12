<?php

namespace App\Providers;

use App\Feed\DatabaseFeed;
use App\Feed\DatabaseSnapshotStore;
use App\Feed\FeedRepository;
use App\Feed\ShopFeed;
use App\Feed\SnapshotStore;
use App\Filament\Auth\ThrottledLogin;
use App\Http\Responses\LoginResponse;
use App\Models\CompanyUser;
use App\Models\User;
use App\Support\Cart;
use App\Support\DisplayDate;
use Filament\Actions\Action;
use Filament\Actions\Exports\Models\Export;
use Filament\Actions\Imports\Models\Import;
use Filament\Forms\Components\DateTimePicker;
use Filament\Schemas\Schema;
use Filament\Support\Facades\FilamentView;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Table;
use Filament\Tables\View\TablesRenderHook;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use Livewire\Livewire;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(SnapshotStore::class);
        $this->app->singleton(FeedRepository::class);
        // customer Shop / cart / checkout: products and stock from the database tables
        $this->app->singleton(DatabaseSnapshotStore::class);
        $this->app->singleton(DatabaseFeed::class);
        $this->app->when(Cart::class)->needs(FeedRepository::class)->give(fn () => ShopFeed::repo());
        // after login: dealers land on Products, admins on their dashboard
        $this->app->bind(\Filament\Auth\Http\Responses\Contracts\LoginResponse::class, LoginResponse::class);
    }

    public function boot(): void
    {
        // Live: build every link from the real domain without /public (the code sits one level above
        // public/, so a request to /public/... would otherwise keep /public in every link it builds).
        // Only when APP_URL is this same site (web) or for cron / queue jobs (console), so a wrong
        // APP_URL can never send visitors to another domain.
        $root = $this->app->isProduction() ? self::rootUrl((string) config('app.url')) : null;
        if ($root && ($this->app->runningInConsole() || parse_url($root, PHP_URL_HOST) === request()->getHost())) {
            URL::forceRootUrl($root);
            URL::forceScheme((string) parse_url($root, PHP_URL_SCHEME) ?: 'https');
        }

        /*
         * Standard columns on every business table (PLAN §4.1):
         * is_active, created_by/updated_by/deleted_by, timestamps, soft deletes.
         */
        Blueprint::macro('auditColumns', function () {
            /** @var Blueprint $this */
            $this->boolean('is_active')->default(true)->index();
            $this->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $this->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $this->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $this->timestamps();
            $this->softDeletes();
        });

        // Every table, in both panels: sortable columns + pagination (PLAN §8 "a list with search,
        // filters, sorting"). Columns that aren't plain DB columns get a custom ->sortable(query: …);
        // custom-data tables (feed browser, my fields) sort and paginate inside their records() closure.
        Table::configureUsing(fn (Table $table) => $table
            ->paginated([10, 25, 50, 100, 250])
            ->defaultPaginationPageOption(25)
            ->extremePaginationLinks()
            ->defaultDateDisplayFormat(DisplayDate::DATE)
            ->defaultDateTimeDisplayFormat(DisplayDate::DATETIME)
            ->defaultTimeDisplayFormat(DisplayDate::TIME)
            // Filters above the table, open on every page load. Phones: a Filters button in the toolbar row (next to
            // Export / search / columns) folds them away and back; tablet / desktop: always open, no button. Tailwind:
            ->filtersLayout(FiltersLayout::AboveContentCollapsible)
            ->filtersTriggerAction(fn (Action $action) => $action->button()->label('Filters'))
            ->extraAttributes(['x-init' => 'areFiltersOpen = true', 'class' => implode(' ', [
                // Filament's own trigger (under the filters) is replaced by the toolbar button (render hook below);
                // a folded filter box takes no room; the toolbar shows whenever it holds that button
                '[&_.fi-ta-filters-above-content-ctn>.fi-ta-filters-trigger-action-ctn]:hidden',
                '[&_.fi-ta-filters-above-content-ctn:not(.fi-open)]:hidden',
                'md:[&_[data-filters-toggle]]:hidden md:[&_.fi-ta-filters-above-content-ctn]:grid! md:[&_.fi-ta-filters-above-content-ctn>.fi-ta-filters]:grid!',
                'max-md:[&_.fi-ta-header-toolbar:has([data-filters-toggle])]:flex! [&_.fi-ta-header-toolbar>div:not(.fi-ta-actions)]:ms-auto [&_.fi-ta-header-toolbar>.fi-ta-actions:empty+[data-filters-toggle]]:ms-auto',
                // from md up the toolbar (search, columns, Filters) sits on the filter row's right;
                // the table's heading / Export keep their own row
                'md:[&_.fi-ta-header-ctn:has(.fi-ta-filters-above-content-ctn)]:flex md:[&_.fi-ta-header-ctn]:flex-wrap md:[&_.fi-ta-header-ctn]:items-end',
                'md:[&_.fi-ta-header-ctn>.fi-ta-header]:basis-full md:[&_.fi-ta-filters-above-content-ctn]:min-w-0 md:[&_.fi-ta-filters-above-content-ctn]:flex-1 md:[&_.fi-ta-filters-above-content-ctn]:border-b-0',
                'md:[&_.fi-ta-header-ctn:has(.fi-ta-filters-above-content-ctn)>.fi-ta-header-toolbar]:ms-auto md:[&_.fi-ta-header-ctn:has(.fi-ta-filters-above-content-ctn)>.fi-ta-header-toolbar]:border-b-0',
                'md:[&_.fi-ta-header-ctn:has(.fi-ta-filters-above-content-ctn)>.fi-ta-header-toolbar]:ps-0 md:[&_.fi-ta-header-ctn:has(.fi-ta-filters-above-content-ctn)>.fi-ta-header-toolbar]:pb-4',
                // a long table fits the screen: rows scroll inside it under a fixed column header, pagination in
                // view (tablet / desktop always; phones while the filters are folded)
                'md:[&_.fi-ta-main]:flex md:[&_.fi-ta-main]:max-h-[calc(100dvh-5rem)]',
                'max-md:[&_.fi-ta-main:not(:has(.fi-ta-filters-above-content-ctn.fi-open))]:flex max-md:[&_.fi-ta-main:not(:has(.fi-ta-filters-above-content-ctn.fi-open))]:max-h-[calc(100dvh-5rem)]',
                '[&_.fi-ta-main]:flex-col [&_.fi-ta-main>*]:shrink-0 [&_.fi-ta-main>.fi-ta-content-ctn]:shrink [&_.fi-ta-main>.fi-ta-content-ctn]:min-h-0 [&_.fi-ta-main>.fi-ta-content-ctn]:overflow-y-auto',
                '[&_.fi-ta-table>thead_th]:sticky [&_.fi-ta-table>thead_th]:top-0 [&_.fi-ta-table>thead_th]:z-[2] [&_.fi-ta-table>thead_th]:bg-gray-50',
                'dark:[&_.fi-ta-table>thead_th]:bg-[color-mix(in_oklab,var(--color-white)_5%,var(--gray-900))]',
                // filters + toolbar stay under the header bar while the page scrolls (tablet / desktop)
                'md:[&_.fi-ta-header-ctn]:sticky md:[&_.fi-ta-header-ctn]:top-16 [&_.fi-ta-header-ctn]:z-10 [&_.fi-ta-header-ctn]:rounded-t-xl [&_.fi-ta-header-ctn]:bg-white dark:[&_.fi-ta-header-ctn]:bg-gray-900',
                // the fold bar at the top (render hook below): unticked = the whole table folds to that bar
                '[&:has([data-table-fold]_input:not(:checked))_.fi-ta-main>:not(.fi-ta-header-ctn)]:hidden!',
                '[&:has([data-table-fold]_input:not(:checked))_.fi-ta-header-ctn>:not([data-table-fold])]:hidden!',
                '[&_.fi-ta-header-ctn[style*=\'display:_none\']:has([data-table-fold])]:block! [&_[data-table-fold]]:basis-full [&:has([data-table-fold]_input:not(:checked))_[data-table-fold]]:border-b-0',
                // compact rows: 6 px above / below each value instead of Filament's 16 px
                '[&_.fi-ta-row_:is(.fi-ta-text,.fi-ta-icon,.fi-ta-select,.fi-ta-text-input,.fi-ta-toggle,.fi-ta-checkbox,.fi-ta-color,.fi-ta-image):not(.fi-inline)]:py-1.5',
                '[&_.fi-ta-row>.fi-ta-cell:not([class*=fi-ta-cell-])]:py-1.5',
            ])], merge: true));
        // Every table folds like an accordion: a bar at the top of the table card (open by default; Collapse folds
        // the whole table to this bar, Expand opens it). The state is a checkbox Livewire leaves alone (wire:ignore),
        // so it survives filtering / paging; the folding itself is Tailwind classes on the table (above).
        FilamentView::registerRenderHook(TablesRenderHook::HEADER_BEFORE, fn (): string => '<div data-table-fold wire:ignore class="border-b border-gray-200 dark:border-white/10">'
            .'<label class="flex cursor-pointer select-none items-center justify-end gap-1.5 px-4 py-2 text-sm font-medium text-gray-500 hover:text-gray-950 sm:px-6 dark:text-gray-400 dark:hover:text-white">'
            .'<input type="checkbox" checked class="peer sr-only" aria-label="Show the table">'
            .'<span class="hidden peer-checked:inline">Collapse</span><span class="peer-checked:hidden">Expand</span>'
            .'<svg class="size-5 transition-transform peer-checked:rotate-180" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd"/></svg>'
            .'</label></div>');
        // The Filters button at the end of every filterable table's toolbar row (Filament's own trigger action,
        // with the number of filters in use); it opens / folds the filters above the table.
        FilamentView::registerRenderHook(TablesRenderHook::TOOLBAR_END, function (): string {
            $lw = Livewire::current();
            if (! $lw instanceof HasTable || ! ($table = $lw->getTable())->isFilterable()
                || ! in_array($table->getFiltersLayout(), [FiltersLayout::AboveContent, FiltersLayout::AboveContentCollapsible], true)) {
                return '';
            }
            $count = $table->getActiveFiltersCount();

            return '<span data-filters-toggle x-on:click="areFiltersOpen = ! areFiltersOpen">'
                .$table->getFiltersTriggerAction()->badge($count ?: null)->toHtml().'</span>';
        });
        // One date format everywhere: "08 Dec 2026" / "08 Dec 2026, 02:30 PM" (App\Support\DisplayDate),
        // on detail pages and in date pickers too (the browser's own picker shows its locale format).
        Schema::configureUsing(fn (Schema $schema) => $schema
            ->defaultDateDisplayFormat(DisplayDate::DATE)
            ->defaultDateTimeDisplayFormat(DisplayDate::DATETIME)
            ->defaultTimeDisplayFormat(DisplayDate::TIME));
        DateTimePicker::configureUsing(fn (DateTimePicker $picker) => $picker // DatePicker too
            ->native(false)
            ->defaultDateDisplayFormat(DisplayDate::DATE)
            ->defaultDateTimeDisplayFormat(DisplayDate::DATETIME)
            ->defaultDateTimeWithSecondsDisplayFormat(DisplayDate::DATETIME_SECONDS)
            ->defaultTimeDisplayFormat(DisplayDate::TIME)
            ->defaultTimeWithSecondsDisplayFormat(DisplayDate::TIME_SECONDS));
        foreach ([TextColumn::class, IconColumn::class, ToggleColumn::class] as $column) {
            // wrapHeader: long headers break onto two lines instead of widening the table
            $column::configureUsing(fn ($c) => $c->sortable()->wrapHeader());
        }

        // Admin users AND portal users can run Filament exports/imports.
        Export::polymorphicUserRelationship();
        Import::polymorphicUserRelationship();

        // Strong password policy (no 2FA in Phase 1, §11).
        Password::defaults(fn () => app()->isProduction()
            ? Password::min(10)->letters()->mixedCase()->numbers()->symbols()->uncompromised()
            : Password::min(8));

        // Record last login (admin + portal); portal logins also go to the activity log (§8.4).
        // a password reset unlocks an account locked by too many failed logins
        Event::listen(PasswordReset::class, fn (PasswordReset $e) => ThrottledLogin::unlockAccount($e->user->email ?? null));

        Event::listen(Login::class, function (Login $e) {
            $user = $e->user;
            if ($user instanceof User || $user instanceof CompanyUser) {
                $user->forceFill(['last_login_at' => now(), 'last_login_ip' => request()?->ip()])->saveQuietly();
            }
            if ($user instanceof CompanyUser && ! session('impersonated_by')) {
                activity('Portal')->causedBy($user)->performedOn($user->company)->event('portal_login')
                    ->withProperties(['ip' => request()?->ip(), 'company_id' => $user->company_id])->log('Portal login');
            }
        });

        // Super Admin bypasses every permission check.
        Gate::before(fn ($user) => method_exists($user, 'hasRole') && $user->hasRole('super_admin') ? true : null);
    }

    /** APP_URL without a trailing /public ("https://api.hditsolutions.com/public/" -> "https://api.hditsolutions.com"). */
    public static function rootUrl(string $appUrl): ?string
    {
        $url = rtrim(trim($appUrl), '/');
        $url = (string) preg_replace('#/public$#i', '', $url);

        return filter_var($url, FILTER_VALIDATE_URL) ? $url : null;
    }
}
