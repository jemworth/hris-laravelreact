<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Employee model.
 */
class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id', 'first_name', 'last_name', 'middle_name', 'suffix',
        'email', 'phone', 'mobile', 'address', 'birth_date', 'gender', 'civil_status', 'nationality',
        'sss_number', 'philhealth_number', 'pagibig_number', 'tin',
        'department_id', 'position_id', 'shift_id', 'employment_type', 'date_hired', 'date_regularized', 'date_separated',
        'monthly_salary', 'daily_rate', 'working_days_per_month', 'regular_start_time', 'regular_end_time',
        'employment_status', 'pin', 'user_id', 'photo_path', 'emergency_contact', 'remarks',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'date_hired' => 'date',
        'date_regularized' => 'date',
        'date_separated' => 'date',
        'monthly_salary' => 'decimal:2',
        'daily_rate' => 'decimal:2',
    ];

    /**
     * Get the department.
     */
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Get the position.
     */
    public function position()
    {
        return $this->belongsTo(Position::class);
    }

    /**
     * Get the shift.
     */
    public function shift()
    {
        return $this->belongsTo(Shift::class);
    }

    /**
     * Get the user account.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get attendance records.
     */
    public function attendance()
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * Get leave requests.
     */
    public function employeeLeaves()
    {
        return $this->hasMany(EmployeeLeave::class);
    }

    /**
     * Get leave balances.
     */
    public function leaveBalances()
    {
        return $this->hasMany(LeaveBalance::class);
    }

    /**
     * Get payroll records.
     */
    public function payrolls()
    {
        return $this->hasMany(Payroll::class);
    }

    /**
     * Get employee allowances.
     */
    public function employeeAllowances()
    {
        return $this->hasMany(EmployeeAllowance::class);
    }

    /**
     * Get employee deductions.
     */
    public function employeeDeductions()
    {
        return $this->hasMany(EmployeeDeduction::class);
    }

    /**
     * Get performance reviews.
     */
    public function performanceReviews()
    {
        return $this->hasMany(PerformanceReview::class);
    }

    /**
     * Get performance goals.
     */
    public function performanceGoals()
    {
        return $this->hasMany(PerformanceGoal::class);
    }

    /**
     * Get onboarding tasks.
     */
    public function onboardingTasks()
    {
        return $this->hasMany(OnboardingTask::class)->where('is_template', false)->orderBy('sort_order');
    }

    /**
     * Get employee documents.
     */
    public function documents()
    {
        return $this->hasMany(EmployeeDocument::class, 'employee_id');
    }

    /**
     * Get employee trainings.
     */
    public function employeeTrainings()
    {
        return $this->hasMany(EmployeeTraining::class);
    }

    /**
     * Get trainings assigned to this employee.
     */
    public function trainings()
    {
        return $this->belongsToMany(Training::class, 'employee_trainings')
            ->withPivot('status', 'completion_date', 'certificate_path')
            ->withTimestamps();
    }

    /**
     * Get assigned assets.
     */
    public function assignedAssets()
    {
        return $this->hasMany(Asset::class, 'assigned_employee_id');
    }

    /**
     * Get full name.
     */
    public function getFullNameAttribute(): string
    {
        $parts = array_filter([$this->first_name, $this->middle_name, $this->last_name, $this->suffix]);
        return implode(' ', $parts);
    }
}
