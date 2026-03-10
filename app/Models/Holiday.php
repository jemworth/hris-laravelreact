<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Holiday model.
 */
class Holiday extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'date', 'type', 'rate', 'is_recurring', 'description'];

    protected $casts = [
        'date' => 'date',
        'rate' => 'decimal:2',
        'is_recurring' => 'boolean',
    ];
}
