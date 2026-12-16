<?php

namespace App\Filament\Auth;

use App\Support\UserTime;
use Filament\Auth\Pages\EditProfile as BaseEditProfile;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rule;

/** Profile page for both panels, with the user's own display time zone. */
class EditProfile extends BaseEditProfile
{
    /** Every form page: 1024px wide (Tailwind's lg), centred. */
    protected \Filament\Support\Enums\Width|string|null $maxContentWidth = \Filament\Support\Enums\Width::ScreenLarge;

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            $this->getNameFormComponent(),
            $this->getEmailFormComponent(),
            Select::make('timezone')->label('Time zone')
                ->options(fn () => UserTime::options())
                ->searchable()
                ->placeholder('Default ('.config('app.timezone').')')
                ->rule(Rule::in(array_keys(UserTime::options())))
                ->helperText('All dates and times in this panel are shown in this time zone.'),
            $this->getPasswordFormComponent(),
            $this->getPasswordConfirmationFormComponent(),
            $this->getCurrentPasswordFormComponent(),
        ]);
    }
}
