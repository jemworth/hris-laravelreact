<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Request;

/**
 * Service for activity logging (audit trail).
 */
class ActivityLogService
{
    /**
     * Log an action on a model.
     *
     * @param  string  $action  created|updated|deleted
     * @param  Model|null  $model  The model being acted upon
     * @param  array|null  $old  Old values (for update/delete)
     * @param  array|null  $new  New values (for create/update)
     */
    public function log(string $action, ?Model $model = null, ?array $old = null, ?array $new = null, ?string $description = null): ActivityLog
    {
        $modelType = $model ? get_class($model) : null;
        $modelId = optional($model)->getKey();

        return ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'model_type' => $modelType ?? '',
            'model_id' => $modelId,
            'old_values' => $old,
            'new_values' => $new,
            'ip_address' => Request::ip(),
            'description' => $description,
        ]);
    }

    /**
     * Log a create action.
     */
    public function logCreate(Model $model, array $attributes = []): ActivityLog
    {
        $new = !empty($attributes) ? $attributes : $model->getAttributes();

        return $this->log('created', $model, null, $new);
    }

    /**
     * Log an update action.
     */
    public function logUpdate(Model $model, array $old, array $new): ActivityLog
    {
        return $this->log('updated', $model, $old, $new);
    }

    /**
     * Log a delete action.
     */
    public function logDelete(Model $model, array $attributes = []): ActivityLog
    {
        $old = !empty($attributes) ? $attributes : $model->getAttributes();

        return $this->log('deleted', $model, $old, null);
    }
}
