<?php

namespace App\Portal;

use App\Models\Company;
use App\Models\CompanyUser;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * Logged-in portal context. Every portal query is forced to this company (PLAN §8.4 rules).
 */
class Portal
{
    public static function user(): ?CompanyUser
    {
        $u = auth('company')->user();

        return $u instanceof CompanyUser ? $u : null;
    }

    public static function company(): Company
    {
        $company = self::user()?->company;
        abort_unless($company && $company->is_active && ! $company->trashed(), 403);

        return $company;
    }

    public static function companyId(): int
    {
        return (int) self::user()?->company_id;
    }

    public static function isOwner(): bool
    {
        return (bool) self::user()?->isOwner();
    }

    public static function impersonating(): bool
    {
        return session()->has('impersonated_by');
    }

    /** Actor for logs: the impersonating admin when "Login as" is active. */
    public static function actor(): ?Model
    {
        if (self::impersonating()) {
            return User::query()->find(session('impersonated_by'));
        }

        return self::user();
    }
}
