<?php

namespace App\Portal\Auth;

use App\Filament\Auth\ThrottledLogin;
use App\Models\CompanyUser;
use Filament\Auth\Http\Responses\Contracts\LoginResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Customer portal /login in the website's frame (header, hero, footer): the normal throttled login,
 * with a link to the separate /register page (App\Portal\Auth\DealerRegister).
 */
class DealerLogin extends ThrottledLogin
{
    protected static string $layout = 'site.auth.layout';

    protected string $view = 'site.auth.dealer-login';

    /** Wrong password for an account that waits for approval: say so instead of "no match". */
    public function authenticate(): ?LoginResponse
    {
        try {
            return parent::authenticate();
        } catch (ValidationException $e) {
            $email = Str::lower(trim((string) ($this->data['email'] ?? '')));
            $user = $email !== '' ? CompanyUser::query()->where('email', $email)->first() : null;
            if ($user && $user->company?->isPendingApproval() && Hash::check((string) ($this->data['password'] ?? ''), (string) $user->password)) {
                throw ValidationException::withMessages([
                    'data.email' => 'Your registration is waiting for approval. We will email you as soon as your account is active.',
                ]);
            }

            throw $e;
        }
    }
}
