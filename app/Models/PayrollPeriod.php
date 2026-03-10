<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Payroll period model.
 */
class PayrollPeriod extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'period_start', 'period_end', 'pay_date', 'status',
        'processed_by', 'processed_at', 'remarks',
    ];

    protected $casts = [
        'period_start' => 'date',
        'period_end' => 'date',
        'pay_date' => 'date',
        'processed_at' => 'datetime',
    ];

    /**
     * Get the processor.
     */
    public function processedBy()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    /**
     * Get payroll records.
     */
    public function payrolls()
    {
        return $this->hasMany(Payroll::class);
    }
}
