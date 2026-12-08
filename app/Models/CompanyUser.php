<?php

namespace App\Models;

use App\Feed\FeedRepository;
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

    protected $fillable = ['company_id', 'name', 'first_name', 'last_name', 'email', 'phone', 'whatsapp', 'timezone', 'password', 'role', 'allowed_locations', 'store_max_qty', 'store_access', 'price_field', 'is_active', 'invited_at', 'last_login_at', 'last_login_ip', 'email_verified_at'];

    protected $hidden = ['password', 'remember_token'];

    /** Filled into the user forms (stores ticked + max qty per store). */
    protected $appends = ['store_access'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'email_verified_at' => 'datetime',
            'invited_at' => 'datetime',
            'last_login_at' => 'datetime',
            'allowed_locations' => 'array',
            'store_max_qty' => 'array',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Stock locations (STKLOC) this user sees in the portal; null (nothing ticked) = every location.
     *
     * @return list<string>|null
     */
    public function locationList(): ?array
    {
        $own = array_values(array_unique(array_filter(array_map('strval', (array) $this->allowed_locations), fn ($l) => $l !== '')));
        $off = Location::disabledCodes(); // stores switched off in Admin → Feed → Locations
        if ($off === []) {
            return $own === [] ? null : $own;
        }
        if ($own === []) {
            // "all stores" = every store in the feed except the disabled ones
            $own = array_map('strval', array_keys(app(FeedRepository::class)->available() ? (app(FeedRepository::class)->facets()['_warehouse'] ?? []) : []));
        }
        $list = array_values(array_diff($own, $off));

        return $list === [] ? ['__none__'] : $list; // every store disabled: nothing (a code no stock has)
    }

    /** Max qty per store when none is set for that store (Stock column, Order Qty, cart). */
    public const DEFAULT_STORE_MAX = 100;

    /** Product prices an admin can choose for a user (Company → Portal users): key => label. */
    public const PRICE_FIELDS = ['SPRICE' => 'SPRICE', 'SPRICE1' => 'SPRICE1', 'CPRICE' => 'CPRICE', 'CPRICE1' => 'CPRICE1'];

    public const DEFAULT_PRICE_FIELD = 'SPRICE1';

    /** The product price this user sees and orders at (SPRICE1 unless the admin chose another). */
    public function priceField(): string
    {
        $field = strtoupper((string) $this->price_field);

        return isset(self::PRICE_FIELDS[$field]) ? $field : self::DEFAULT_PRICE_FIELD;
    }

    /** Most of an item this user sees / can order from one store. */
    public function storeMax(string $store): int
    {
        $max = ((array) $this->store_max_qty)[$store] ?? null;

        return is_numeric($max) && (int) $max > 0 ? (int) $max : self::DEFAULT_STORE_MAX;
    }

    /**
     * User form value: per store whether it is ticked and its max qty,
     * e.g. ["001" => ["on" => true, "max" => 100], "004" => ["on" => false, "max" => null]].
     *
     * @return array<string, array{on: bool, max: ?int}>
     */
    public function getStoreAccessAttribute(): array
    {
        $on = (array) $this->allowed_locations;
        $max = (array) $this->store_max_qty;
        $out = [];
        foreach (array_unique(array_merge(array_map('strval', $on), array_map('strval', array_keys($max)))) as $store) {
            $out[$store] = ['on' => in_array($store, $on, true), 'max' => isset($max[$store]) ? (int) $max[$store] : null];
        }

        return $out;
    }

    /** Saves the form value into allowed_locations (ticked stores) and store_max_qty (filled boxes). */
    public function setStoreAccessAttribute(mixed $value): void
    {
        $on = [];
        $max = [];
        foreach ((array) $value as $store => $row) {
            $store = (string) $store;
            if (! empty($row['on'])) {
                $on[] = $store;
            }
            if (isset($row['max']) && is_numeric($row['max']) && (int) $row['max'] > 0) {
                $max[$store] = (int) $row['max'];
            }
        }
        ksort($max, SORT_NATURAL);
        $this->allowed_locations = $on ?: null;
        $this->store_max_qty = $max ?: null;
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
