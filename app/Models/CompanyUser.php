<?php

namespace App\Models;

use App\Models\Concerns\HasAudit;
use App\Notifications\PortalResetPassword;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasName;
use Filament\Panel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Customer portal login (site root /login, guard "company"). Roles: owner | member (PLAN §8.4).
 */
class CompanyUser extends Authenticatable implements FilamentUser, HasName
{
    use HasAudit, Notifiable;

    protected $fillable = ['company_id', 'name', 'first_name', 'last_name', 'email', 'phone', 'whatsapp', 'timezone', 'password', 'role', 'is_active', 'invited_at', 'last_login_at', 'last_login_ip', 'email_verified_at'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'email_verified_at' => 'datetime',
            'invited_at' => 'datetime',
            'last_login_at' => 'datetime',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /** Stock locations (STKLOC) this user sees in the portal: the company's (Company → Edit → Shop); null = every location. */
    public function locationList(): ?array
    {
        return $this->shopSettings()->locationList();
    }

    /** Max qty per store when none is set for that store (Stock column, Order Qty, cart). */
    public const DEFAULT_STORE_MAX = 100;

    /** Product prices an admin can choose for a company (Company → Edit → Shop): key => label. */
    public const PRICE_FIELDS = ['SPRICE' => 'SPRICE', 'SPRICE1' => 'SPRICE1', 'CPRICE' => 'CPRICE', 'CPRICE1' => 'CPRICE1'];

    public const DEFAULT_PRICE_FIELD = 'SPRICE1';

    /** The product price this user sees and orders at: the company's (SPRICE1 unless the admin chose another). */
    public function priceField(): string
    {
        return $this->shopSettings()->priceField();
    }

    /** Most of an item this user sees / can order from one store: the company's max qty. */
    public function storeMax(string $store): int
    {
        return $this->shopSettings()->storeMax($store);
    }

    /** The company the Shop settings come from (a user without one: the defaults). */
    private function shopSettings(): Company
    {
        return $this->company ?? new Company;
    }

    public function isOwner(): bool
    {
        return $this->role === 'owner';
    }

    /**
     * Login only works when BOTH the user and its company are active and not deleted.
     * No password check here: an invited user has none yet and must still be able to set one
     * through the invitation link (a login without a password can never match anyway).
     */
    public function canAccessPanel(Panel $panel): bool
    {
        $company = $this->company;

        return $panel->getId() === 'portal'
            && $this->is_active && ! $this->trashed()
            && $company && $company->is_active && ! $company->trashed();
    }

    public function getFilamentName(): string
    {
        return $this->name;
    }

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new PortalResetPassword($token));
    }

    public function scopeForCompany(Builder $q, int $companyId): Builder
    {
        return $q->where('company_id', $companyId);
    }
}
