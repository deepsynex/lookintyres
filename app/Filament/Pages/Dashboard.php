<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\ActivityStats;
use App\Filament\Widgets\CatalogueStats;
use App\Filament\Widgets\CompanyStats;
use App\Filament\Widgets\EnquiryStats;
use App\Filament\Widgets\OrderStats;
use App\Filament\Widgets\StockHeldStats;
use App\Reports\UsageReport;
use App\Support\AdminAccess;
use App\Support\DisplayDate;
use App\Support\UserTime;
use Filament\Actions\Action;
use Filament\Pages\Dashboard as BaseDashboard;
use Illuminate\Support\Facades\File;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\XLSX\Writer;

/** Dashboard and reports (PLAN §7). No filter bar: the API usage widgets and the report cover the last 30 days, every company. */
class Dashboard extends BaseDashboard
{
    /**
     * Every widget shows only for the admin users with its section ticked (System → Admin users →
     * Edit; the Super Admin sees all): Orders, Stock on hold, Customers, Enquiries, Catalogue, Feed,
     * API usage, Activity, Database size.
     */
    public function getWidgets(): array
    {
        return [
            // Hidden from the dashboard for now (commented out, not deleted): "Stock on hold" (StockHeldStats),
            // "Scheduler last ran / Last build" (FeedHealth) and "Database size / API log rows" (DatabaseSize).
            // To show one again, put its class back in this list (FeedHealth and DatabaseSize: in AdminPanelProvider).
            OrderStats::class, /* StockHeldStats::class, */ CompanyStats::class, EnquiryStats::class, CatalogueStats::class,
            ...array_values(array_diff(parent::getWidgets(), [ActivityStats::class])),
            ActivityStats::class,
        ];
    }

    /** Shown when the admin user has no section ticked that has numbers on the dashboard. */
    public function getSubheading(): ?string
    {
        return $this->getVisibleWidgets() === [] ? 'Nothing to show here yet: ask the Super Admin to tick the sections you work with.' : null;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('exportReport')->label('Export report')->icon('heroicon-o-arrow-down-tray')->color('gray')
                // Button removed from the dashboard for now (code kept): to show it again, use
                // ->visible(fn () => AdminAccess::can('api_logs')) // the API usage report
                ->visible(false)
                ->action(function () {
                    $r = new UsageReport([]); // last 30 days, every company / endpoint / country
                    $dir = storage_path('app/private/exports');
                    File::ensureDirectoryExists($dir);
                    $path = $dir.'/usage_report_'.now()->format('Y-m-d_Hi').'.xlsx';
                    $w = new Writer;
                    $w->openToFile($path);
                    $w->getCurrentSheet()->setName('Filters applied');
                    foreach (['From' => DisplayDate::date($r->from), 'To' => DisplayDate::date($r->to), 'Company' => 'all', 'Endpoint' => 'all', 'Country' => 'all', 'Exported by' => auth()->user()?->email, 'Exported at' => UserTime::format(now()).' '.UserTime::zone()] as $k => $v) {
                        $w->addRow(Row::fromValues([$k, (string) $v]));
                    }
                    $sheets = [
                        'Per day' => [['date', 'calls', 'errors'], collect($r->perDay())->map(fn ($v, $d) => [$d, $v['calls'], $v['errors']])->values()->all()],
                        'Per company' => [['company', 'calls'], collect($r->topBy('company_id', 1000))->map(fn ($n, $k) => [$k, $n])->values()->all()],
                        'Endpoints' => [['endpoint', 'calls'], collect($r->topBy('endpoint', 100))->map(fn ($n, $k) => [$k, $n])->values()->all()],
                        'Status codes' => [['status', 'calls'], collect($r->topBy('status_code', 100))->map(fn ($n, $k) => [$k, $n])->values()->all()],
                        'Countries' => [['country', 'calls'], collect($r->topBy('country_code', 300))->map(fn ($n, $k) => [$k, $n])->values()->all()],
                        'Clients' => [['client', 'calls'], collect($r->topBy('client_tool', 100))->map(fn ($n, $k) => [$k, $n])->values()->all()],
                        'Searched sizes' => [['size', 'searches'], collect($r->topSearched(['size', 'width', 'rim_size'], 100))->map(fn ($n, $k) => [$k, $n])->values()->all()],
                        'Searched brands' => [['brand', 'searches'], collect($r->topSearched(['brand'], 100))->map(fn ($n, $k) => [$k, $n])->values()->all()],
                    ];
                    foreach ($sheets as $name => [$head, $rows]) {
                        $w->addNewSheetAndMakeItCurrent()->setName($name);
                        $w->addRow(Row::fromValues($head));
                        foreach ($rows as $row) {
                            $w->addRow(Row::fromValues($row));
                        }
                    }
                    $w->close();
                    activity('export')->causedBy(auth()->user())->event('exported')->withProperties(['module' => 'dashboard'])->log('Exported usage report');

                    return response()->download($path)->deleteFileAfterSend();
                }),
        ];
    }
}
