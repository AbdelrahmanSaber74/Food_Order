<?php

namespace App\Traits;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

trait LogsActivity
{
    protected static function bootLogsActivity()
    {
        foreach (static::getAuditEvents() as $event) {
            static::$event(function ($model) use ($event) {
                AuditLog::create([
                    'user_id' => Auth::id(),
                    'action' => $event,
                    'model_type' => get_class($model),
                    'model_id' => $model->id,
                    'original_values' => $event === 'updated' ? $model->getOriginal() : null,
                    'new_values' => $event !== 'deleted' ? $model->getAttributes() : null,
                    'ip_address' => request()->ip(),
                ]);
            });
        }
    }

    protected static function getAuditEvents()
    {
        return ['created', 'updated', 'deleted'];
    }
}
