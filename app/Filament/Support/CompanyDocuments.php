<?php

namespace App\Filament\Support;

use App\Models\Company;
use Closure;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Support\Facades\Storage;

/**
 * Certificate uploads for the company's VAT number and trade license number (TRN: stored ones are still shown).
 * Each number and its upload share ONE box: the number on the left, a compact upload on the right
 * that appears once the number is entered. Files go to the PRIVATE disk
 * (storage/app/private/company-documents) and are only reachable through short-lived signed links.
 */
final class CompanyDocuments
{
    public const DISK = 'local';

    public const DIRECTORY = 'company-documents';

    /** number field => [document field, label] */
    public const FIELDS = [
        'trn' => ['trn_document', 'TRN certificate'],
        'vat_number' => ['vat_document', 'VAT certificate'],
        'trade_license_number' => ['trade_license_document', 'Trade license copy'],
    ];

    /** The number field and its upload side by side in one box (upload only once the number is filled). */
    public static function pair(TextInput $number, bool|Closure $disabled = false): Grid
    {
        $numberField = $number->getName();
        $hasNumber = fn (Get $get) => filled($get($numberField));

        return Grid::make(['default' => 1, 'sm' => 5])->extraAttributes(['class' => 'lit-doc-pair'])->schema([
            $number->live(onBlur: true)
                ->columnSpan(fn (Get $get) => $hasNumber($get) ? ['default' => 1, 'sm' => 3] : 'full'),
            self::upload($numberField, $disabled)->columnSpan(['default' => 1, 'sm' => 2]),
        ]);
    }

    /** The number field with its upload right below it, always shown (website Register form). */
    public static function stacked(TextInput $number): Group
    {
        return Group::make([
            $number,
            self::upload($number->getName())->visible(true)->extraAttributes(['class' => 'mt-2'], merge: true),
        ]);
    }

    public static function upload(string $numberField, bool|Closure $disabled = false): FileUpload
    {
        [$field, $label] = self::FIELDS[$numberField];

        return FileUpload::make($field)->label($label)->hiddenLabel()
            // a normal file input: a "Choose file" button, then what to upload, in one compact left-aligned row
            // (FilePond shows this label as HTML). Tailwind classes only.
            ->placeholder('<span class="filepond--label-action shrink-0 rounded-md border border-gray-300 bg-gray-50 px-3 py-1 text-sm font-medium text-gray-900 no-underline shadow-xs hover:bg-gray-100">Choose file</span>'
                .'<span class="min-w-0 truncate text-sm text-gray-500">'.e($label).' <span class="text-xs">(PDF / image, max 5 MB)</span></span>')
            ->extraAttributes(['class' => implode(' ', [
                '[&_.filepond--drop-label]:min-h-9 [&_.filepond--drop-label]:justify-start',
                '[&_.filepond--drop-label_label]:flex [&_.filepond--drop-label_label]:w-full [&_.filepond--drop-label_label]:items-center [&_.filepond--drop-label_label]:gap-3',
                '[&_.filepond--drop-label_label]:px-1.5 [&_.filepond--drop-label_label]:py-1 [&_.filepond--drop-label_label]:text-start [&_.filepond--drop-label_label]:opacity-100',
            ])], merge: true)
            ->disk(self::DISK)->directory(self::DIRECTORY)->visibility('private')
            ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png', 'image/webp'])
            ->maxSize(5120) // KB
            ->previewable(false) // the normal upload: the file shows as a name / size bar, no big image preview
            ->downloadable()->openable()
            ->visible(fn (Get $get) => filled($get($numberField)))
            ->disabled($disabled);
    }

    /** "Download" link on the company view page (signed, valid 30 minutes). */
    public static function entry(string $numberField): TextEntry
    {
        [$field, $label] = self::FIELDS[$numberField];

        return TextEntry::make($field)->label($label)->placeholder('Not uploaded')
            ->formatStateUsing(fn (?string $state) => $state ? 'Download' : null)
            ->url(fn (Company $record) => $record->{$field} ? self::url($record->{$field}) : null, shouldOpenInNewTab: true)
            ->color('primary');
    }

    public static function url(string $path): ?string
    {
        $disk = Storage::disk(self::DISK);

        return $disk->exists($path) ? $disk->temporaryUrl($path, now()->addMinutes(30)) : null;
    }
}
