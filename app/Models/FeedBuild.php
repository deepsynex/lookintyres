<?php

namespace App\Models;

use App\Models\Concerns\TracksActor;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Append-only feed build history (PLAN §3.1 step 7). */
class FeedBuild extends Model
{
    use TracksActor;

    public const UPDATED_AT = null;

    public const STATUSES = ['built' => 'Built', 'skipped' => 'Skipped', 'rejected' => 'Rejected', 'failed' => 'Failed', 'rolled_back' => 'Rolled back'];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['product_mtime' => 'datetime', 'stock_mtime' => 'datetime', 'created_at' => 'datetime'];
    }

    public function triggeredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'triggered_by')->withTrashed();
    }
}
