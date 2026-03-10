<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Journal entry model.
 */
class JournalEntry extends Model
{
    protected $fillable = ['date', 'reference', 'description', 'status'];

    protected $casts = [
        'date' => 'date',
    ];

    public function lines()
    {
        return $this->hasMany(JournalEntryLine::class);
    }
}
