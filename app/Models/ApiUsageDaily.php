<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Nightly roll-up of api_request_logs so reports never scan the raw log (PLAN §4.2). */
class ApiUsageDaily extends Model
{
    public const UPDATED_AT = null;

    protected $table = 'api_usage_daily';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['date' => 'date'];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class)->withTrashed();
    }
}
