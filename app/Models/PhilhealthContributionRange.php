<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * PhilHealth contribution range model (Philippines).
 */
class PhilhealthContributionRange extends Model
{
    use HasFactory;

    protected $table = 'philhealth_contribution_ranges';

    protected $fillable = [
        'salary_min', 'salary_max', 'employee_contribution', 'employer_contribution',
        'total_contribution', 'premium_base', 'sort_order',
        'is_active', 'effective_from', 'effective_to',
    ];

    protected $casts = [
        'salary_min' => 'decimal:2',
        'salary_max' => 'decimal:2',
        'employee_contribution' => 'decimal:2',
        'employer_contribution' => 'decimal:2',
        'total_contribution' => 'decimal:2',
        'premium_base' => 'decimal:2',
        'is_active' => 'boolean',
        'effective_from' => 'date',
        'effective_to' => 'date',
    ];
}
