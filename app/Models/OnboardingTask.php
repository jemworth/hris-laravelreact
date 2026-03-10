<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Onboarding task model (template or per-employee).
 */
class OnboardingTask extends Model
{
    use HasFactory;

    protected $fillable = [
        'task', 'due_date', 'completed_at', 'assigned_to', 'employee_id', 'is_template', 'sort_order',
    ];

    protected $casts = [
        'due_date' => 'date',
        'completed_at' => 'datetime',
        'is_template' => 'boolean',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function isCompleted(): bool
    {
        return (bool) $this->completed_at;
    }
}
