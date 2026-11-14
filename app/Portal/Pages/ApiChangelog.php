<?php

namespace App\Portal\Pages;

use App\Portal\Portal;
use App\Support\Changelog;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\DB;

/** Customer API changelog with an unread badge (PLAN §8.4, §10.3). */
class ApiChangelog extends Page
{
    protected string $view = 'portal.pages.changelog';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMegaphone;

    protected static ?string $navigationLabel = 'API changelog';

    protected static ?string $title = 'API changelog';

    protected static string|\UnitEnum|null $navigationGroup = 'Help';

    protected static ?int $navigationSort = 2;

    public static function getNavigationBadge(): ?string
    {
        $latest = Changelog::latestVersion('api');
        $user = Portal::user();
        if (! $latest || ! $user) {
            return null;
        }
        $read = DB::table('changelog_reads')->where('reader_type', $user::class)->where('reader_id', $user->id)->where('scope', 'api')->value('version');

        return $read === $latest ? null : 'New';
    }

    public function mount(): void
    {
        $user = Portal::user();
        if ($user && ($latest = Changelog::latestVersion('api'))) {
            DB::table('changelog_reads')->updateOrInsert(
                ['reader_type' => $user::class, 'reader_id' => $user->id, 'scope' => 'api'],
                ['version' => $latest, 'created_at' => now()],
            );
        }
    }

    protected function getViewData(): array
    {
        return ['entries' => Changelog::api()];
    }
}
