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
    /** Every form page: 1024px wide (Tailwind's lg), centred. */
    protected \Filament\Support\Enums\Width|string|null $maxContentWidth = \Filament\Support\Enums\Width::ScreenLarge;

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

    /**
     * Shop tab: the stores ticked and max qty per store, as the form's store_access rows. Every store
     * ticked means the same as none ticked (all stores), so it opens with none ticked; saving it then
     * stores "all stores" (stores added to the feed later are included too).
     */
    protected function mutateFormDataBeforeFill(array $data): array
    {
        /** @var Company $record */
        $record = $this->record;
        $data['store_access'] = self::untickWhenAll($record->store_access, array_map('strval', array_keys(CompanyForm::locationOptions())));

        return $data;
    }

    /**
     * @param  array<string, array{on: bool, max: ?int}>  $rows
     * @param  list<string>  $stores  every store in the feed
     * @return array<string, array{on: bool, max: ?int}>
     */
    public static function untickWhenAll(array $rows, array $stores): array
    {
        $ticked = array_keys(array_filter($rows, fn ($row) => ! empty($row['on'])));
        if ($stores === [] || array_diff($stores, array_map('strval', $ticked)) !== []) {
            return $rows; // some store is not ticked: a real choice, keep it
        }
        foreach ($rows as $store => $row) {
            $rows[$store]['on'] = false;
        }

        return $rows;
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
