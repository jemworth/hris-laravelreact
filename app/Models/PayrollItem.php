<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Payroll item model (earnings and deductions breakdown).
 */
class PayrollItem extends Model
{
    use HasFactory;

    protected $fillable = ['payroll_id', 'type', 'name', 'amount', 'reference_type', 'reference_id'];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    /**
     * Get the payroll.
     */
    public function payroll()
    {
        return $this->belongsTo(Payroll::class);
    }
}
