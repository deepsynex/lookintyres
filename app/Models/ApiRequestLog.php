<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Append-only API call log, kept forever (PLAN §7). */
class ApiRequestLog extends Model
{
    public const UPDATED_AT = null;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'query_params' => 'array',
            'filters_used' => 'array',
            'fields_returned' => 'array',
            'ip_allowed' => 'boolean',
            'is_bot' => 'boolean',
            'created_at' => 'datetime',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class)->withTrashed();
    }

    /** Logs must never be edited: updates are refused. */
    public function save(array $options = []): bool
    {
        return $this->exists ? false : parent::save($options);
    }
}
