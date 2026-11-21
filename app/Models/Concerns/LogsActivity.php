<?php

namespace App\Models\Concerns;

use App\Models\ActivityLog;

/**
 * Record create/update/delete of a model in the activity log.
 *
 * Models may define `protected array $loggedEvents` to log only some events.
 */
trait LogsActivity
{
    protected static function bootLogsActivity(): void
    {
        static::created(function (self $model) {
            if ($model->logsActivityFor('created')) {
                ActivityLog::record('created', $model, $model->activityLabel());
            }
        });

        static::updated(function (self $model) {
            if (! $model->logsActivityFor('updated')) {
                return;
            }

            $changes = ActivityLog::diff($model);

            if ($changes !== []) {
                ActivityLog::record('updated', $model, $model->activityLabel(), $changes);
            }
        });

        static::deleted(function (self $model) {
            if ($model->logsActivityFor('deleted')) {
                ActivityLog::record('deleted', $model, $model->activityLabel());
            }
        });
    }

    public function logsActivityFor(string $event): bool
    {
        return in_array($event, $this->loggedEvents ?? ['created', 'updated', 'deleted'], true);
    }

    public function activityLabel(): string
    {
        return (string) ($this->title ?? $this->name ?? $this->client_name ?? '#'.$this->getKey());
    }
}
