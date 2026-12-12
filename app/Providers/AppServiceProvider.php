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
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;
use Filament\Support\Facades\FilamentView;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Filament\Tables\View\TablesRenderHook;
use Filament\View\PanelsRenderHook;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Blade;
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
            // Filters above the table. Phones: folded, the Filters button in the toolbar row (next to Export / search /
            // columns) opens / folds them; tablet / desktop: always open, no button. Tailwind classes:
            ->stackedOnMobile() // phones: each row as label: value lines
            ->filtersLayout(FiltersLayout::AboveContentCollapsible)
            ->filtersTriggerAction(fn (Action $action) => $action->button()->label('Filters'))
            ->extraAttributes(['x-init' => "areFiltersOpen = window.matchMedia('(min-width: 48rem)').matches", 'class' => implode(' ', [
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
                'md:[&_.fi-ta-header-ctn:has(.fi-ta-filters-above-content-ctn)>.fi-ta-header-toolbar]:ps-0 md:[&_.fi-ta-header-ctn:has(.fi-ta-filters-above-content-ctn)>.fi-ta-header-toolbar]:pb-3',
                // a long table fits the screen: rows scroll inside it under a fixed column header, pagination in
                // view (tablet / desktop always; phones while the filters are folded)
                'md:[&_.fi-ta-main]:flex md:[&_.fi-ta-main]:max-h-[calc(100dvh-5rem)]',
                'max-md:[&_.fi-ta-main:not(:has(.fi-ta-filters-above-content-ctn.fi-open))]:flex max-md:[&_.fi-ta-main:not(:has(.fi-ta-filters-above-content-ctn.fi-open))]:max-h-[calc(100dvh-5rem)]',
                '[&_.fi-ta-main]:flex-col [&_.fi-ta-main>*]:shrink-0 [&_.fi-ta-main>.fi-ta-content-ctn]:shrink [&_.fi-ta-main>.fi-ta-content-ctn]:min-h-0 [&_.fi-ta-main>.fi-ta-content-ctn]:overflow-y-auto',
                '[&_.fi-ta-table>thead_th]:sticky [&_.fi-ta-table>thead_th]:top-0 [&_.fi-ta-table>thead_th]:z-[2] [&_.fi-ta-table>thead_th]:bg-gray-50',
                'dark:[&_.fi-ta-table>thead_th]:bg-[color-mix(in_oklab,var(--color-white)_5%,var(--gray-900))]',
                // filters + toolbar stay under the header bar while the page scrolls (tablet / desktop)
                'md:[&_.fi-ta-header-ctn]:sticky md:[&_.fi-ta-header-ctn]:top-16 [&_.fi-ta-header-ctn]:z-10 [&_.fi-ta-header-ctn]:rounded-t-xl [&_.fi-ta-header-ctn]:bg-white dark:[&_.fi-ta-header-ctn]:bg-gray-900',
                // tablets (640-1023 px) too: Filament stacks rows only below 640 px, so its phone layout is kept up to 1024 px
                'sm:max-lg:[&_.fi-ta-table-stacked-on-mobile]:block sm:max-lg:[&_.fi-ta-table-stacked-on-mobile>thead]:block sm:max-lg:[&_.fi-ta-table-stacked-on-mobile>thead:not(:has(.fi-ta-table-stacked-header-row))]:hidden',
                'sm:max-lg:[&_.fi-ta-table-stacked-on-mobile>thead>tr:not(.fi-ta-table-stacked-header-row)]:hidden sm:max-lg:[&_.fi-ta-table-stacked-header-row]:table-row',
                'sm:max-lg:[&_.fi-ta-table-stacked-on-mobile>tbody]:block sm:max-lg:[&_.fi-ta-table-stacked-on-mobile>tbody]:whitespace-normal sm:max-lg:[&_.fi-ta-table-stacked-on-mobile>tbody>tr]:relative sm:max-lg:[&_.fi-ta-table-stacked-on-mobile>tbody>tr]:block sm:max-lg:[&_.fi-ta-table-stacked-on-mobile>tbody>tr]:py-2',
                'sm:max-lg:[&_.fi-ta-table-stacked-on-mobile>tbody>tr>.fi-ta-selection-cell]:absolute sm:max-lg:[&_.fi-ta-table-stacked-on-mobile>tbody>tr>.fi-ta-selection-cell]:end-4 sm:max-lg:[&_.fi-ta-table-stacked-on-mobile>tbody>tr>.fi-ta-selection-cell]:top-0 sm:max-lg:[&_.fi-ta-table-stacked-on-mobile>tbody>tr>.fi-ta-selection-cell]:w-auto',
                'sm:max-lg:[&_.fi-ta-table-stacked-on-mobile>tbody>tr>.fi-ta-cell:not(.fi-ta-selection-cell)]:block sm:max-lg:[&_.fi-ta-table-stacked-on-mobile>tbody>tr>.fi-ta-cell:not(.fi-ta-selection-cell)]:px-4 sm:max-lg:[&_.fi-ta-table-stacked-on-mobile>tbody>tr>.fi-ta-cell>.fi-ta-cell-label]:block',
                'sm:max-lg:[&_.fi-ta-table-stacked-on-mobile>tbody>tr>.fi-ta-cell:has(.fi-ta-actions)]:py-2 sm:max-lg:[&_.fi-ta-table-stacked-on-mobile>tbody>tr>.fi-ta-cell>.fi-ta-actions]:w-full sm:max-lg:[&_.fi-ta-table-stacked-on-mobile>tbody>tr>.fi-ta-cell>.fi-ta-actions]:flex-wrap sm:max-lg:[&_.fi-ta-table-stacked-on-mobile>tbody>tr>.fi-ta-cell>.fi-ta-actions]:justify-start',
                // phones and tablets: rows stack (label: value) and fold like an accordion: a round − / + on the row's first field
                // folds the row to that field (open by default; the click handler is the BODY_END script below).
                // row-head / row-folded-* are Tailwind variants from the panel theme (resources/css/filament/admin/theme.css)
                'max-lg:row-head:relative max-lg:row-head:cursor-pointer max-lg:row-head:ps-12',
                'max-lg:row-head:before:absolute max-lg:row-head:before:start-3 max-lg:row-head:before:top-1/2 max-lg:row-head:before:-translate-y-1/2',
                'max-lg:row-head:before:grid max-lg:row-head:before:size-6 max-lg:row-head:before:place-items-center max-lg:row-head:before:rounded-full',
                'max-lg:row-head:before:bg-gray-950 max-lg:row-head:before:text-base max-lg:row-head:before:leading-none max-lg:row-head:before:font-bold max-lg:row-head:before:text-white',
                'dark:max-lg:row-head:before:bg-white dark:max-lg:row-head:before:text-gray-950',
                "max-lg:row-head:before:content-['−'] max-lg:row-folded-head:before:content-['+'] max-lg:row-folded-rest:hidden!",
                // compact filter area: about half Filament's spacing (padding 8-12 px, 12 px between filter rows,
                // 4 px between a label and its box)
                '[&_.fi-ta-header]:py-2 [&_.fi-ta-filters-above-content-ctn]:py-3 [&_.fi-ta-filters]:gap-y-2',
                '[&_.fi-ta-filters_.fi-sc]:gap-x-4 [&_.fi-ta-filters_.fi-sc]:gap-y-3 [&_.fi-ta-filters_.fi-fo-field]:gap-y-1',
                '[&_.fi-ta-header-toolbar]:py-2',
                // a switch / checkbox filter (label beside it, not above) sits level with the input boxes of its row
                '[&_.fi-ta-filters_:is(.fi-grid-col,.fi-sc-component):has(.fi-fo-toggle,.fi-checkbox-input)]:flex [&_.fi-ta-filters_:is(.fi-grid-col,.fi-sc-component):has(.fi-fo-toggle,.fi-checkbox-input)]:flex-col [&_.fi-ta-filters_:is(.fi-grid-col,.fi-sc-component):has(.fi-fo-toggle,.fi-checkbox-input)]:justify-end',
                '[&_.fi-ta-filters_.fi-fo-field:has(.fi-fo-toggle,.fi-checkbox-input)]:min-h-9.5 [&_.fi-ta-filters_.fi-fo-field:has(.fi-fo-toggle,.fi-checkbox-input)]:content-center',
                // compact rows: 6 px above / below each value instead of Filament's 16 px
                '[&_.fi-ta-row_:is(.fi-ta-text,.fi-ta-icon,.fi-ta-select,.fi-ta-text-input,.fi-ta-toggle,.fi-ta-checkbox,.fi-ta-color,.fi-ta-image):not(.fi-inline)]:py-1.5',
                '[&_.fi-ta-row>.fi-ta-cell:not([class*=fi-ta-cell-])]:py-1.5',
            ])], merge: true));
        // Phone / tablet menu (the slide-in sidebar): a close (X) button at the top right, beside the logo.
        FilamentView::registerRenderHook(PanelsRenderHook::SIDEBAR_LOGO_AFTER, fn (): string => Blade::render(
            '<x-filament::icon-button color="gray" icon="heroicon-o-x-mark" icon-size="lg" label="Close menu" x-data="{}" x-on:click="$store.sidebar.close()" class="ms-auto lg:hidden" />'
        ));
        // Row accordion on phones: a click on the − / + (the row's first field, outside its text / link) folds or
        // opens that row. Folded rows are remembered by their key and folded again after every Livewire update.
        FilamentView::registerRenderHook(PanelsRenderHook::BODY_END, fn (): string => <<<'HTML'
            <script>
            (() => {
                if (window.litRowFold) return;
                window.litRowFold = true;
                const head = '.fi-ta-table-stacked-on-mobile .fi-ta-row > td:nth-child(1 of [class*="fi-ta-cell-"])';
                const folded = new Set();
                const key = (tr) => tr.getAttribute('wire:key');
                document.addEventListener('click', (e) => {
                    const td = e.target;
                    if (! (td instanceof Element) || ! td.matches(head) || window.matchMedia('(min-width: 64rem)').matches) return;
                    const tr = td.parentElement;
                    tr.toggleAttribute('data-folded') ? folded.add(key(tr)) : folded.delete(key(tr));
                });
                const refold = () => document.querySelectorAll('.fi-ta-table-stacked-on-mobile .fi-ta-row')
                    .forEach((tr) => tr.toggleAttribute('data-folded', folded.has(key(tr))));
                document.addEventListener('livewire:init', () => Livewire.hook('morphed', refold));
            })();
            </script>
            HTML);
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
        // Filter dropdowns get their list with the page instead of fetching it when opened (no "Loading…");
        // filters that set their own modifyFormFieldUsing() add ->dynamicOptions(false) themselves.
        SelectFilter::configureUsing(fn (SelectFilter $filter) => $filter->modifyFormFieldUsing(fn (Select $field) => $field->dynamicOptions(false)));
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
