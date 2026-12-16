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
use Filament\Schemas\Components\Tabs;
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
            ->stackedOnMobile() // phones / tablets: first columns + the rest folded under the row (classes below)
            ->filtersLayout(FiltersLayout::AboveContentCollapsible)
            ->deferFilters(false) // a filter applies as soon as it is changed: no Apply filters button
            ->filtersTriggerAction(fn (Action $action) => $action->button()->label('Filters'))
            ->extraAttributes(['x-init' => "areFiltersOpen = window.matchMedia('(min-width: 48rem)').matches", 'class' => implode(' ', [
                // Filament's own trigger (under the filters) is replaced by the toolbar button (render hook below);
                // a folded filter box takes no room; the toolbar shows whenever it holds that button
                '[&_.fi-ta-filters-above-content-ctn>.fi-ta-filters-trigger-action-ctn]:hidden',
                '[&_.fi-ta-filters-above-content-ctn:not(.fi-open)]:hidden',
                'md:[&_[data-filters-toggle]]:hidden md:[&_.fi-ta-filters-above-content-ctn]:grid! md:[&_.fi-ta-filters-above-content-ctn>.fi-ta-filters]:grid!',
                'max-md:[&_.fi-ta-header-toolbar:has([data-filters-toggle])]:flex! [&_.fi-ta-header-toolbar>div:not(.fi-ta-actions)]:ms-auto [&_.fi-ta-header-toolbar>.fi-ta-actions:empty+[data-filters-toggle]]:ms-auto',
                // from md up the filters use the full width and the toolbar (search, columns) sits in the last filter
                // row's right-hand end, which an empty ::after box keeps free (a full last row gets a new row for it).
                // The Apply filters button moves into the toolbar, left of the search (render hook below; a wider box kept free);
                // the table's heading / Export keep their own row
                'md:[&_.fi-ta-header-ctn:has(.fi-ta-filters-above-content-ctn)]:flex md:[&_.fi-ta-header-ctn]:flex-wrap md:[&_.fi-ta-header-ctn]:items-end',
                'md:[&_.fi-ta-header-ctn>.fi-ta-header]:basis-full md:[&_.fi-ta-filters-above-content-ctn]:min-w-0 md:[&_.fi-ta-filters-above-content-ctn]:basis-full md:[&_.fi-ta-filters-above-content-ctn]:border-b-0',
                'md:[&_.fi-ta-header-ctn:has(.fi-ta-filters-above-content-ctn)>.fi-ta-header-toolbar]:absolute md:[&_.fi-ta-header-ctn:has(.fi-ta-filters-above-content-ctn)>.fi-ta-header-toolbar]:end-0 md:[&_.fi-ta-header-ctn:has(.fi-ta-filters-above-content-ctn)>.fi-ta-header-toolbar]:bottom-0 md:[&_.fi-ta-header-ctn:has(.fi-ta-filters-above-content-ctn)>.fi-ta-header-toolbar]:border-b-0',
                'md:[&_.fi-ta-header-ctn:has(.fi-ta-filters-above-content-ctn)>.fi-ta-header-toolbar]:ps-0 md:[&_.fi-ta-header-ctn:has(.fi-ta-filters-above-content-ctn)>.fi-ta-header-toolbar]:pb-3',
                // short filter boxes: from md up the filters are a wrapping line of 13rem boxes (a From / Until pair: 18rem), not
                // full-width grid columns; the ::after box keeps the line's right-hand end free for the toolbar
                'md:[&_.fi-ta-filters>.fi-sc]:flex md:[&_.fi-ta-filters>.fi-sc]:flex-wrap md:[&_.fi-ta-filters>.fi-sc]:items-end md:[&_.fi-ta-filters>.fi-sc>.fi-grid-col]:w-52 md:[&_.fi-ta-filters>.fi-sc>.fi-grid-col:has(.fi-grid-col+.fi-grid-col)]:w-72 md:[&_.fi-ta-filters>.fi-sc>.fi-grid-col:has(.fi-grid-col+.fi-grid-col)_.fi-sc]:grid-cols-2',
                "md:[&_.fi-ta-header-ctn:has(>.fi-ta-header-toolbar)_.fi-ta-filters>.fi-sc]:after:content-[''] md:[&_.fi-ta-header-ctn:has(>.fi-ta-header-toolbar)_.fi-ta-filters>.fi-sc]:after:min-h-9.5 md:[&_.fi-ta-header-ctn:has(>.fi-ta-header-toolbar)_.fi-ta-filters>.fi-sc]:after:ms-auto md:[&_.fi-ta-header-ctn:has(>.fi-ta-header-toolbar)_.fi-ta-filters>.fi-sc]:after:flex-none md:[&_.fi-ta-header-ctn:has(>.fi-ta-header-toolbar)_.fi-ta-filters:not(:has(>.fi-ta-filters-actions-ctn))>.fi-sc]:after:w-72 md:[&_.fi-ta-header-ctn:has(>.fi-ta-header-toolbar)_.fi-ta-filters:has(>.fi-ta-filters-actions-ctn)>.fi-sc]:after:w-[27rem]",
                'md:[&_.fi-ta-filters>.fi-ta-filters-actions-ctn]:hidden',
                // a long table fits the screen: rows scroll inside it under a fixed column header, pagination in
                // view (tablet / desktop on screens at least 860 px high: on a shorter one, e.g. 1366 x 768, the open filters
                // would leave room for only a row or two, so there the table has its full height and the page scrolls;
                // phones while the filters are folded). tall / short are variants from the panel theme
                'tall:md:[&_.fi-ta-main]:flex tall:md:[&_.fi-ta-main]:max-h-[calc(100dvh-5rem)]',
                'max-md:[&_.fi-ta-main:not(:has(.fi-ta-filters-above-content-ctn.fi-open))]:flex max-md:[&_.fi-ta-main:not(:has(.fi-ta-filters-above-content-ctn.fi-open))]:max-h-[calc(100dvh-5rem)]',
                '[&_.fi-ta-main]:flex-col [&_.fi-ta-main>*]:shrink-0 [&_.fi-ta-main>.fi-ta-content-ctn]:shrink [&_.fi-ta-main>.fi-ta-content-ctn]:min-h-0 [&_.fi-ta-main>.fi-ta-content-ctn]:overflow-y-auto',
                '[&_.fi-ta-table>thead_th]:sticky [&_.fi-ta-table>thead_th]:top-0 [&_.fi-ta-table>thead_th]:z-[2] [&_.fi-ta-table>thead_th]:bg-gray-50',
                'dark:[&_.fi-ta-table>thead_th]:bg-[color-mix(in_oklab,var(--color-white)_5%,var(--gray-900))]',
                // filters + toolbar stay under the header bar while the page scrolls (tablet / desktop)
                'tall:md:[&_.fi-ta-header-ctn]:sticky tall:md:[&_.fi-ta-header-ctn]:top-16 short:md:[&_.fi-ta-header-ctn]:relative [&_.fi-ta-header-ctn]:z-10 [&_.fi-ta-header-ctn]:rounded-t-xl [&_.fi-ta-header-ctn]:bg-white dark:[&_.fi-ta-header-ctn]:bg-gray-900',
                // phones and tablets (up to 1024 px): the first columns stay columns under their headers (3 on phones, 5 on tablets,
                // + the checkbox); the other fields fold under the row as label: value lines. A round
                // + / − on the row's first field opens / folds them (folded by default; the click handler is the BODY_END script
                // below). The table is a CSS grid and its rows are subgrids, so the columns line up like a real table.
                // rt-* are Tailwind variants from the panel theme (resources/css/app.css)
                'max-lg:rt-table:grid max-lg:rt-n1:grid-cols-[min-content_auto_max-content] max-lg:rt-n2:grid-cols-[min-content_repeat(2,auto)_max-content]',
                'max-sm:rt-n3up:grid-cols-[min-content_repeat(3,auto)_max-content] sm:max-lg:rt-n3:grid-cols-[min-content_repeat(3,auto)_max-content]',
                'sm:max-lg:rt-n4:grid-cols-[min-content_repeat(4,auto)_max-content] sm:max-lg:rt-n5up:grid-cols-[min-content_repeat(5,auto)_max-content]',
                'max-lg:rt-section:col-span-full max-lg:rt-section:grid max-lg:rt-section:grid-cols-subgrid max-lg:rt-tr:col-span-full max-lg:rt-tbody:whitespace-normal',
                // the column header row instead of Filament's Sort by box; it stays on top while the rows scroll
                'max-lg:rt-sort-row:hidden max-lg:rt-thead:sticky max-lg:rt-thead:top-0 max-lg:rt-thead:z-[2] max-lg:rt-head-row:grid max-lg:rt-head-row:grid-cols-subgrid max-lg:rt-head-row:items-center max-lg:rt-head-row:bg-gray-50 dark:max-lg:rt-head-row:bg-[color-mix(in_oklab,var(--color-white)_5%,var(--gray-900))] max-lg:rt-row:grid max-lg:rt-row:grid-cols-subgrid max-lg:rt-row:items-center max-lg:rt-row:py-0',
                'max-lg:rt-col-1:col-start-2 max-lg:rt-col-1:row-start-1 max-lg:rt-col-1:block max-lg:rt-col-2:col-start-3 max-lg:rt-col-2:row-start-1 max-lg:rt-col-2:block max-lg:rt-col-3:col-start-4 max-lg:rt-col-3:row-start-1 max-lg:rt-col-3:block sm:max-lg:rt-col-4:col-start-5 sm:max-lg:rt-col-4:row-start-1 sm:max-lg:rt-col-4:block sm:max-lg:rt-col-5:col-start-6 sm:max-lg:rt-col-5:row-start-1 sm:max-lg:rt-col-5:block',
                'max-sm:rt-th-more-3:hidden sm:max-lg:rt-th-more-5:hidden max-sm:rt-more-3:hidden sm:max-lg:rt-more-5:hidden max-sm:rt-main-label-3:hidden sm:max-lg:rt-main-label-5:hidden',
                'max-sm:rt-main-3:px-2 sm:max-lg:rt-main-5:px-0 max-sm:rt-th-actions:hidden sm:max-lg:rt-th-actions:col-end-[-1] sm:max-lg:rt-th-actions:row-start-1 sm:max-lg:rt-th-actions:block',
                'max-lg:rt-select:static max-lg:rt-select:col-start-1 max-lg:rt-select:row-start-1 max-lg:rt-select:block max-lg:rt-select:w-auto max-lg:rt-select:py-0 max-lg:rt-select:ps-3 max-lg:rt-select:pe-0',
                // the row's action buttons: a last column on tablets; on phones a line under the open row, after its fields
                'sm:max-lg:rt-actions:col-end-[-1] sm:max-lg:rt-actions:row-start-1 sm:max-lg:rt-actions:block sm:max-lg:rt-actions:py-0 sm:max-lg:rt-actions:ps-0 sm:max-lg:rt-actions:pe-2 sm:max-lg:rt-actions-box:w-auto sm:max-lg:rt-actions-box:flex-wrap sm:max-lg:rt-actions-box:max-w-29 sm:max-lg:rt-actions-box:justify-end sm:max-lg:rt-actions-box:gap-0.5',
                'max-sm:rt-actions-closed:hidden max-sm:rt-actions-open:col-span-full max-sm:rt-actions-open:block max-sm:rt-actions-open:border-t max-sm:rt-actions-open:border-gray-200 max-sm:rt-actions-open:bg-gray-50 max-sm:rt-actions-open:px-4 max-sm:rt-actions-open:py-1 max-sm:rt-actions-open:dark:border-white/5 max-sm:rt-actions-open:dark:bg-white/5 max-sm:rt-actions-box:w-full max-sm:rt-actions-box:flex-wrap max-sm:rt-actions-box:justify-start max-sm:rt-actions-box:gap-1',
                // the fields under an open row: label on the left, value beside it
                // (w-0 + min-w-full: an unfolded line never widens the grid columns, so a long value wraps instead of squeezing the columns above it)
                'max-sm:rt-open-more-3:w-0 sm:max-lg:rt-open-more-5:w-0 max-sm:rt-open-more-3:min-w-full sm:max-lg:rt-open-more-5:min-w-full',
                'max-sm:rt-open-more-3:flex sm:max-lg:rt-open-more-5:flex max-sm:rt-open-more-3:col-span-full sm:max-lg:rt-open-more-5:col-span-full max-sm:rt-open-more-3:items-baseline sm:max-lg:rt-open-more-5:items-baseline max-sm:rt-open-more-3:gap-3 sm:max-lg:rt-open-more-5:gap-3 max-sm:rt-open-more-3:border-t sm:max-lg:rt-open-more-5:border-t max-sm:rt-open-more-3:border-gray-200 sm:max-lg:rt-open-more-5:border-gray-200 max-sm:rt-open-more-3:bg-gray-50 sm:max-lg:rt-open-more-5:bg-gray-50 max-sm:rt-open-more-3:px-4 sm:max-lg:rt-open-more-5:px-4 max-sm:rt-open-more-3:py-1 sm:max-lg:rt-open-more-5:py-1 max-sm:rt-open-more-3:dark:border-white/5 sm:max-lg:rt-open-more-5:dark:border-white/5 max-sm:rt-open-more-3:dark:bg-white/5 sm:max-lg:rt-open-more-5:dark:bg-white/5',
                'max-sm:rt-open-more-label-3:block sm:max-lg:rt-open-more-label-5:block max-sm:rt-open-more-label-3:w-28 sm:max-lg:rt-open-more-label-5:w-28 max-sm:rt-open-more-label-3:shrink-0 sm:max-lg:rt-open-more-label-5:shrink-0 max-sm:rt-open-more-label-3:pt-0 sm:max-lg:rt-open-more-label-5:pt-0 max-sm:rt-open-more-label-3:text-xs sm:max-lg:rt-open-more-label-5:text-xs max-sm:rt-open-more-label-3:tracking-wide sm:max-lg:rt-open-more-label-5:tracking-wide max-sm:rt-open-more-label-3:uppercase sm:max-lg:rt-open-more-label-5:uppercase max-sm:rt-open-more-label-3:text-start sm:max-lg:rt-open-more-label-5:text-start max-sm:rt-open-more-content-3:min-w-0 sm:max-lg:rt-open-more-content-5:min-w-0 max-sm:rt-open-more-content-3:flex-1 sm:max-lg:rt-open-more-content-5:flex-1 max-sm:rt-open-more-content-3:[&_.fi-ta-text]:text-start sm:max-lg:rt-open-more-content-5:[&_.fi-ta-text]:text-start',
                // phones: no sort arrow beside a header until that column is the sorted one (room for the header text)
                'max-sm:[&_.fi-ta-table-stacked-on-mobile_th:not(.fi-ta-header-cell-sorted)_.fi-ta-header-cell-sort-btn>.fi-icon]:hidden',
                // the + / − (only on rows that have fields to unfold)
                'max-sm:rt-head-3:relative sm:max-lg:rt-head-5:relative max-sm:rt-head-3:cursor-pointer sm:max-lg:rt-head-5:cursor-pointer max-sm:rt-head-3:ps-11 sm:max-lg:rt-head-5:ps-11 max-sm:rt-head-3:before:absolute sm:max-lg:rt-head-5:before:absolute max-sm:rt-head-3:before:start-3 sm:max-lg:rt-head-5:before:start-3 max-sm:rt-head-3:before:top-1/2 sm:max-lg:rt-head-5:before:top-1/2 max-sm:rt-head-3:before:-translate-y-1/2 sm:max-lg:rt-head-5:before:-translate-y-1/2',
                'max-sm:rt-head-3:before:grid sm:max-lg:rt-head-5:before:grid max-sm:rt-head-3:before:size-5 sm:max-lg:rt-head-5:before:size-5 max-sm:rt-head-3:before:place-items-center sm:max-lg:rt-head-5:before:place-items-center max-sm:rt-head-3:before:rounded-full sm:max-lg:rt-head-5:before:rounded-full max-sm:rt-head-3:before:bg-gray-950 sm:max-lg:rt-head-5:before:bg-gray-950 max-sm:rt-head-3:before:text-sm sm:max-lg:rt-head-5:before:text-sm max-sm:rt-head-3:before:leading-none sm:max-lg:rt-head-5:before:leading-none max-sm:rt-head-3:before:font-bold sm:max-lg:rt-head-5:before:font-bold max-sm:rt-head-3:before:text-white sm:max-lg:rt-head-5:before:text-white',
                'max-sm:rt-head-3:dark:before:bg-white sm:max-lg:rt-head-5:dark:before:bg-white max-sm:rt-head-3:dark:before:text-gray-950 sm:max-lg:rt-head-5:dark:before:text-gray-950 max-sm:rt-th-head-3:ps-11 sm:max-lg:rt-th-head-5:ps-11',
                "max-sm:rt-head-3:before:content-['+'] sm:max-lg:rt-head-5:before:content-['+'] max-lg:rt-open-head:before:content-['−']!",
                // compact filter area: about half Filament's spacing (padding 8-12 px, 12 px between filter rows,
                // 4 px between a label and its box)
                '[&_.fi-ta-header]:py-2 [&_.fi-ta-filters-above-content-ctn]:py-3 [&_.fi-ta-filters]:gap-y-2',
                '[&_.fi-ta-filters_.fi-sc]:gap-x-4 [&_.fi-ta-filters_.fi-sc]:gap-y-3 [&_.fi-ta-filters_.fi-fo-field]:gap-y-1',
                '[&_.fi-ta-header-toolbar]:py-2',
                // a switch / checkbox filter (label beside it, not above) sits level with the input boxes of its row
                '[&_.fi-ta-filters_:is(.fi-grid-col,.fi-sc-component):has(.fi-fo-toggle,.fi-checkbox-input)]:flex [&_.fi-ta-filters_:is(.fi-grid-col,.fi-sc-component):has(.fi-fo-toggle,.fi-checkbox-input)]:flex-col [&_.fi-ta-filters_:is(.fi-grid-col,.fi-sc-component):has(.fi-fo-toggle,.fi-checkbox-input)]:justify-end',
                '[&_.fi-ta-filters_.fi-fo-field:has(.fi-fo-toggle,.fi-checkbox-input)]:min-h-9.5 [&_.fi-ta-filters_.fi-fo-field:has(.fi-fo-toggle,.fi-checkbox-input)]:content-center',
                // no sideways scroll: at every width cell text wraps (Filament keeps it on one line from 640 px up) and, on phones /
                // tablets, a long value may break inside a word when the table is still too wide. Column headers never do: they wrap
                // between words only, so a column is at least as wide as its header's longest word
                '[&_.fi-ta-table>tbody]:whitespace-normal max-lg:[&_.fi-ta-table>tbody_.fi-ta-cell-content]:wrap-anywhere',
                '[&_.fi-ta-table>tbody_.fi-badge]:whitespace-normal', // a long badge wraps too
                // compact rows: 6 px above / below each value instead of Filament's 16 px
                '[&_.fi-ta-row_:is(.fi-ta-text,.fi-ta-icon,.fi-ta-select,.fi-ta-text-input,.fi-ta-toggle,.fi-ta-checkbox,.fi-ta-color,.fi-ta-image):not(.fi-inline)]:py-1.5',
                '[&_.fi-ta-row>.fi-ta-cell:not([class*=fi-ta-cell-])]:py-1.5',
            ])], merge: true));
        // Phone / tablet menu (the slide-in sidebar): a close (X) button at the top right, beside the logo.
        FilamentView::registerRenderHook(PanelsRenderHook::SIDEBAR_LOGO_AFTER, fn (): string => Blade::render(
            '<x-filament::icon-button color="gray" icon="heroicon-o-x-mark" icon-size="lg" label="Close menu" x-data="{}" x-on:click="$store.sidebar.close()" class="ms-auto lg:hidden" />'
        ));
        // Row details on phones / tablets: a tap on a row (its + / −, or any of its column cells outside a link / button /
        // input) opens or folds the fields under it. Open rows are remembered by their key and opened again after every
        // Livewire update.
        FilamentView::registerRenderHook(PanelsRenderHook::BODY_END, fn (): string => <<<'HTML'
            <script>
            (() => {
                if (window.litRowFold) return;
                window.litRowFold = true;
                const row = '.fi-ta-table-stacked-on-mobile > tbody > .fi-ta-row';
                const open = new Set();
                const key = (tr) => tr.getAttribute('wire:key');
                document.addEventListener('click', (e) => {
                    const el = e.target;
                    if (! (el instanceof Element) || window.matchMedia('(min-width: 64rem)').matches) return;
                    const td = el.closest(row + ' > td[class*="fi-ta-cell-"]');
                    // only the row's own line (the unfolded fields sit in later grid rows), and never a control in it
                    if (! td || getComputedStyle(td).gridRowStart !== '1') return;
                    if (el.closest('a, button, input, select, textarea, label, [role="button"], .fi-copyable')) return;
                    const tr = td.parentElement;
                    tr.toggleAttribute('data-open') ? open.add(key(tr)) : open.delete(key(tr));
                });
                const reopen = () => document.querySelectorAll(row)
                    .forEach((tr) => tr.toggleAttribute('data-open', open.has(key(tr))));
                document.addEventListener('livewire:init', () => Livewire.hook('morphed', reopen));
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
        // Tablet / desktop: the Apply filters button of a table with deferred filters sits in the toolbar, left of the
        // search (the filter row's right-hand end), instead of on a row of its own under the filters. Phones keep
        // Filament's own button under the filters.
        FilamentView::registerRenderHook(TablesRenderHook::TOOLBAR_SEARCH_BEFORE, function (): string {
            $lw = Livewire::current();
            if (! $lw instanceof HasTable || ! ($table = $lw->getTable())->isFilterable() || ! $table->hasDeferredFilters()
                || ! in_array($table->getFiltersLayout(), [FiltersLayout::AboveContent, FiltersLayout::AboveContentCollapsible], true)
                || ! ($apply = $table->getFiltersApplyAction())->isVisible()) {
                return '';
            }

            return '<span class="max-md:hidden">'.$apply->toHtml().'</span>';
        });
        // Phones / tablets: a form's tab bar wraps onto more lines instead of scrolling sideways.
        Tabs::configureUsing(fn (Tabs $tabs) => $tabs->extraAttributes(['class' => 'max-lg:[&_.fi-tabs]:flex-wrap max-lg:[&_.fi-tabs]:gap-y-1'], merge: true));
        // Filter dropdowns get their list with the page instead of fetching it when opened (no "Loading…");
        // filters that set their own modifyFormFieldUsing() add ->dynamicOptions(false) themselves.
        // Every dropdown, in every form and filter bar of the admin and the portal, has a search box: type to find an
        // option. A dropdown that must stay plain says ->searchable(false) itself (set after this default, so it wins).
        // ->dynamicOptions(false): the list comes with the page, so opening a dropdown never shows "Loading…" (no
        // request). Dropdowns filled from a relationship keep Filament's own rule.
        Select::configureUsing(fn (Select $select) => $select->searchable()->dynamicOptions(fn (Select $component) => $component->hasRelationship() ? null : false));
        // Dropdowns inside table rows (Order Qty in the Shop, the enquiry status) too.
        \Filament\Tables\Columns\SelectColumn::configureUsing(fn (\Filament\Tables\Columns\SelectColumn $column) => $column->native(false)->searchableOptions());
        // ->searchable() on the filter itself: a filter sets its dropdown's search from its own setting (off by default),
        // which would undo the Select default above. Yes/No filters (TernaryFilter) are select filters too.
        SelectFilter::configureUsing(fn (SelectFilter $filter) => $filter->searchable()->modifyFormFieldUsing(fn (Select $field) => $field->dynamicOptions(false)));
        // One date format everywhere: "08 Dec 2026" / "08 Dec 2026, 02:30 PM" (App\Support\DisplayDate),
        // on detail pages and in date pickers too (the browser's own picker shows its locale format).
        // Detail (view) pages on phones (under 768 px): each value directly after its label, on the same line (not under it).
        foreach ([\Filament\Infolists\Components\TextEntry::class, \Filament\Infolists\Components\IconEntry::class] as $entry) {
            $entry::configureUsing(fn ($e) => $e->extraEntryWrapperAttributes(['class' => 'max-md:flex max-md:items-start max-md:gap-x-3 max-md:[&>.fi-in-entry-content-col]:min-w-0 max-md:[&>.fi-in-entry-content-col]:flex-1'], merge: true));
        }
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
