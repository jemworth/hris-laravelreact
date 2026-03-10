<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Employee training pivot model.
 */
class EmployeeTraining extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id', 'training_id', 'status',
        'completion_date', 'certificate_path',
    ];

    protected $casts = [
        'completion_date' => 'date',
    ];

    /**
     * Get the employee.
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Get the training.
     */
    public function training()
    {
        return $this->belongsTo(Training::class);
    }
}
