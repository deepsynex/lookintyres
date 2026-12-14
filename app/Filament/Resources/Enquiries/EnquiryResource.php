<?php

namespace App\Filament\Resources\Enquiries;

use App\Filament\Resources\Enquiries\Pages\ManageEnquiries;
use App\Filament\Support\Standard;
use App\Models\Enquiry;
use App\Support\AdminAccess;
use BackedEnum;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use UnitEnum;

/**
 * Admin → Customers → Enquiries: website enquiries (hdweb_enquiry), e.g. the Contact Us form.
 * Read-only apart from the status (New / Contacted / Closed).
 */
class EnquiryResource extends Resource
{
    protected static ?string $model = Enquiry::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedInboxArrowDown;

    protected static string|UnitEnum|null $navigationGroup = 'Customers';

    protected static ?string $navigationLabel = 'Enquiries';

    protected static ?string $modelLabel = 'enquiry';

    protected static ?int $navigationSort = 3;

    /** status values stored in hdweb_enquiry.status */
    public const STATUSES = [0 => 'New', 1 => 'Contacted', 2 => 'Closed'];

    /** Only for admin users whose role has this section (System → Roles); the Super Admin sees all. */
    public static function canViewAny(): bool
    {
        return AdminAccess::allows(static::class) && parent::canViewAny();
    }

    public static function canCreate(): bool
    {
        return false; // enquiries come from the website
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function getNavigationBadge(): ?string
    {
        $n = Enquiry::query()->where('status', Enquiry::STATUS_NEW)->count();

        return $n > 0 ? (string) $n : null;
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'New enquiries';
    }

    public static function formLabel(?string $type): string
    {
        return $type ? Str::headline($type) : '—';
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('enquiry_id', 'desc')
            ->columns([
                TextColumn::make('enquiry_id')->label('#')->sortable()->fontFamily('mono'),
                TextColumn::make('created_at')->label('Received')->dateTime()->timezone('Asia/Dubai')->sortable(),
                TextColumn::make('name')->searchable()->sortable()->weight('medium')->placeholder('—'),
                TextColumn::make('email')->searchable()->sortable()->copyable()->placeholder('—')
                    ->url(fn (Enquiry $r) => $r->email ? 'mailto:'.$r->email : null),
                TextColumn::make('number')->extraHeaderAttributes(['class' => 'lg:max-xl:hidden'])->extraCellAttributes(['class' => 'lg:max-xl:hidden']) /* hidden on small laptops (1024-1279 px): no sideways scroll */->label('Phone')->searchable()->placeholder('—')
                    ->url(fn (Enquiry $r) => $r->number ? 'tel:'.preg_replace('/[^0-9+]/', '', $r->number) : null),
                TextColumn::make('message')->limit(60)->tooltip(fn (Enquiry $r) => $r->message)->searchable()->placeholder('—')->wrap(),
                TextColumn::make('enquiry_for')->label('Enquiry for')->badge()->color('gray')->toggleable()->placeholder('—'),
                TextColumn::make('form_type')->label('Form')->formatStateUsing(fn ($state) => self::formLabel($state))->toggleable(isToggledHiddenByDefault: true)->sortable(),
                SelectColumn::make('status')->options(self::STATUSES)->selectablePlaceholder(false)->sortable()
                    ->extraAttributes(['class' => 'w-36 min-w-36']), // narrow: the longest option is "Contacted"
                ...Standard::actorColumns(),
            ])
            ->filters([
                SelectFilter::make('status')->options(self::STATUSES)->multiple(),
                SelectFilter::make('form_type')->label('Form')
                    ->options(fn () => Enquiry::query()->whereNotNull('form_type')->distinct()->pluck('form_type')->mapWithKeys(fn ($t) => [$t => self::formLabel($t)])->all()),
                Standard::dateRange('created_at', 'Received'),
            ])
            ->recordActions([
                ViewAction::make()->iconButton()->modalHeading(fn (Enquiry $r) => 'Enquiry #'.$r->enquiry_id.' · '.$r->name)
                    ->modalFooterActions([]), // no Reply / Call / Close buttons: the × closes it
            ])
            ->striped()
            ->emptyStateHeading('No enquiries yet')
            ->emptyStateDescription('Messages sent from the website\'s Contact Us page appear here.')
            ->emptyStateIcon('heroicon-o-inbox');
    }

    public static function infolist(Schema $schema): Schema
    {
        $optional = fn (string $field, string $label) => TextEntry::make($field)->label($label)->visible(fn (Enquiry $r) => filled($r->{$field}));

        return $schema->columns(2)->components([
            TextEntry::make('name')->placeholder('—'),
            TextEntry::make('created_at')->label('Received')->dateTime()->timezone('Asia/Dubai'),
            TextEntry::make('email')->placeholder('—')->copyable(),
            TextEntry::make('number')->label('Phone')->placeholder('—')->copyable(),
            TextEntry::make('enquiry_for')->label('Enquiry for')->placeholder('—'),
            TextEntry::make('status')->badge()->formatStateUsing(fn ($state) => self::STATUSES[$state] ?? $state)
                ->color(fn ($state) => match ((int) $state) {
                    0 => 'warning', 1 => 'info', default => 'success'
                }),
            $optional('city', 'City'),
            $optional('vehicle', 'Vehicle'),
            $optional('make', 'Make'),
            $optional('model', 'Model'),
            $optional('year', 'Year'),
            $optional('spec', 'Spec'),
            $optional('tyre_size', 'Tyre size'),
            $optional('current_insurance', 'Current insurance'),
            Section::make('Message')->compact()->columnSpanFull()->schema([
                // line breaks kept with <br> (pre-line on the wrapper also showed the template's own blank lines)
                TextEntry::make('message')->hiddenLabel()->placeholder('—')
                    ->formatStateUsing(fn ($state) => self::messageHtml($state))->html(),
            ]),
        ]);
    }

    /** The message for the view pop-up: trimmed, escaped, its line breaks as <br> (no blank gap above it). */
    public static function messageHtml(?string $message): string
    {
        return nl2br(e(trim((string) $message)), false);
    }

    public static function getPages(): array
    {
        return ['index' => ManageEnquiries::route('/')];
    }
}
