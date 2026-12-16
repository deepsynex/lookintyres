<?php

namespace App\Http\Controllers\Api\App;

use App\Exceptions\ApiException;
use App\Filament\Auth\ThrottledLogin;
use App\Filament\Support\PhoneField;
use App\Http\Middleware\Api\AuthenticateAppToken;
use App\Models\Company;
use App\Models\CompanyUser;
use App\Models\CompanyUserToken;
use App\Portal\Auth\EditMyProfile;
use App\Support\UserTime;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password as PasswordRule;

/**
 * Mobile app: login (portal email + password → a token for this device), logout, forgot password,
 * and the signed-in user's profile (the portal's "Edit My Profile" without the certificate uploads).
 */
class AuthController extends AppController
{
    /** Failed logins per email + IP before a 15 minute wait. */
    public const MAX_FAILURES = 5;

    public const LOCK_SECONDS = 900;

    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ]);
        $email = mb_strtolower(trim($data['email']));
        $key = 'app-login:'.sha1($email.'|'.$request->ip());
        if (RateLimiter::tooManyAttempts($key, self::MAX_FAILURES)) {
            $wait = RateLimiter::availableIn($key);
            throw new ApiException('TOO_MANY_ATTEMPTS', 'Too many failed logins. Try again in '.max(1, (int) ceil($wait / 60)).' minute(s), or reset your password.', 429, ['retry_after' => $wait]);
        }

        $user = CompanyUser::query()->where('email', $email)->first();
        if (! $user || ! filled($user->password) || ! Hash::check($data['password'], (string) $user->password)) {
            RateLimiter::hit($key, self::LOCK_SECONDS);
            throw new ApiException('INVALID_CREDENTIALS', 'The email or password is not correct.', 401);
        }
        if ($user->company?->isPendingApproval()) {
            throw new ApiException('PENDING_APPROVAL', 'Your registration is waiting for approval. We will email you as soon as your account is active.', 403);
        }
        if (! AuthenticateAppToken::mayUse($user)) {
            throw new ApiException('ACCOUNT_INACTIVE', 'This account is not active. Please contact Look In Tyres.', 403);
        }

        RateLimiter::clear($key);
        [, $plain] = CompanyUserToken::issue($user, $data['device_name'] ?? null, $request->ip());
        $user->forceFill(['last_login_at' => now(), 'last_login_ip' => $request->ip()])->saveQuietly();
        activity('Portal')->causedBy($user)->performedOn($user->company)->event('login')
            ->withProperties(['via' => 'mobile_app', 'device' => $data['device_name'] ?? null])->log('Logged in (mobile app)');

        return $this->ok(['token' => $plain, 'token_type' => 'Bearer'] + self::profile($user));
    }

    public function logout(Request $request): JsonResponse
    {
        $request->attributes->get('app_token')?->delete();

        return $this->ok(['message' => 'Logged out.']);
    }

    /** Always the same answer, whether the email has an account or not. */
    public function forgotPassword(Request $request): JsonResponse
    {
        $data = $request->validate(['email' => ['required', 'string', 'email', 'max:255']]);
        $key = 'app-forgot:'.sha1((string) $request->ip());
        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw new ApiException('TOO_MANY_ATTEMPTS', 'Too many requests. Please try again later.', 429, ['retry_after' => RateLimiter::availableIn($key)]);
        }
        RateLimiter::hit($key, 900);
        Password::broker('company_users')->sendResetLink(['email' => mb_strtolower(trim($data['email']))]);

        return $this->ok(['message' => 'If this email has an account, a link to set a new password has been sent to it.']);
    }

    public function me(): JsonResponse
    {
        return $this->ok(self::profile($this->user()));
    }

    /** The user's own details; the company's details too when the user is the company owner. */
    public function update(Request $request): JsonResponse
    {
        $user = $this->user();
        $owner = $user->isOwner();
        $phone = ['string', 'max:20', 'regex:'.PhoneField::REGEX];
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'whatsapp' => ['required', ...$phone],
            'phone' => ['required', ...$phone],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('company_users', 'email')->ignore($user->getKey())],
            'timezone' => ['nullable', 'string', Rule::in(array_keys(UserTime::options()))],
            // company (owner only; ignored for other users)
            'company_name' => [Rule::requiredIf($owner), 'nullable', 'string', 'max:255'],
            'emirate' => [Rule::requiredIf($owner), 'nullable', Rule::in(array_keys(EditMyProfile::EMIRATES))],
            'vat_number' => ['nullable', 'string', 'max:30'],
            'trade_license_number' => [Rule::requiredIf($owner), 'nullable', 'string', 'max:50'],
            'trade_license_expiry' => [Rule::requiredIf($owner), 'nullable', 'date'],
        ], ['regex' => 'Enter a valid phone number: digits only, with an optional + at the start (e.g. +971 50 123 4567).']);

        $companyKeys = ['company_name', 'emirate', 'vat_number', 'trade_license_number', 'trade_license_expiry'];
        if ($owner && $user->company) {
            $user->company->update(array_intersect_key($data, array_flip($companyKeys)));
        }
        $own = array_diff_key($data, array_flip($companyKeys));
        $own['email'] = mb_strtolower(trim($own['email']));
        $own['name'] = trim($own['first_name'].' '.$own['last_name']);
        $user->update($own);

        return $this->ok(self::profile($user->refresh()));
    }

    /** A new password signs every other device out; this device stays signed in. */
    public function changePassword(Request $request): JsonResponse
    {
        $user = $this->user();
        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'confirmed', PasswordRule::default()],
        ]);
        if (! Hash::check($data['current_password'], (string) $user->password)) {
            throw new ApiException('VALIDATION_ERROR', 'The current password is not correct.', 422, ['current_password' => ['The current password is not correct.']]);
        }
        $user->update(['password' => $data['password']]); // hashed by the model
        ThrottledLogin::unlockAccount($user->email);
        CompanyUserToken::query()->where('company_user_id', $user->getKey())
            ->whereKeyNot($request->attributes->get('app_token')?->getKey())->delete();

        return $this->ok(['message' => 'Password changed.']);
    }

    /** @return array{user: array<string, mixed>, company: array<string, mixed>|null} */
    public static function profile(CompanyUser $user): array
    {
        [$first, $last] = [$user->first_name, $user->last_name];
        if (blank($first) && filled($user->name)) {
            [$first, $last] = array_pad(preg_split('/\s+/', trim($user->name), 2), 2, null);
        }
        $company = $user->company;

        return [
            'user' => [
                'id' => (int) $user->getKey(),
                'name' => $user->name,
                'first_name' => $first,
                'last_name' => $last,
                'email' => $user->email,
                'phone' => $user->phone,
                'whatsapp' => $user->whatsapp,
                'timezone' => $user->timezone,
                'role' => $user->role,
                'is_owner' => $user->isOwner(),
            ],
            'company' => $company instanceof Company ? [
                'id' => (int) $company->getKey(),
                'code' => $company->company_code,
                'name' => $company->company_name,
                'emirate' => $company->emirate,
                'vat_number' => $company->vat_number,
                'trade_license_number' => $company->trade_license_number,
                'trade_license_expiry' => $company->trade_license_expiry instanceof \DateTimeInterface ? $company->trade_license_expiry->format('Y-m-d') : $company->trade_license_expiry,
                'can_edit' => $user->isOwner(),
            ] : null,
        ];
    }
}
