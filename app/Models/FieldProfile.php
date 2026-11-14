<?php

namespace App\Models;

use App\Feed\FieldSet;
use App\Models\Concerns\HasAudit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Reusable field template, e.g. Retail / Dealer / Internal (PLAN §5). */
class FieldProfile extends Model
{
    use HasAudit;

    protected $guarded = ['id'];

    protected static function booted(): void
    {
        static::saved(fn () => FieldSet::bumpCatalogue());
        static::deleted(fn () => FieldSet::bumpCatalogue());
    }

    public function apiFields(): BelongsToMany
    {
        return $this->belongsToMany(ApiField::class, 'field_profile_items')->withTimestamps();
    }

    public function companies(): HasMany
    {
        return $this->hasMany(Company::class);
    }
}
