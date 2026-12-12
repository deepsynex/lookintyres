<?php

namespace App\Portal\Pages;

use App\Portal\Portal;
use App\Support\CompanyEvents;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

/**
 * API Key (PLAN §8.4): view/copy and generate a new key. Owners only, and only while the
 * admin allows self-service for this company. Every view/regeneration is logged.
 */
class ApiKey extends Page
{
    protected string $view = 'portal.pages.api-key';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedKey;

    protected static ?string $navigationLabel = 'API key';

    protected static string|UnitEnum|null $navigationGroup = 'API'; // one "API" dropdown in the header bar

    protected static ?string $title = 'API key';

    protected static ?int $navigationSort = 4;

    public ?string $revealed = null;

    public static function canAccess(): bool
    {
        return Portal::isOwner() && Portal::apiEnabled();
    }

    public function revealAction(): Action
    {
        return Action::make('reveal')->label('Show key')->icon('heroicon-o-eye')->color('gray')
            ->action(function () {
                $this->revealed = Portal::company()->plainApiKey();
                CompanyEvents::log(Portal::company(), Portal::actor(), 'api_key_viewed', 'API key viewed (portal)');
            });
    }

    public function regenerateAction(): Action
    {
        return Action::make('regenerate')->label('Generate a new key')->icon('heroicon-o-arrow-path')->color('danger')
            ->visible(fn () => Portal::company()->allow_self_regenerate_key)
            ->requiresConfirmation()
            ->modalHeading('Generate a new API key?')
            ->modalDescription('Your old key stops working immediately. Every system that calls the API must be updated with the new key.')
            ->modalSubmitActionLabel('Yes, generate a new key')
            ->action(function () {
                $company = Portal::company();
                $this->revealed = $company->generateApiKey();
                CompanyEvents::keyRegenerated($company, Portal::actor(), 'portal');
                Notification::make()->success()->title('New key generated')
                    ->body('Copy it now and update your systems. The old key no longer works.')->persistent()->send();
            });
    }

    protected function getViewData(): array
    {
        return ['company' => Portal::company()];
    }
}
