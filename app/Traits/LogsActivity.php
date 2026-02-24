<?php

namespace App\Traits;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

trait LogsActivity
{
    protected static function bootLogsActivity()
    {
        static::created(function ($model) {
            static::recordActivity($model, 'created');
        });

        static::updated(function ($model) {
            static::recordActivity($model, 'updated');
        });

        static::deleted(function ($model) {
            static::recordActivity($model, 'deleted');
        });
    }

    protected static function recordActivity($model, $action)
    {
        $details = null;
        $description = "";

        if ($action === 'updated') {
            $changes = $model->getChanges();
            // Remove timestamps from logged changes
            unset($changes['updated_at']);
            
            if (empty($changes)) return;

            $details = [
                'old' => array_intersect_key($model->getOriginal(), $changes),
                'new' => $changes,
            ];
            $description = "Updated " . class_basename($model) . " #" . $model->id;
        } elseif ($action === 'created') {
            $details = $model->getAttributes();
            unset($details['created_at'], $details['updated_at'], $details['id']);
            $description = "Created " . class_basename($model) . " #" . $model->id;
        } elseif ($action === 'deleted') {
            $details = $model->getOriginal();
            $description = "Deleted " . class_basename($model) . " #" . $model->id;
        }

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'model_type' => class_basename($model),
            'model_id' => $model->id,
            'description' => $description,
            'details' => $details,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }
}
