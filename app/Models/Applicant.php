<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Applicant model (Recruitment/ATS).
 */
class Applicant extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_posting_id', 'first_name', 'last_name', 'middle_name',
        'email', 'phone', 'address', 'resume_path', 'status', 'applied_at', 'notes',
    ];

    protected $casts = [
        'applied_at' => 'date',
    ];

    /**
     * Get the job posting.
     */
    public function jobPosting()
    {
        return $this->belongsTo(JobPosting::class);
    }

    /**
     * Get interviews.
     */
    public function interviews()
    {
        return $this->hasMany(ApplicantInterview::class);
    }

    /**
     * Get offer letters.
     */
    public function offerLetters()
    {
        return $this->hasMany(OfferLetter::class);
    }

    /**
     * Get full name.
     */
    public function getFullNameAttribute(): string
    {
        $parts = array_filter([$this->first_name, $this->middle_name, $this->last_name]);
        return implode(' ', $parts);
    }
}
