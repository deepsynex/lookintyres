<?php

namespace App\Filament\Pages;

use App\Feed\FeedArchive;
use App\Feed\FeedBuilder;
use App\Feed\InvalidFeedException;
use App\Filament\Support\Standard;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Support\ArrayRecord;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Number;
use Throwable;
use UnitEnum;

/**
 * Upload the product / stock JSON from the admin (in addition to FTP). The current files are
 * archived first (old files are kept), the new ones are validated like the FTP feed, installed
 * atomically, and the feed is rebuilt right away. Super Admin only.
 */
class FeedUpload extends Page implements HasTable
{
    use InteractsWithTable;

    protected string $view = 'filament.pages.feed-upload';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowUpTray;

    protected static string|UnitEnum|null $navigationGroup = 'Feed';

    protected static ?string $navigationLabel = 'Upload feed';

    protected static ?string $title = 'Upload feed files';

    protected static ?int $navigationSort = 4;

    public static function canAccess(): bool
    {
        return Standard::isSuperAdmin();
    }

    protected function getHeaderActions(): array
    {
        return [$this->uploadAction()];
    }

    /**
     * "Upload files" opens a modal with the file fields; Filament handles the file upload + submit
     * itself (a hand-built <form wire:submit> around FileUpload broke submission in the browser).
     */
    public function uploadAction(): Action
    {
        $file = fn (string $name, string $label, string $current) => FileUpload::make($name)->label($label)
            ->disk('local')->directory('feed-uploads')->visibility('private')
            ->acceptedFileTypes(['application/json', 'text/json', 'text/plain'])
            ->maxSize(51200)
            ->helperText('JSON array, max 50 MB. Replaces '.$current.' (the current file is archived first).');

        return Action::make('uploadFiles')->label('Upload files')->icon('heroicon-o-arrow-up-tray')
            ->modalHeading('Upload feed files')
            ->modalDescription('Files are checked like the FTP feed (valid JSON array, required keys). A bad file is rejected and the current one stays live.')
            ->modalSubmitActionLabel('Upload')
            ->modalWidth('3xl')
            ->schema([
                Section::make()->columns(2)->schema([
                    $file('product', 'Product file', basename(app(FeedArchive::class)->currentPath('product'))),
                    $file('stock', 'Stock file', basename(app(FeedArchive::class)->currentPath('stock'))),
                    Toggle::make('build_now')->label('Rebuild the feed right after uploading')->default(true),
                    Toggle::make('accept_drop')->label('Accept a large row-count drop')->default(false)
                        ->helperText('Leave off unless the catalogue really shrank.'),
                ]),
            ])
            ->action(fn (array $data) => $this->handleUpload($data));
    }

    public function handleUpload(array $state): void
    {
        $types = array_values(array_filter(FeedArchive::TYPES, fn ($t) => filled($state[$t] ?? null)));
        if ($types === []) {
            Notification::make()->warning()->title('Choose a product file, a stock file, or both.')->send();

            return;
        }

        $archive = app(FeedArchive::class);
        $user = auth()->user();
        $paths = collect($types)->mapWithKeys(fn ($t) => [$t => Storage::disk('local')->path(is_array($state[$t]) ? reset($state[$t]) : $state[$t])]);
        $versionId = null;

        try {
            // validate everything first, so a bad file never replaces a good one
            foreach ($paths as $type => $path) {
                app(FeedBuilder::class)->validateFile($path, $type);
            }
            $versionId = $archive->archiveCurrent($types, 'before admin upload', $user?->email);
            $rows = [];
            foreach ($paths as $type => $path) {
                $rows[$type] = $archive->install($type, $path);
            }
        } catch (InvalidFeedException $e) {
            Notification::make()->danger()->title('File not accepted')->body($e->getMessage())->persistent()->send();

            return;
        } catch (Throwable $e) {
            report($e);
            Notification::make()->danger()->title('Upload failed')->body($e->getMessage())->persistent()->send();

            return;
        } finally {
            foreach ($paths as $path) {
                @unlink($path);
            }
        }

        activity('Feed')->causedBy($user)->event('uploaded')
            ->withProperties(['types' => $types, 'rows' => $rows, 'archived_previous_as' => $versionId])
            ->log('Feed files uploaded from admin');

        $summary = collect($rows)->map(fn ($n, $t) => ucfirst($t).': '.number_format($n).' rows')->implode(' · ');
        $body = $summary.($versionId ? " · previous files archived as $versionId" : '');

        if ($state['build_now'] ?? true) {
            $r = app(FeedBuilder::class)->build(force: true, acceptDrop: (bool) ($state['accept_drop'] ?? false), userId: $user?->getKey());
            Notification::make()->{$r['status'] === 'built' ? 'success' : 'warning'}()
                ->title($r['status'] === 'built' ? 'Uploaded and feed rebuilt' : 'Uploaded, but the build reported: '.$r['status'])
                ->body($body.' — '.$r['message'])->persistent()->send();
        } else {
            Notification::make()->success()->title('Uploaded')->body($body.'. The scheduler builds it within a few minutes.')->send();
        }
    }

