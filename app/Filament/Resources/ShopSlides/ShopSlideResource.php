<?php

namespace App\Filament\Resources\ShopSlides;

use App\Filament\Resources\ShopSlides\Pages\ManageShopSlides;
use App\Filament\Support\EnableSwitch;
use App\Filament\Support\Standard;
use App\Models\ShopSlide;
use App\Support\AdminAccess;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Schema as DbSchema;
use UnitEnum;

/**
 * Shop slider: the banners at the top of the customer Shop. Per slide: an image for desktop, tablet
 * and mobile, the text over the image (typed in a normal text editor, saved as HTML), where the text
 * sits, its colour, and on / off. Drag the rows to change the play order.
 */
class ShopSlideResource extends Resource
{
    protected static ?string $model = ShopSlide::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    /** A setting of the whole site (the same banners for every customer), so it sits under System. */
    protected static string|UnitEnum|null $navigationGroup = 'System';

    protected static ?string $navigationLabel = 'Shop slider';

    protected static ?string $modelLabel = 'slide';

    protected static ?string $pluralModelLabel = 'Shop slider';

    protected static ?string $slug = 'shop-slider';

    protected static ?int $navigationSort = 5; // after API logs, before Settings

    protected static ?string $recordTitleAttribute = 'title';

    /** Hidden until the database update has created the table. */
    public static function canViewAny(): bool
    {
        return AdminAccess::allows(static::class) && DbSchema::hasTable('shop_slides'); // role section (System → Admin users)
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            TextInput::make('title')->label('Slide name')->required()->maxLength(150)
                ->helperText('For your own reference, e.g. the brand. Also read out by screen readers.'),

            Section::make('Images')
                ->description('One picture per screen size. Tablet and Mobile are optional: when empty, the next bigger picture is used.')
                ->columns(['default' => 1, 'md' => 3])
                ->schema([
                    self::image('image_desktop')->required(),
                    self::image('image_tablet'),
                    self::image('image_mobile'),
                ]),

            Section::make('Text over the image')
                ->description('Leave the text empty when the picture already has its text.')
                ->columns(['default' => 1, 'md' => 2])
                ->schema([
                    RichEditor::make('content')->label('Text')->columnSpanFull()
                        ->toolbarButtons([
                            ['h2', 'h3', 'small'],
                            ['bold', 'italic', 'underline', 'highlight'],
                            ['bulletList', 'link'],
                            ['undo', 'redo'],
                        ])
                        ->maxLength(5000)
                        ->helperText('Type it like in a document. Heading = the big line. Highlight = a black label (not shown on phones, to save room).'),
                    ToggleButtons::make('text_position')->label('Text position')
                        ->options(ShopSlide::POSITIONS)->default('middle-left')->required()
                        ->columns(3) // 3 × 3: the buttons sit where the text will sit on the banner
                        ->helperText('Where the text sits on the banner.'),
                    ToggleButtons::make('text_color')->label('Text colour')
                        ->options(ShopSlide::TEXT_COLORS)->default('light')->required()->inline()
                        ->helperText('White on dark pictures, black on light ones.'),
                ]),

            Section::make('Display')
                ->columns(['default' => 1, 'md' => 3])
                ->schema([
                    Select::make('image_fit')->label('Picture fit')->options(ShopSlide::FITS)
                        ->default('cover')->required()->selectablePlaceholder(false),
                    ColorPicker::make('bg_color')->label('Background colour')->default('#000000')->required()
                        ->regex('/^#[0-9a-fA-F]{6}$/')
                        ->helperText('Seen where the picture does not cover the banner.'),
                    Toggle::make('is_active')->label('Enabled')->default(true)->inline(false)
                        ->helperText('Off = this slide is not shown in the Shop.'),
                ]),
        ]);
    }

    /** Upload box for one screen size (JPG / PNG / WebP, max 2 MB), saved in public/images/shop-slider/uploads. */
    private static function image(string $column): FileUpload
    {
        [$label, $size] = ShopSlide::IMAGES[$column];

        return FileUpload::make($column)->label($label)
            ->disk(ShopSlide::DISK)->directory(ShopSlide::UPLOAD_DIRECTORY)->visibility('public')
            ->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
            ->maxSize(2048) // KB
            ->helperText("Best size: $size px. JPG, PNG or WebP, max 2 MB.");
    }

    public static function table(Table $table): Table
    {
        return Standard::table($table)
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                TextColumn::make('sort_order')->label('#')->sortable(),
                ImageColumn::make('image_desktop')->label('Desktop')->disk(ShopSlide::DISK)->visibility('public')
                    ->imageHeight(40)->imageWidth(160)->extraImgAttributes(['class' => 'rounded object-cover']),
                TextColumn::make('title')->label('Slide name')->searchable()->sortable(),
                TextColumn::make('content')->label('Text')->placeholder('—')->wrap()
                    ->state(fn (ShopSlide $record) => $record->plainText() ?: null)->limit(80),
                TextColumn::make('sizes')->label('Other sizes')->placeholder('—')
                    ->state(fn (ShopSlide $record) => implode(', ', array_filter([
                        filled($record->image_tablet) ? 'Tablet' : null,
                        filled($record->image_mobile) ? 'Mobile' : null,
                    ])) ?: null)->toggleable(),
                TextColumn::make('text_position')->label('Text position')
                    ->formatStateUsing(fn (?string $state) => ShopSlide::POSITIONS[$state] ?? $state)->toggleable(),
                EnableSwitch::column(),
                TextColumn::make('updated_at')->label('Updated')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
                ...Standard::actorColumns(),
            ])
            ->recordActions([
                EditAction::make()->iconButton()->tooltip('Edit')->modalWidth(Width::FiveExtraLarge),
                DeleteAction::make()->iconButton()->tooltip('Delete'),
            ])
            ->filters([EnableSwitch::filter()])
            ->toolbarActions([BulkActionGroup::make([...EnableSwitch::bulkActions(), DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageShopSlides::route('/')];
    }
}
