<?php

namespace App\Filament\Resources\FeedBuilds;

use App\Feed\FeedBuilder;
use App\Filament\Exports\FeedBuildExporter;
use App\Filament\Resources\FeedBuilds\Pages\ListFeedBuilds;
use App\Filament\Support\Standard;
use App\Models\FeedBuild;
use App\Support\AdminAccess;
use App\Support\DisplayDate;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ExportBulkAction;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Number;
use UnitEnum;

/** Feed build history + "Rebuild now" / "Roll back to previous snapshot" (PLAN §8.3). Append-only. */
class FeedBuildResource extends Resource
{
    protected static ?string $model = FeedBuild::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowPathRoundedSquare;

    protected static string|UnitEnum|null $navigationGroup = 'System';

    protected static ?int $navigationSort = 5; // after API logs, before Settings

    /** Only for admin users whose role has this section (System → Roles); the Super Admin sees all. */
    public static function canViewAny(): bool
    {
        return AdminAccess::allows(static::class) && parent::canViewAny();
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return Standard::table($table)
            ->columns([
                TextColumn::make('created_at')->label('Time')->dateTime(DisplayDate::DATETIME_SECONDS)->sortable(),
                TextColumn::make('status')->badge()->color(fn ($state) => match ($state) {
                    'built' => 'success', 'rolled_back' => 'info', 'skipped' => 'gray', 'rejected' => 'warning', default => 'danger',
                })->formatStateUsing(fn ($state) => FeedBuild::STATUSES[$state] ?? $state),
                TextColumn::make('product_rows')->label('Products')->numeric()->placeholder('—'),
                TextColumn::make('stock_rows')->label('Stock rows')->numeric()->placeholder('—'),
                TextColumn::make('skipped_rows')->label('Skipped')->numeric()->placeholder('—')->toggleable()->visibleFrom('2xl'),
                TextColumn::make('orphan_stock')->visibleFrom('2xl')->label('Orphan codes')->numeric()->placeholder('—')->toggleable(),
                TextColumn::make('build_ms')->label('Build')->formatStateUsing(fn ($state) => $state ? number_format($state / 1000, 1).' s' : null)->placeholder('—'),
                TextColumn::make('product_size')->label('Product file')->formatStateUsing(fn ($state) => $state ? Number::fileSize($state) : null)->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('product_mtime')->label('Product file time')->dateTime()->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('snapshot_id')->label('Snapshot')->fontFamily('mono')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('message')->wrap()->limit(200)->tooltip(fn (FeedBuild $r) => $r->message)
                    ->color(fn (FeedBuild $r) => in_array($r->status, ['failed', 'rejected'], true) ? 'danger' : null),
                TextColumn::make('triggeredBy.name')->label('By')->placeholder('Scheduler')->toggleable()->visibleFrom('2xl'),
            ])
            ->filters([
                SelectFilter::make('status')->options(FeedBuild::STATUSES)->multiple(),
                SelectFilter::make('product_file')->label('File')->options(fn () => FeedBuild::query()->whereNotNull('product_file')->distinct()->pluck('product_file', 'product_file')),
                Standard::dateRange('created_at', 'Date'),
            ])
            ->headerActions([
                Standard::export(FeedBuildExporter::class, 'feed_builds'),
                self::rebuildAction(),
                self::rollbackAction(),
            ])
            ->recordActions([
                Action::make('details')->label('Message')->iconButton()->tooltip('Full message')->icon('heroicon-o-document-text')->color('gray')
                    ->modalHeading(fn (FeedBuild $r) => (FeedBuild::STATUSES[$r->status] ?? $r->status).' · '.DisplayDate::dateTime($r->created_at, true))
                    ->modalContent(fn (FeedBuild $r) => new HtmlString(
                        '<div class="space-y-3 text-sm"><div><span class="font-medium">Product file:</span> '.e($r->product_file ?? '—').' · <span class="font-medium">Stock file:</span> '.e($r->stock_file ?? '—').'</div>'
                        .'<pre class="whitespace-pre-wrap break-words rounded-lg bg-gray-50 p-3 font-mono text-xs dark:bg-white/5">'.e($r->message).'</pre></div>'
                    ))
                    ->modalSubmitAction(false)->modalCancelActionLabel('Close'),
            ])
            ->toolbarActions([ExportBulkAction::make()->exporter(FeedBuildExporter::class)->label('Export selected')])
            ->defaultSort('created_at', 'desc')
            ->poll('30s');
    }

    public static function rebuildAction(): Action
    {
        return Action::make('rebuild')->label('Rebuild now')->icon('heroicon-o-arrow-path')->color('primary')
            ->schema([
                Toggle::make('accept_drop')->label('Accept a large row-count drop (override the safety threshold)')
                    ->visible(fn () => Standard::isSuperAdmin()),
            ])
            ->modalDescription('Builds a new snapshot from the files in the FTP folder right away, skipping the 60-second upload-stability wait.')
            ->action(function (array $data) {
                $r = app(FeedBuilder::class)->build(force: true, acceptDrop: (bool) ($data['accept_drop'] ?? false), userId: auth('web')->id());
                Notification::make()->title(ucfirst($r['status']))->body($r['message'])
                    ->{in_array($r['status'], ['built'], true) ? 'success' : 'warning'}()->send();
            });
    }

    public static function rollbackAction(): Action
    {
        return Action::make('rollback')->label('Roll back')->icon('heroicon-o-arrow-uturn-left')->color('gray')
            ->requiresConfirmation()
            ->modalDescription('Switch back to the previous snapshot. Customers are served the older data until the next successful build.')
            ->action(function () {
                $r = app(FeedBuilder::class)->rollback(auth('web')->id());
                Notification::make()->title($r['status'] === 'rolled_back' ? 'Rolled back' : 'Not possible')->body($r['message'])
                    ->{$r['status'] === 'rolled_back' ? 'success' : 'danger'}()->send();
            });
    }

    public static function getPages(): array
    {
        return ['index' => ListFeedBuilds::route('/')];
    }
}
