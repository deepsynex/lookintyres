<?php

namespace App\Feed;

use App\Models\ApiField;
use App\Models\Company;
use App\Models\FieldProfile;
use Illuminate\Support\Facades\Cache;

/**
 * The effective, whitelisted list of output fields for one caller (PLAN §5).
 * Responses are built ONLY from this list. Keys are output (API) keys.
 *
 * Computed stock fields use pseudo JSON keys: "_total" (total_stock) and "_stocks" (stocks[]).
 */
final class FieldSet
{
    /** @param array<string, array{json_key: string, type: string, group: string, label: string, filterable: bool, sortable: bool, sensitive: bool, description: ?string}> $fields */
    public function __construct(public readonly array $fields) {}

    public static function forCompany(Company $company): self
    {
        $key = 'fieldset.company.'.$company->id.'.'.$company->updated_at?->timestamp.'.'.self::catalogueVersion();

        return new self(Cache::remember($key, 3600, function () use ($company) {
            $ids = $company->fieldProfile?->apiFields()->pluck('api_fields.id')->all() ?? [];
            $ids = array_fill_keys($ids, true);
            foreach ((array) $company->allowed_fields as $id => $on) {
                $ids[(int) $id] = (bool) $on;
            }

            return self::build(array_keys(array_filter($ids)));
        }));
    }

    public static function forProfile(FieldProfile $profile): self
    {
        return new self(self::build($profile->apiFields()->pluck('api_fields.id')->all()));
    }

    /** Every active field (admin Feed Browser for Super Admin). */
    public static function all(bool $includeSensitive = true): self
    {
        $q = ApiField::query()->where('is_active', true);
        if (! $includeSensitive) {
            $q->where('is_sensitive', false);
        }

        return new self(self::build($q->pluck('id')->all()));
    }

    /** @param list<int> $ids */
    private static function build(array $ids): array
    {
        if ($ids === []) {
            return [];
        }

        return ApiField::query()
            ->whereIn('id', $ids)
            ->where('is_active', true) // disabled fields are hidden from everyone
            ->orderBy('sort_order')->orderBy('id')
            ->get()
            ->mapWithKeys(fn (ApiField $f) => [$f->api_key => [
                'json_key' => $f->json_key,
                'type' => $f->type,
                'group' => $f->group,
                'label' => $f->label,
                'filterable' => (bool) $f->filterable,
                'sortable' => (bool) $f->sortable,
                'sensitive' => (bool) $f->is_sensitive,
                'description' => $f->description,
            ]])
            ->all();
    }

    /** Bumped whenever an ApiField / profile changes, so cached field sets refresh. */
    public static function catalogueVersion(): int
    {
        return (int) Cache::get('fieldset.version', 1);
    }

    public static function bumpCatalogue(): void
    {
        Cache::forever('fieldset.version', self::catalogueVersion() + 1);
    }

    public function has(string $apiKey): bool
    {
        return isset($this->fields[$apiKey]);
    }

    public function get(string $apiKey): ?array
    {
        return $this->fields[$apiKey] ?? null;
    }

    /** @return list<string> */
    public function keys(): array
    {
        return array_keys($this->fields);
    }

    public function hasPrice(): bool
    {
        foreach ($this->fields as $f) {
            if ($f['group'] === 'Price' && $f['type'] === 'number') {
                return true;
            }
        }

        return false;
    }

    /** Restrict to the requested `fields=` subset; unknown/hidden names are silently dropped (§5 rule 4). */
    public function only(?array $apiKeys): self
    {
        if (! $apiKeys) {
            return $this;
        }

        return new self(array_intersect_key($this->fields, array_flip($apiKeys)));
    }

    public function without(string ...$apiKeys): self
    {
        return new self(array_diff_key($this->fields, array_flip($apiKeys)));
    }

    /** Stable hash of the field list (ETag + download file names). */
    public function hash(): string
    {
        $parts = [];
        foreach ($this->fields as $k => $f) {
            $parts[] = $k.'='.$f['json_key'];
        }

        return substr(sha1(implode('|', $parts)), 0, 12);
    }

    public function isEmpty(): bool
    {
        return $this->fields === [];
    }
}
