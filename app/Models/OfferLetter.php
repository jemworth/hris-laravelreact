<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Offer letter model.
 */
class OfferLetter extends Model
{
    use HasFactory;

    protected $fillable = [
        'applicant_id', 'position_id', 'salary', 'start_date', 'status', 'sent_at', 'notes',
    ];

    protected $casts = [
        'salary' => 'decimal:2',
        'start_date' => 'date',
        'sent_at' => 'datetime',
    ];

    public function applicant()
    {
        return $this->belongsTo(Applicant::class);
    }

    public function position()
    {
        return $this->belongsTo(Position::class);
    }
}
