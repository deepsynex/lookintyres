<?php

namespace App\Filament\Resources\ApiFields;

use App\Feed\FieldSet;
use App\Filament\Exports\ApiFieldExporter;
use App\Filament\Imports\ApiFieldImporter;
use App\Filament\Resources\ApiFields\Pages\ManageApiFields;
use App\Filament\Support\Standard;
use App\Models\ApiField;
use App\Models\Company;
use BackedEnum;
use Closure;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

/**
 * Output fields (PLAN §5). Rename the output key, enable/disable, mark sensitive.
 * Renaming is a breaking change for the companies receiving the field (§10.1): the screen
 * lists them and asks for a changelog note. Super Admin only for changes.
 */
class ApiFieldResource extends Resource
{
    protected static ?string $model = ApiField::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedListBullet;

    protected static string|UnitEnum|null $navigationGroup = 'API';

    protected static ?string $navigationLabel = 'API fields';

    protected static ?int $navigationSort = 1;

    public static function canCreate(): bool
    {
        return false; // fields come from the JSON keys (seeded)
    }

    public static function canEdit(Model $record): bool
    {
        return Standard::isSuperAdmin();
    }

    public static function canDelete(Model $record): bool
    {
        return Standard::isSuperAdmin();
    }

    /** Companies currently receiving this field. */
    public static function affectedCompanies(ApiField $field): array
    {
        return Company::query()->get()
            ->filter(fn (Company $c) => FieldSet::forCompany($c)->has($field->api_key))
            ->pluck('company_name')->all();
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('json_key')->label('JSON key')->disabled()->dehydrated(false),
            TextInput::make('api_key')->label('Output key')->required()->maxLength(50)->regex('/^[a-z][a-z0-9_]*$/')
                ->helperText('snake_case. Renaming breaks customer integrations.')->live(onBlur: true),
            TextInput::make('label')->required()->maxLength(100),
            Select::make('group')->options(ApiField::GROUPS)->required(),
            Select::make('type')->options(ApiField::TYPES)->required()->disabled(fn (?ApiField $record) => $record && str_starts_with((string) $record->json_key, '_')),
            TextInput::make('sort_order')->numeric()->default(0),
            Toggle::make('is_sensitive')->label('Sensitive (cost / special price)'),
            Toggle::make('is_default')->label('In default customer fields'),
            Toggle::make('is_active')->label('Enabled')->helperText('Disabled fields are hidden from everyone.'),
            TextInput::make('description')->maxLength(255)->columnSpanFull(),
            Placeholder::make('impact')->label('Breaking-change warning')->columnSpanFull()
                ->visible(fn (?ApiField $record, Get $get) => $record && $get('api_key') !== $record->api_key)
                ->content(fn (?ApiField $record) => 'Renaming affects: '.(implode(', ', self::affectedCompanies($record)) ?: 'no companies').'. Ship it as a new major API version or agree it with these customers.'),
            Textarea::make('change_note')->label('Changelog note')->rows(2)->columnSpanFull()->dehydrated(false)
                ->visible(fn (?ApiField $record, Get $get) => $record && $get('api_key') !== $record->api_key)
                ->rule(fn (?ApiField $record, Get $get) => function ($attr, $value, Closure $fail) use ($record, $get) {
                    if ($record && $get('api_key') !== $record->api_key && blank($value)) {
                        $fail('A changelog note is required when renaming an output key.');
                    }
                }),
        ]);
    }

    public static function table(Table $table): Table
    {
        return Standard::table($table)
            ->columns([
                TextColumn::make('sort_order')->label('#')->sortable()->visibleFrom('2xl'),
                TextColumn::make('json_key')->label('JSON key')->fontFamily('mono')->searchable(),
                TextColumn::make('api_key')->label('Output key')->fontFamily('mono')->searchable()->weight('medium'),
                TextColumn::make('label')->searchable(),
                TextColumn::make('group')->badge()->color(fn ($state) => match ($state) {
                    'Cost' => 'danger', 'Price' => 'warning', 'Stock' => 'success', default => 'gray',
                }),
                TextColumn::make('type')->color('gray')->visibleFrom('2xl'),
                IconColumn::make('is_sensitive')->label('Sensitive')->boolean()->trueColor('danger'),
                IconColumn::make('is_default')->label('Default')->boolean()->visibleFrom('2xl'),
                Standard::activeColumn(fn ($record) => ! Standard::isSuperAdmin() || $record?->trashed()),
                ...Standard::auditColumns(),
            ])
            ->filters([
                ...Standard::filters(),
                SelectFilter::make('group')->options(ApiField::GROUPS)->multiple(),
                TernaryFilter::make('is_sensitive')->label('Sensitive'),
                SelectFilter::make('type')->options(ApiField::TYPES),
            ])
            ->headerActions([Standard::export(ApiFieldExporter::class, 'api_fields'), Standard::import(ApiFieldImporter::class)->visible(fn () => Standard::isSuperAdmin())])
            ->recordActions(Standard::recordActions(view: false))
            ->toolbarActions(Standard::bulkActions(ApiFieldExporter::class))
            ->defaultSort('sort_order')
            ->reorderable('sort_order', fn () => Standard::isSuperAdmin());
    }

    public static function getPages(): array
    {
        return ['index' => ManageApiFields::route('/')];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->withoutGlobalScopes([SoftDeletingScope::class]);
    }
}
