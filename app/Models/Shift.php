<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Shift model.
 */
class Shift extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'start_time', 'end_time', 'break_minutes', 'is_night_shift',
    ];

    protected $casts = [
        'is_night_shift' => 'boolean',
    ];

    /**
     * Get employees assigned to this shift.
     */
    public function employees()
    {
        return $this->hasMany(Employee::class);
    }
}
