<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Performance review model.
 */
class PerformanceReview extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id', 'review_period', 'review_date', 'reviewer_id',
        'overall_rating', 'strengths', 'improvements', 'goals', 'status',
    ];

    protected $casts = [
        'review_date' => 'date',
        'overall_rating' => 'decimal:2',
    ];

    /**
     * Get the employee.
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Get the reviewer.
     */
    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    /**
     * Get the KPIs.
     */
    public function kpis()
    {
        return $this->hasMany(PerformanceKpi::class, 'review_id');
    }
}

