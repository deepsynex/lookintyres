<?php

namespace App\Filament\Pages;

use App\Filament\Support\Standard;
use App\Support\Settings as S;
use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

/** Settings (PLAN §4.2 settings, §8.3). Super Admin only. */
class Settings extends Page
{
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
                TextInput::make('support_phone')->tel(),
                TextInput::make('support_hours')->placeholder('Sun–Thu 9:00–18:00'),
            ]),
            Section::make('Alerts')->columns(2)->schema([
                TextInput::make('alert_email')->label('Admin alert email')->email()->required()
                    ->helperText('Feed not updated > 90 min, upload rejected, build failed, database size warning.'),
                TextInput::make('db_quota_mb')->label('Database quota (MB)')->numeric()->minValue(100)->helperText('Dashboard warns at 70%.'),
            ]),
            Section::make('Feed')->columns(2)->schema([
                TextInput::make('feed_product_path')->label('Product file')->placeholder(config('feed.product_path'))->helperText('Relative to storage/app/private. Empty = .env default.'),
                TextInput::make('feed_stock_path')->label('Stock file')->placeholder(config('feed.stock_path')),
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

    public function save(): void
    {
        $data = $this->form->getState();
        S::set($data);
        activity('Settings')->causedBy(auth()->user())->event('updated')->withProperties(['attributes' => $data])->log('Settings updated');
        Notification::make()->success()->title('Settings saved')->send();
    }
}
