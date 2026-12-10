<?php

namespace App\Filament\Resources\Companies\Pages;

use App\Filament\Resources\Companies\CompanyResource;
use App\Filament\Resources\Companies\Schemas\CompanyForm;
use App\Filament\Support\Standard;
use App\Models\Company;
use App\Support\CompanyEvents;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditCompany extends EditRecord
{
    protected static string $resource = CompanyResource::class;

    private array $ipsBefore = [];

    private bool $restrictionBefore = false;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
            RestoreAction::make(),
            ForceDeleteAction::make()->visible(fn () => Standard::isSuperAdmin()),
        ];
    }

    /** Shop tab: the stores ticked and max qty per store, as the form's store_access rows. */
    protected function mutateFormDataBeforeFill(array $data): array
    {
        /** @var Company $record */
        $record = $this->record;
        $data['store_access'] = $record->store_access;

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        /** @var Company $record */
        $record = $this->record;
        $this->ipsBefore = $record->allowedIpList();
        $this->restrictionBefore = (bool) $record->ip_restriction;
        $data['allowed_ips'] = implode(', ', Company::parseIps($data['allowed_ips'] ?? null)) ?: null;

        return CompanyForm::mutateFields($data, $record);
    }

    protected function afterSave(): void
    {
        /** @var Company $record */
        $record = $this->record->refresh();
        CompanyEvents::ipsChanged($record, auth('web')->user(), 'admin', $this->ipsBefore, $record->allowedIpList(), $this->restrictionBefore, (bool) $record->ip_restriction);
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('view', ['record' => $this->record]);
    }
}
