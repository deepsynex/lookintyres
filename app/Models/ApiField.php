<?php

namespace App\Models;

use App\Feed\FieldSet;
use App\Models\Concerns\HasAudit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/** One output field (PLAN §5). Computed stock fields use json_key "_total" / "_stocks". */
class ApiField extends Model
{
    use HasAudit;

    public const GROUPS = ['Basic' => 'Basic', 'Size' => 'Size', 'Price' => 'Price', 'Cost' => 'Cost', 'Stock' => 'Stock'];

    public const TYPES = ['string' => 'string', 'number' => 'number', 'list' => 'list'];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['is_sensitive' => 'boolean', 'is_default' => 'boolean', 'filterable' => 'boolean', 'sortable' => 'boolean'];
    }

    protected static function booted(): void
    {
        static::saved(fn () => FieldSet::bumpCatalogue());
        static::deleted(fn () => FieldSet::bumpCatalogue());
    }

    public function profiles(): BelongsToMany
    {
        return $this->belongsToMany(FieldProfile::class, 'field_profile_items')->withTimestamps();
    }
}
