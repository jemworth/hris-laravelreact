<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Training model.
 */
class Training extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'description', 'start_date', 'end_date',
        'provider', 'type', 'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    /**
     * Get employee trainings (assignments).
     */
    public function employeeTrainings()
    {
        return $this->hasMany(EmployeeTraining::class);
    }

    /**
     * Get employees assigned to this training.
     */
    public function employees()
    {
        return $this->belongsToMany(Employee::class, 'employee_trainings')
            ->withPivot('status', 'completion_date', 'certificate_path')
            ->withTimestamps();
    }
}
