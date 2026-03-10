<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

/**
 * User model for HRIS authentication and authorization.
 */
class User extends Authenticatable
{
    use HasFactory, HasRoles, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'username', 'name', 'full_name', 'email', 'password', 'status', 'avatar_url',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Get the display name (full_name or name or username).
     */
    public function getDisplayNameAttribute(): string
    {
        return $this->full_name ?? $this->name ?? $this->username ?? 'User';
    }

    /**
     * Get the photo URL for display (avatar or linked employee photo).
     */
    public function getPhotoUrlAttribute(): ?string
    {
        if ($this->avatar_url) {
            return $this->avatar_url;
        }
        $employee = $this->employee;
        if ($employee && $employee->photo_path) {
            return $employee->photo_path;
        }
        return null;
    }

    /**
     * Get the employee linked to this user.
     */
    public function employee()
    {
        return $this->hasOne(Employee::class, 'user_id');
    }
}
