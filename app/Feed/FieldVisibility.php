<?php

namespace App\Feed;

use App\Models\ApiField;
use App\Models\FieldProfile;

/**
 * Effective fields = profile fields with the company's own changes on top (PLAN §5 "How it works").
 * Overrides are stored on companies.allowed_fields as {api_field_id: true|false}.
 */
final class FieldVisibility
{
    /** @return list<int> */
    public static function profileIds(?int $profileId): array
    {
        if (! $profileId) {
            return [];
        }

        return FieldProfile::query()->find($profileId)?->apiFields()->pluck('api_fields.id')->map(fn ($id) => (int) $id)->all() ?? [];
    }

    /** @return list<int> */
    public static function effectiveIds(?int $profileId, ?array $overrides): array
    {
        $ids = array_fill_keys(self::profileIds($profileId), true);
        foreach ((array) $overrides as $id => $on) {
            $ids[(int) $id] = (bool) $on;
        }

        return array_map('intval', array_keys(array_filter($ids)));
    }

    /** Store only the differences from the profile. */
    public static function overridesFor(?int $profileId, array $selectedIds): array
    {
        $profile = self::profileIds($profileId);
        $selected = array_map('intval', $selectedIds);
        $out = [];
        foreach (array_diff($selected, $profile) as $id) {
            $out[$id] = true;
        }
        foreach (array_diff($profile, $selected) as $id) {
            $out[$id] = false;
        }
        ksort($out);

        return $out;
    }

    /** Options grouped as Basic / Size / Price / Cost / Stock; sensitive ones are marked. */
    public static function groupedOptions(): array
    {
        $out = [];
        foreach (ApiField::query()->where('is_active', true)->orderBy('sort_order')->get() as $f) {
            $out[$f->group][$f->id] = $f->label.' ('.$f->api_key.')'.($f->is_sensitive ? ' — sensitive' : '');
        }

        return $out;
    }

    /** Flat [id => "Group · Label (key)"] options, keeping the field ids as keys. */
    public static function flatOptions(): array
    {
        $out = [];
        foreach (self::groupedOptions() as $group => $opts) {
            foreach ($opts as $id => $label) {
                $out[$id] = "$group · $label";
            }
        }

        return $out;
    }

    /** @return list<int> */
    public static function sensitiveIds(): array
    {
        return ApiField::query()->where('is_sensitive', true)->pluck('id')->map(fn ($id) => (int) $id)->all();
    }
}