    /** Archive history: every previous version is kept and can be downloaded or restored. */
    public function table(Table $table): Table
    {
        return $table
            ->heading('Previous files (kept)')
            ->description('A copy is saved here every time files are uploaded or restored from the admin.')
            ->records(function (?string $sortColumn, ?string $sortDirection, int|string $page, int|string $recordsPerPage) {
                $rows = array_map(fn ($v) => [
                    ArrayRecord::getKeyName() => $v['id'],
                    'id' => $v['id'],
                    'archived_at' => $v['archived_at'],
                    'reason' => $v['reason'],
                    'by' => $v['by'] ?? '—',
                    'files' => collect($v['files'])->map(fn ($f, $t) => ucfirst($t).' ('.Number::fileSize($f['size']).')')->implode(', '),
                ], app(FeedArchive::class)->versions());
                if ($sortColumn) {
                    usort($rows, fn ($a, $b) => ($sortDirection === 'asc' ? 1 : -1) * strcmp((string) $a[$sortColumn], (string) $b[$sortColumn]));
                }

                return new LengthAwarePaginator(array_slice($rows, ((int) $page - 1) * (int) $recordsPerPage, (int) $recordsPerPage), count($rows), (int) $recordsPerPage, (int) $page);
            })
            ->columns([
                TextColumn::make('archived_at')->label('Archived')->formatStateUsing(fn ($state) => Carbon::parse($state)->format('d M Y, H:i'))->description(fn (array $record) => Carbon::parse($record['archived_at'])->diffForHumans()),
                TextColumn::make('files')->wrap(),
                TextColumn::make('reason'),
                TextColumn::make('by')->label('By'),
                TextColumn::make('id')->label('Version')->fontFamily('mono')->visibleFrom('2xl'),
            ])
            ->recordActions([
                ...collect(FeedArchive::TYPES)->map(fn ($type) => Action::make("download_$type")
                    ->label('Download '.$type)->icon('heroicon-o-arrow-down-tray')->iconButton()->tooltip('Download '.$type.' file')
                    ->visible(fn (array $record) => app(FeedArchive::class)->versionFile($record['id'], $type) !== null)
                    ->action(fn (array $record) => response()->download(app(FeedArchive::class)->versionFile($record['id'], $type), $record['id'].'-'.$type.'.json')))->all(),
                Action::make('restore')->label('Restore this version')->icon('heroicon-o-arrow-uturn-left')->iconButton()->tooltip('Restore this version')
                    ->requiresConfirmation()
                    ->modalDescription('The current files are archived first, then replaced by this version, and the feed is rebuilt.')
                    ->action(function (array $record) {
                        try {
                            $rows = app(FeedArchive::class)->restore($record['id'], auth()->user()?->email);
                        } catch (Throwable $e) {
                            Notification::make()->danger()->title('Restore failed')->body($e->getMessage())->persistent()->send();

                            return;
                        }
                        activity('Feed')->causedBy(auth()->user())->event('restored')->withProperties(['version' => $record['id'], 'rows' => $rows])->log('Feed files restored from archive');
                        $r = app(FeedBuilder::class)->build(force: true, acceptDrop: true, userId: auth()->id());
                        Notification::make()->{$r['status'] === 'built' ? 'success' : 'warning'}()->title('Restored '.$record['id'])->body($r['message'])->send();
                    }),
            ])
            ->defaultSort('archived_at', 'desc')
            ->emptyStateHeading('No previous files yet')
            ->emptyStateDescription('The first admin upload will keep a copy of the current files here.');
    }
}
