<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Announcement model.
 */
class Announcement extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'content', 'priority', 'publish_date', 'expiry_date',
        'is_published', 'created_by',
    ];

    protected $casts = [
        'publish_date' => 'date',
        'expiry_date' => 'date',
        'is_published' => 'boolean',
    ];

    /**
     * Get the creator.
     */
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
