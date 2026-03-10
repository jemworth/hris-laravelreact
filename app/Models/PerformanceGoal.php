<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Performance goal model.
 */
class PerformanceGoal extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id', 'title', 'description', 'target_date', 'status', 'weight',
    ];

    protected $casts = [
        'target_date' => 'date',
        'weight' => 'decimal:2',
    ];

    /**
     * Get the employee.
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
