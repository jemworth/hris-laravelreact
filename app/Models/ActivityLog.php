<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Activity log model for audit trail.
 */
class ActivityLog extends Model
{
    protected $table = 'activity_logs';

    protected $fillable = [
        'user_id', 'action', 'model_type', 'model_id',
        'old_values', 'new_values', 'ip_address', 'description',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the subject model type (short name).
     */
    public function getSubjectTypeAttribute(): string
    {
        return class_basename($this->model_type);
    }
}
