<?php

namespace App\Models\Concerns;

use App\Models\AuditLog;

trait Auditable
{
    public static function bootAuditable(): void
    {
        static::created(function ($model) {
            AuditLog::record('created', $model, 'Created '.class_basename($model), null, $model->getAttributes());
        });

        static::updated(function ($model) {
            AuditLog::record('updated', $model, 'Updated '.class_basename($model), $model->getOriginal(), $model->getChanges());
        });

        static::deleted(function ($model) {
            AuditLog::record('deleted', $model, 'Deleted '.class_basename($model), $model->getOriginal(), null);
        });
    }
}
