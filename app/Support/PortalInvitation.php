<?php

namespace App\Support;

use App\Models\CompanyUser;
use App\Notifications\PortalResetPassword;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Password;

/**
 * Klever-branded invitation: a link to set your own password, valid 48 h.
 * No password and no API key is ever sent by email (PLAN §8.4, §11).
 */
class PortalInvitation
{
    public static function send(CompanyUser $user): void
    {
        if (! array_key_exists('portal', Filament::getPanels())) {
            return; // client portal switched off: nothing to invite to
        }
        $token = Password::broker('company_users')->createToken($user);
        $user->notify(new PortalResetPassword($token, invitation: true));
        $user->forceFill(['invited_at' => now()])->saveQuietly();
    }
}
