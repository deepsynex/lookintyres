<?php

namespace App\Filament\Resources\FieldProfiles;

use App\Feed\FieldSet;
use App\Feed\FieldVisibility;
use App\Filament\Exports\FieldProfileExporter;
use App\Filament\Imports\FieldProfileImporter;
use App\Filament\Resources\FieldProfiles\Pages\ManageFieldProfiles;
use App\Filament\Support\Standard;
use App\Models\ApiField;
use App\Models\FieldProfile;
use BackedEnum;
use Closure;
use Filament\Actions\EditAction;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Validation\Rule;
use UnitEnum;

/** Reusable field templates with a field checkbox matrix (PLAN §5, §8.3). */
class FieldProfileResource extends Resource
{
    protected static ?string $model = FieldProfile::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;

    protected static string|UnitEnum|null $navigationGroup = 'API';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('name')->required()->maxLength(100),
            TextInput::make('code')->required()->alphaDash()->maxLength(50)
                ->rule(fn (?FieldProfile $record) => Rule::unique('field_profiles', 'code')->ignore($record?->id)->whereNull('deleted_at')),
            TextInput::make('description')->maxLength(255)->columnSpanFull(),
            CheckboxList::make('apiFields')->label('Fields')->relationship('apiFields', 'label')
                ->options(fn () => FieldVisibility::flatOptions())
                ->columns(2)->bulkToggleable()->columnSpanFull()->live()
                ->disableOptionWhen(fn (string $value) => ! Standard::isSuperAdmin() && in_array((int) $value, FieldVisibility::sensitiveIds(), true)),
            Placeholder::make('impact')->label('Affected companies')->columnSpanFull()
                ->visible(fn (?FieldProfile $record) => $record && $record->companies()->exists())
                ->content(fn (?FieldProfile $record) => 'Used by '.$record?->companies()->count().' companies: '.$record?->companies()->pluck('company_name')->take(15)->implode(', ')
                    .'. Removing a field is a BREAKING change for them (PLAN §10.1).'),
            Textarea::make('change_note')->label('Changelog note (required when removing fields used by companies)')->rows(2)->columnSpanFull()
                ->dehydrated(false)
                ->visible(fn (?FieldProfile $record) => $record && $record->companies()->exists())
                ->rule(fn (?FieldProfile $record, Get $get) => function ($attr, $value, Closure $fail) use ($record, $get) {
                    $before = $record?->apiFields()->pluck('api_fields.id')->map(fn ($i) => (string) $i)->all() ?? [];
                    $removed = array_diff($before, (array) $get('apiFields'));
                    if ($removed && blank($value)) {
                        $fail('Explain this breaking change for the changelog.');
                    }
                }),
            Toggle::make('is_active')->label('Active')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return Standard::table($table)
            ->columns([
                TextColumn::make('name')->searchable()->sortable()->wrap()->description(fn (FieldProfile $r) => $r->description),
                TextColumn::make('code')->badge()->color('gray')->searchable()->visibleFrom('xl'),
                TextColumn::make('api_fields_count')->label('Fields')->counts('apiFields')->sortable(),
                TextColumn::make('sensitive')->label('Sensitive fields')->badge()->color('danger')->limitList(2)->expandableLimitedList()->wrap()
                    ->state(fn (FieldProfile $r) => $r->apiFields->where('is_sensitive', true)->pluck('api_key')->all())->placeholder('—')
                    // computed column: sort by how many sensitive fields the profile includes
                    ->sortable(query: fn (Builder $query, string $direction) => $query
                        ->withCount(['apiFields as sensitive_fields_count' => fn ($q) => $q->where('is_sensitive', true)])
                        ->orderBy('sensitive_fields_count', $direction)),
                TextColumn::make('companies_count')->label('Companies')->counts('companies')->sortable(),
                Standard::activeColumn(),
                ...Standard::auditColumns(),
            ])
            ->modifyQueryUsing(fn (Builder $query) => $query->with('apiFields'))
            ->filters([
                ...Standard::filters(),
                SelectFilter::make('field')->label('Includes field')->options(fn () => ApiField::query()->pluck('api_key', 'id'))
                    ->query(fn (Builder $query, array $data) => $data['value'] ? $query->whereHas('apiFields', fn ($query) => $query->whereKey($data['value'])) : $query),
                TernaryFilter::make('has_sensitive')->label('Includes sensitive fields')->queries(
                    true: fn (Builder $query) => $query->whereHas('apiFields', fn ($query) => $query->where('is_sensitive', true)),
                    false: fn (Builder $query) => $query->whereDoesntHave('apiFields', fn ($query) => $query->where('is_sensitive', true)),
                ),
                Filter::make('companies')->label('Companies using it')
                    ->schema([TextInput::make('min')->numeric()->label('At least'), TextInput::make('max')->numeric()->label('At most')])
                    ->columns(2)
                    ->query(fn (Builder $query, array $data) => $query
                        ->when(filled($data['min'] ?? null), fn ($query) => $query->has('companies', '>=', (int) $data['min']))
                        ->when(filled($data['max'] ?? null), fn ($query) => $query->has('companies', '<=', (int) $data['max']))),
            ])
            ->headerActions([Standard::export(FieldProfileExporter::class, 'field_profiles'), Standard::import(FieldProfileImporter::class)])
            ->recordActions(array_map(fn ($a) => $a instanceof EditAction
                ? $a->after(function (FieldProfile $record, array $data) {
                    FieldSet::bumpCatalogue();
                })
                : $a, Standard::recordActions(view: false)))
            ->toolbarActions(Standard::bulkActions(FieldProfileExporter::class))
            ->defaultSort('name');
    }

    public static function getPages(): array
    {
        return ['index' => ManageFieldProfiles::route('/')];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->withoutGlobalScopes([SoftDeletingScope::class]);
    }
}
