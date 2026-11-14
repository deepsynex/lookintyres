<?php

namespace App\Models\Concerns;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

/**
 * Standard behaviour for business tables (PLAN §4.1):
 * soft deletes, is_active, created_by/updated_by/deleted_by filled from the
 * logged-in admin (scheduled jobs => seeded System user), field-level history.
 */
trait HasAudit
{
    use LogsActivity, SoftDeletes;

    public static function bootHasAudit(): void
    {
        static::creating(function ($model) {
            $uid = self::auditUserId();
            $model->created_by ??= $uid;
            $model->updated_by ??= $uid;
        });

        static::updating(function ($model) {
            if (! $model->isDirty('updated_by')) {
                $model->updated_by = self::auditUserId();
            }
        });

        static::deleting(function ($model) {
            if (! $model->isForceDeleting()) {
                $model->deleted_by = self::auditUserId();
                $model->saveQuietly();
            }
        });

        static::restoring(function ($model) {
            $model->deleted_by = null;
        });
    }

    protected static function auditUserId(): ?int
    {
        // Only admin users go into *_by columns; portal actions are recorded in the activity log.
        if ($id = auth('web')->id()) {
            return $id;
        }

        return User::systemId();
    }

    public function initializeHasAudit(): void
    {
        $this->mergeCasts(['is_active' => 'boolean']);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logExcept(array_merge(['updated_at', 'created_at', 'password', 'remember_token', 'api_key_hash', 'api_key_encrypted'], $this->auditHidden ?? []))
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->useLogName(class_basename(static::class));
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by')->withTrashed();
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by')->withTrashed();
    }

    public function deleter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'deleted_by')->withTrashed();
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where($this->getTable().'.is_active', true);
    }
}
