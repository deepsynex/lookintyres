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

    protected $fillable = ['company_id', 'name', 'first_name', 'last_name', 'email', 'phone', 'whatsapp', 'timezone', 'password', 'role', 'allowed_locations', 'is_active', 'invited_at', 'last_login_at', 'last_login_ip', 'email_verified_at'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'email_verified_at' => 'datetime',
            'invited_at' => 'datetime',
            'last_login_at' => 'datetime',
            'allowed_locations' => 'array',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Stock locations (STKLOC) this user sees: the user's own ticks, kept within the company's
     * locations. No ticks = all of the company's locations. If none of the ticks is still allowed
     * for the company (its locations changed later), the company's locations apply.
     * null = every location.
     *
     * @return list<string>|null
     */
    public function locationList(): ?array
    {
        $company = $this->company?->locationList();
        $own = array_values(array_unique(array_filter(array_map('strval', (array) $this->allowed_locations), fn ($l) => $l !== '')));
        if ($own === []) {
            return $company;
        }
        if ($company === null) {
            return $own;
        }
        $both = array_values(array_intersect($own, $company));

        return $both === [] ? $company : $both;
    }

    /** Form value -> stored value: list of codes, or null when nothing is ticked. */
    public static function normaliseLocations(mixed $value): ?array
    {
        return array_values(array_map('strval', (array) ($value ?? []))) ?: null;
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
