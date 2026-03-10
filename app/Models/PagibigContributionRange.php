<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Pag-IBIG contribution range model (Philippines).
 */
class PagibigContributionRange extends Model
{
    use HasFactory;

    protected $table = 'pagibig_contribution_ranges';

    protected $fillable = [
        'salary_min', 'salary_max', 'employee_contribution', 'employer_contribution',
        'total_contribution', 'contribution_rate', 'sort_order',
        'is_active', 'effective_from', 'effective_to',
    ];

    protected $casts = [
        'salary_min' => 'decimal:2',
        'salary_max' => 'decimal:2',
        'employee_contribution' => 'decimal:2',
        'employer_contribution' => 'decimal:2',
        'total_contribution' => 'decimal:2',
        'contribution_rate' => 'decimal:2',
        'is_active' => 'boolean',
        'effective_from' => 'date',
        'effective_to' => 'date',
    ];
}
