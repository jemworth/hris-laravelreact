<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Position model.
 */
class Position extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'code', 'department_id', 'description',
        'min_salary', 'max_salary', 'is_active',
    ];

    protected $casts = [
        'min_salary' => 'decimal:2',
        'max_salary' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    /**
     * Get the department.
     */
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Get employees with this position.
     */
    public function employees()
    {
        return $this->hasMany(Employee::class);
    }

    /**
     * Get job postings for this position.
     */
    public function jobPostings()
    {
        return $this->hasMany(JobPosting::class);
    }
}
