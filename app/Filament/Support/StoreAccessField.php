<?php

namespace App\Filament\Support;

use App\Filament\Resources\Companies\Schemas\CompanyForm;
use App\Models\CompanyUser;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;

/**
 * User form (admin Company → Portal users, and the portal owner's Users page): one row per store
 * with a tick ("this user sees this store") and a Max qty box (most of an item the user sees and
 * can order from that store; empty = 100). Saved through CompanyUser::$store_access.
 */
final class StoreAccessField
{
    public static function make(): Section
    {
        return Section::make('Stock locations this user sees')->compact()->columnSpanFull()
            ->description('Tick the stores (STKLOC) this user sees in the portal: Product browser, stock and cart. Tick nothing = all stores. '
                .'Max qty = the most of one item the user sees and can order from that store (more shows as "'.CompanyUser::DEFAULT_STORE_MAX.'+"); empty = '.CompanyUser::DEFAULT_STORE_MAX.'.')
            ->schema(fn () => [
                Grid::make(['default' => 1, 'md' => 2, 'xl' => 3])->schema(array_map(
                    fn (string $store, string $label) => Grid::make(['default' => 5])->schema([
                        Checkbox::make("store_access.$store.on")->label($label)->columnSpan(3)->inline(),
                        TextInput::make("store_access.$store.max")->hiddenLabel()->columnSpan(2)
                            ->numeric()->integer()->minValue(1)->maxValue(100000)
                            ->placeholder('Max '.CompanyUser::DEFAULT_STORE_MAX)->prefix('Max')
                            ->validationAttribute("max qty for store $store"),
                    ]),
                    array_keys(CompanyForm::locationOptions()),
                    CompanyForm::locationOptions(),
                )),
            ]);
    }
}
