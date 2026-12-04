<?php

namespace App\Models\Concerns;

use App\Support\Actor;
use Illuminate\Support\Facades\Schema;

/**
 * Fills created_by / updated_by (App\Support\Actor: admin id, -1 = automatic, null = customer).
 * Tables written with the query builder (feed copy, seeders) set the columns themselves.
 */
trait TracksActor
{
    public static function bootTracksActor(): void
    {
        static::creating(function ($model) {
            if (! $model->tracksActor()) {
                return;
            }
            $id = Actor::id();
            if (! $model->isDirty('created_by')) {
                $model->created_by = $id;
            }
            if (! $model->isDirty('updated_by')) {
                $model->updated_by = $id;
            }
        });

        static::updating(function ($model) {
            if ($model->tracksActor() && ! $model->isDirty('updated_by')) {
                $model->updated_by = Actor::id();
            }
        });
    }

    /** @var array<string, bool> table => has the columns (checked once per request) */
    private static array $actorColumns = [];

    /** False until the migration has added the columns (code uploaded first never breaks a save). */
    public function tracksActor(): bool
    {
        return self::$actorColumns[$this->getTable()] ??= Schema::hasColumn($this->getTable(), 'created_by');
    }

    /** "Automatic", the admin's name, or null. */
    public function createdByLabel(): ?string
    {
        return Actor::label($this->created_by);
    }

    public function updatedByLabel(): ?string
    {
        return Actor::label($this->updated_by);
    }
}
