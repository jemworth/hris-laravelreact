<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Job posting model (Recruitment/ATS).
 */
class JobPosting extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'department_id', 'position_id', 'description', 'requirements',
        'salary_min', 'salary_max', 'employment_type', 'posted_at', 'closing_date',
        'status', 'openings',
    ];

    protected $casts = [
        'salary_min' => 'decimal:2',
        'salary_max' => 'decimal:2',
        'posted_at' => 'date',
        'closing_date' => 'date',
    ];

    /**
     * Get the department.
     */
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Get the position.
     */
    public function position()
    {
        return $this->belongsTo(Position::class);
    }

    /**
     * Get applicants.
     */
    public function applicants()
    {
        return $this->hasMany(Applicant::class);
    }
}
