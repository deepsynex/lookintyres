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
    /**
     * Number box that only takes digits: other keys (letters, e, +, -, ., space) are blocked while
     * typing and a paste that is not a whole number is refused. The server still validates it.
     */
    public const DIGITS_ONLY = [
        'inputmode' => 'numeric',
        'pattern' => '[0-9]*',
        'x-on:keydown' => "if (\$event.key.length === 1 && ! \$event.ctrlKey && ! \$event.metaKey && ! /[0-9]/.test(\$event.key)) \$event.preventDefault()",
        'x-on:paste' => "if (! /^[0-9]+\$/.test((\$event.clipboardData || window.clipboardData).getData('text').trim())) \$event.preventDefault()",
        'x-on:drop.prevent' => '',
    ];

    public static function make(): Section
    {
        return Section::make('Stock locations this user sees')->compact()->columnSpanFull()
            ->description('Tick the stores (STKLOC) this user sees in the portal: Product browser, stock and cart. Tick nothing = all stores. '
                .'Max qty = the most of one item the user sees and can order from that store; empty = '.CompanyUser::DEFAULT_STORE_MAX.'.')
            ->schema(fn () => [
                Grid::make(['default' => 1, 'md' => 2, 'xl' => 3])->schema(array_map(
                    fn (string $store, string $label) => Grid::make(['default' => 5])->schema([
                        Checkbox::make("store_access.$store.on")->label($label)->columnSpan(3)->inline(),
                        TextInput::make("store_access.$store.max")->hiddenLabel()->columnSpan(2)
                            ->numeric()->integer()->minValue(1)->maxValue(100000)
                            ->extraInputAttributes(self::DIGITS_ONLY)
                            ->validationAttribute("max qty for store $store"),
                    ]),
                    array_keys(CompanyForm::locationOptions()),
                    CompanyForm::locationOptions(),
                )),
            ]);
    }
}
