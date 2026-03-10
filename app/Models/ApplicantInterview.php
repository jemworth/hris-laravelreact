<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Applicant interview model.
 */
class ApplicantInterview extends Model
{
    use HasFactory;

    protected $fillable = [
        'applicant_id', 'scheduled_at', 'interviewer_id', 'notes', 'status',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
    ];

    public function applicant()
    {
        return $this->belongsTo(Applicant::class);
    }

    public function interviewer()
    {
        return $this->belongsTo(User::class, 'interviewer_id');
    }
}
