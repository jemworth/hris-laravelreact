<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Department model.
 */
class Department extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'code', 'description', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get positions in this department.
     */
    public function positions()
    {
        return $this->hasMany(Position::class);
    }

    /**
     * Get employees in this department.
     */
    public function employees()
    {
        return $this->hasMany(Employee::class);
    }

    /**
     * Get job postings for this department.
     */
    public function jobPostings()
    {
        return $this->hasMany(JobPosting::class);
    }
}
