<?php

namespace App\Filament\Pages;

use App\Feed\FeedApiSource;
use App\Feed\FeedBuilder;
use App\Filament\Support\PhoneField;
use App\Filament\Support\Standard;
use App\Support\Settings as S;
use App\Support\UserTime;
use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Carbon;
use Illuminate\Support\Number;
use UnitEnum;

/** Settings (PLAN §4.2 settings, §8.3). Super Admin only. */
class Settings extends Page
{
    /** Every form page: 1024px wide (Tailwind's lg), centred. */
    protected \Filament\Support\Enums\Width|string|null $maxContentWidth = \Filament\Support\Enums\Width::ScreenLarge;

    protected string $view = 'filament.pages.settings';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|UnitEnum|null $navigationGroup = 'System';

    protected static ?int $navigationSort = 9;

    public ?array $data = [];

    public static function canAccess(): bool
    {
        return Standard::isSuperAdmin();
    }

    public function mount(): void
    {
        $this->form->fill(S::all());
    }

    public function form(Schema $schema): Schema
    {
        return $schema->statePath('data')->components([
            Section::make('Customer support')->description('Shown in docs, invitation emails and API error messages.')->columns(3)->schema([
                TextInput::make('support_email')->email()->required(),
                PhoneField::make('support_phone'),
                TextInput::make('support_hours')->placeholder('Sun–Thu 9:00–18:00'),
            ]),
            Section::make('Alerts')->columns(2)->schema([
                TextInput::make('alert_email')->label('Admin alert email')->email()->required()
                    ->helperText('Feed not updated > 90 min, upload rejected, build failed, database size warning.'),
                TextInput::make('db_quota_mb')->label('Database quota (MB)')->numeric()->minValue(100)->helperText('Dashboard warns at 70%.'),
            ]),
            Section::make('Feed')->columns(2)->schema([
                TextEntry::make('feed_source')->label('Feed source')->columnSpanFull()
                    ->state(fn () => app(FeedApiSource::class)->enabled()
                        ? 'ERP API ('.e(app(FeedApiSource::class)->describe()).'), downloaded into the two files below at every build'
                        : 'Files uploaded by FTP (set FEED_API_URL and FEED_API_TOKEN in .env to use the ERP API)'),
                TextEntry::make('feed_product_file')->label('Product file (.env FEED_PRODUCT_PATH)')
                    ->state(fn () => self::feedFileInfo(app(FeedBuilder::class)->productPath()))->html(),
                TextEntry::make('feed_stock_file')->label('Stock file (.env FEED_STOCK_PATH)')
                    ->state(fn () => self::feedFileInfo(app(FeedBuilder::class)->stockPath()))->html()
                    ->helperText('To use other files: upload them (FTP), change the path in .env, then Feed builds → Rebuild now.'),
                TextInput::make('max_row_drop')->label('Row-drop safety threshold')->numeric()->minValue(0.05)->maxValue(0.95)->step(0.05)
                    ->placeholder((string) config('feed.max_row_drop'))->helperText('Reject a new file whose row count drops by more than this fraction (0.5 = 50%).'),
                Select::make('snapshot_format')->options(['php' => 'PHP array + OPcache (option A)', 'serialize' => 'Serialized file (option B)'])
                    ->placeholder('From .env ('.config('feed.snapshot_format').')')->helperText('Applies from the next build.'),
                TextInput::make('currency')->required()->maxLength(3),
            ]),
            Section::make('API protection')->columns(2)->schema([
                Toggle::make('abuse_guard_enabled')->label('Abuse guard')->helperText('Hidden safety limit per key; not a customer rate limit (Phase 2).'),
                TextInput::make('abuse_guard_per_minute')->label('Requests per minute per key')->numeric()->minValue(10),
            ]),
            Section::make('API logs')->schema([
                Toggle::make('log_archive_enabled')->label('Archive month-old log rows to compressed CSV')
                    ->helperText('Off by default. Logs stay "forever" in storage/app/private/log-archive, but out of MySQL.'),
            ]),
        ]);
    }

    /** "<path> — found, 12.5 MB, 25 Nov 2026 10:15" or a red "not found" line. */
    public static function feedFileInfo(string $path): string
    {
        $p = '<code class="break-all font-mono text-xs">'.e($path).'</code>';
        if (! is_file($path)) {
            return $p.'<br><span class="text-danger-600 dark:text-danger-400">File not found</span>';
        }

        return $p.'<br><span class="text-success-600 dark:text-success-400">Found</span> · '
            .Number::fileSize((int) filesize($path), 1).' · '
            .e((string) UserTime::format(Carbon::createFromTimestamp((int) filemtime($path))));
    }

    public function save(): void
    {
        $data = $this->form->getState();
        S::set($data);
        activity('Settings')->causedBy(auth()->user())->event('updated')->withProperties(['attributes' => $data])->log('Settings updated');
        Notification::make()->success()->title('Settings saved')->send();
    }
}
