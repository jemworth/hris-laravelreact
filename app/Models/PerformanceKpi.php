<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Performance KPI model.
 */
class PerformanceKpi extends Model
{
    use HasFactory;

    protected $table = 'performance_kpis';

    protected $fillable = [
        'review_id', 'name', 'target', 'actual', 'score',
    ];

    protected $casts = [
        'target' => 'decimal:2',
        'actual' => 'decimal:2',
        'score' => 'decimal:2',
    ];

    /**
     * Get the performance review.
     */
    public function review()
    {
        return $this->belongsTo(PerformanceReview::class, 'review_id');
    }
}
