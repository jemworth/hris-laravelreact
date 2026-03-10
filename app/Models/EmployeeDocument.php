<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Employee document model.
 */
class EmployeeDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id', 'type', 'name', 'file_path',
        'issue_date', 'expiry_date', 'description',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'expiry_date' => 'date',
    ];

    /**
     * Get the employee.
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
