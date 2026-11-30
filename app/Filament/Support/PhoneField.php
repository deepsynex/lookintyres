<?php

namespace App\Filament\Support;

use Filament\Forms\Components\TextInput;

/**
 * Phone / mobile / WhatsApp number box used in every form. Only digits, spaces and "-" can be
 * typed, plus one "+" at the very start; letters and other symbols are blocked while typing and a
 * paste that is not a phone number is refused. The server checks the same format.
 */
final class PhoneField
{
    /** Optional leading +, then digits, spaces or "-" (starts and ends with a digit), 7–20 characters. */
    public const REGEX = '/^\+?[0-9][0-9 \-]{5,18}[0-9]$/';

    public const INPUT_ATTRIBUTES = [
        'inputmode' => 'tel',
        'autocomplete' => 'tel',
        'x-on:keydown' => "if (\$event.key.length === 1 && ! \$event.ctrlKey && ! \$event.metaKey && ! /[0-9 \\-]/.test(\$event.key) && ! (\$event.key === '+' && \$el.selectionStart === 0 && ! \$el.value.includes('+'))) \$event.preventDefault()",
        'x-on:paste' => "if (! /^\\+?[0-9 \\-]+\$/.test((\$event.clipboardData || window.clipboardData).getData('text').trim())) \$event.preventDefault()",
        'x-on:drop.prevent' => '',
    ];

    public static function make(string $name): TextInput
    {
        return TextInput::make($name)->tel()->telRegex(self::REGEX)->maxLength(20)
            ->placeholder('+971 50 123 4567')
            ->extraInputAttributes(self::INPUT_ATTRIBUTES)
            ->validationMessages(['regex' => 'Enter a valid phone number: digits only, with an optional + at the start (e.g. +971 50 123 4567).']);
    }
}
