<?php

namespace App\Models;

use App\Models\Concerns\HasAudit;
use App\Models\Concerns\HasStoreAccess;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\IpUtils;

/**
 * Customer account (PLAN §4.2). API keys are stored hashed (lookup) and encrypted
 * (admin/owner can view & copy). Only the 8-char prefix appears in logs or exports.
 */
class Company extends Model
{
    use HasAudit, HasStoreAccess; // Shop settings for all its portal users: stores, max qty, price

    public const KEY_PREFIX = 'kl_';

    protected $guarded = ['id', 'api_key_hash', 'api_key_encrypted', 'api_key_prefix'];

    protected $hidden = ['api_key_hash', 'api_key_encrypted'];

    protected function casts(): array
    {
        return [
            'api_enabled' => 'boolean',
            'api_fields' => 'array',
            'shop_columns' => 'array',
            'allowed_locations' => 'array',
            'store_max_qty' => 'array',
            'ip_restriction' => 'boolean',
            'allow_self_manage_ips' => 'boolean',
            'allow_self_regenerate_key' => 'boolean',
            'valid_from' => 'date',
            'registered_at' => 'datetime',
            'valid_until' => 'date',
            'api_key_generated_at' => 'datetime',
            'api_key_last_used_at' => 'datetime',
            'trade_license_expiry' => 'date',
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(CompanyUser::class);
    }

    public function owners(): HasMany
    {
        return $this->users()->where('role', 'owner')->where('is_active', true);
    }

    public function requestLogs(): HasMany
    {
        return $this->hasMany(ApiRequestLog::class);
    }

    // ---- API key -------------------------------------------------------

    /** A new random key string (not saved). */
    public static function newApiKey(): string
    {
        return self::KEY_PREFIX.Str::random(40);
    }

    public static function isValidApiKeyFormat(?string $plain): bool
    {
        return is_string($plain) && preg_match('/^'.preg_quote(self::KEY_PREFIX, '/').'[A-Za-z0-9]{40}$/', $plain) === 1;
    }

    /** Generate (or regenerate) the key. The old key stops working immediately. Returns the plain key. */
    public function generateApiKey(): string
    {
        return $this->setApiKey(self::newApiKey());
    }

    /**
     * Store a given key (e.g. the one shown + copied in the create form). Only a well-formed, unused
     * key is accepted; anything else is replaced by a fresh one. Returns the key actually stored.
     */
    public function setApiKey(string $plain): string
    {
        if (! self::isValidApiKeyFormat($plain) || static::withTrashed()->where('api_key_hash', hash('sha256', $plain))->whereKeyNot($this->getKey())->exists()) {
            $plain = self::newApiKey();
        }
        $this->forceFill([
            'api_key_prefix' => substr($plain, 0, 8),
            'api_key_hash' => hash('sha256', $plain),
            'api_key_encrypted' => Crypt::encryptString($plain),
            'api_key_generated_at' => now(),
        ])->save();

        return $plain;
    }

    public function plainApiKey(): ?string
    {
        return $this->api_key_encrypted ? Crypt::decryptString($this->api_key_encrypted) : null;
    }

    public static function findByApiKey(string $plain): ?self
    {
        return static::withTrashed()->where('api_key_hash', hash('sha256', $plain))->first();
    }

    public function maskedKey(): ?string
    {
        return $this->api_key_prefix ? $this->api_key_prefix.str_repeat('•', 12) : null;
    }

    // ---- validity / IP ----------------------------------------------------

    /** Shop columns an admin can hide per company (Company → Field access → Customer): key => label. */
    public const SHOP_COLUMNS = [
        'ITCODE' => 'Code', 'ITDESC' => 'Description', 'size' => 'Size', 'unit_price' => 'Unit Price', 'ITORIGIN' => 'Origin',
        'ITBRND' => 'Brand', 'ITSCAT' => 'Year', 'OFFER' => 'Offer', 'stock' => 'Stock',
    ];

    /**
     * Product file keys the API returns for this company (Company → Field access → API); null = every key.
     * ITCODE is always included.
     *
     * @return list<string>|null
     */
    public function apiFieldKeys(): ?array
    {
        $keys = array_values(array_filter(array_map('strval', (array) $this->api_fields), fn ($k) => $k !== ''));

        return $keys === [] ? null : array_values(array_unique(['ITCODE', ...$keys]));
    }

    /**
     * What this company's portal users see in the Shop: standard columns (SHOP_COLUMNS) and any other
     * product file keys ticked (shown as extra columns); null = the standard columns.
     *
     * @return list<string>|null
     */
    public function shopColumnKeys(): ?array
    {
        $keys = array_values(array_unique(array_filter(array_map('strval', (array) $this->shop_columns),
            fn ($k) => $k !== '' && ! str_starts_with($k, '_') && ! self::isPriceKey($k)))); // ticked before: still not shown

        return $keys === [] ? null : $keys;
    }

    /**
     * Product price fields (SPRICE, SPRICE1, CPRICE, CPRICE1, FITTPRICE, WPRICE …): never a Shop column;
     * customers see one price, Unit Price, chosen on Company → Edit → Shop.
     */
    public static function isPriceKey(string $key): bool
    {
        return str_contains(strtoupper($key), 'PRICE') && $key !== 'unit_price';
    }

    /**
     * Product file keys ticked for the Shop besides the standard columns (e.g. PACKING, ITWGHT).
     *
     * @return list<string>
     */
    public function shopExtraKeys(): array
    {
        return array_values(array_diff($this->shopColumnKeys() ?? [], array_keys(self::SHOP_COLUMNS), ['STOCK']));
    }

    /** API access switched on by an admin (company form → API access, column companies.api_enabled). */
    public function hasApiAccess(): bool
    {
        return (bool) $this->api_enabled;
    }

    public function isWithinContract(): bool
    {
        $today = now()->startOfDay();

        return (! $this->valid_from || $this->valid_from->lte($today))
            && (! $this->valid_until || $this->valid_until->gte($today));
    }

    /** Registered on the website and not approved (activated) by an admin yet. */
    public function isPendingApproval(): bool
    {
        return $this->registered_at !== null && ! $this->is_active;
    }

    /** @return list<string> */
    public function allowedIpList(): array
    {
        return self::parseIps($this->allowed_ips);
    }

    public function ipAllowed(?string $ip): bool
    {
        if (! $this->ip_restriction) {
            return true;
        }
        $list = $this->allowedIpList();

        return $ip !== null && $list !== [] && IpUtils::checkIp($ip, $list);
    }

    /** @return list<string> */
    public static function parseIps(?string $raw): array
    {
        return array_values(array_unique(array_filter(array_map('trim', preg_split('/[\s,;]+/', (string) $raw)))));
    }

    /**
     * Validate an IP/CIDR entry (IPv4/IPv6). Returns an error message or null.
     * Blocks catch-all and (for self-service) private/reserved ranges (§8.4 safeguards).
     */
    public static function ipError(string $entry, bool $allowPrivate = false): ?string
    {
        [$ip, $bits] = array_pad(explode('/', $entry, 2), 2, null);
        if (! filter_var($ip, FILTER_VALIDATE_IP)) {
            return "'$entry' is not a valid IPv4/IPv6 address or CIDR range.";
        }
        $v6 = str_contains($ip, ':');
        if ($bits !== null) {
            if (! ctype_digit($bits) || (int) $bits > ($v6 ? 128 : 32)) {
                return "'$entry' has an invalid CIDR prefix.";
            }
            if ((int) $bits < ($v6 ? 32 : 8)) {
                return "'$entry' is too broad (catch-all ranges such as 0.0.0.0/0 are not allowed).";
            }
        }
        if (! $allowPrivate && ! filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
            return "'$entry' is a private or reserved address; use your public IP.";
        }

        return null;
    }

    /** Validate a whole list; returns error messages (duplicates included). */
    public static function ipListErrors(?string $raw, bool $allowPrivate = false): array
    {
        $entries = array_filter(array_map('trim', preg_split('/[\s,;]+/', (string) $raw)));
        $errors = [];
        foreach (array_count_values($entries) as $entry => $n) {
            if ($n > 1) {
                $errors[] = "'$entry' is listed more than once.";
            }
        }
        foreach (array_unique($entries) as $entry) {
            if ($e = self::ipError($entry, $allowPrivate)) {
                $errors[] = $e;
            }
        }

        return $errors;
    }

    public function scopeContractExpiringWithin(Builder $q, int $days): Builder
    {
        return $q->whereBetween('valid_until', [now()->toDateString(), now()->addDays($days)->toDateString()]);
    }
}
