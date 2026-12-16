<?php

namespace App\Filament\Resources\Companies\Pages;

use App\Filament\Resources\Companies\CompanyActions;
use App\Filament\Resources\Companies\CompanyResource;
use App\Filament\Resources\Companies\Schemas\CompanyForm;
use App\Filament\Support\Standard;
use App\Models\Company;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateCompany extends CreateRecord
{
    /** Every form page: 1024px wide (Tailwind's lg), centred. */
    protected \Filament\Support\Enums\Width|string|null $maxContentWidth = \Filament\Support\Enums\Width::ScreenLarge;

    protected static string $resource = CompanyResource::class;

    /** The key shown (and possibly copied) in the form; stored as-is when valid. */
    private ?string $shownKey = null;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->shownKey = Standard::isSuperAdmin() ? ($data['new_api_key'] ?? null) : null;
        unset($data['new_api_key']);

        return CompanyForm::mutateFields($data, null);
    }

    /** Keys are generated automatically (PLAN §8.3); the one shown in the form is the one saved. */
    protected function afterCreate(): void
    {
        /** @var Company $record */
        $record = $this->record;
        $plain = $record->setApiKey($this->shownKey ?? Company::newApiKey());

        if (! $record->hasApiAccess()) {
            Notification::make()->success()->title('Company created')->body('API access is off: turn it on in the API access tab when the company needs the API.')->send();

            return;
        }

        CompanyActions::keyNotification($plain, $plain === $this->shownKey
            ? 'Company created — this is its API key'
            : 'Company created — a new API key was generated')->send();
    }

    /** The default "Created" toast is replaced by the key notification above. */
    protected function getCreatedNotification(): ?Notification
    {
        return null;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('view', ['record' => $this->record]);
    }
}
