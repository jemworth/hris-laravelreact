<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EssController;
use App\Http\Controllers\TimeClockController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\SssRangeController;
use App\Http\Controllers\PhilhealthRangeController;
use App\Http\Controllers\PagibigRangeController;
use App\Http\Controllers\LeaveTypeController;
use App\Http\Controllers\EmployeeLeaveController;
use App\Http\Controllers\LeaveBalanceController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\HolidayController;
use App\Http\Controllers\AllowanceTypeController;
use App\Http\Controllers\DeductionTypeController;
use App\Http\Controllers\ShiftController;
use App\Http\Controllers\PayrollPeriodController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\JobPostingController;
use App\Http\Controllers\ApplicantController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\PerformanceGoalController;
use App\Http\Controllers\PerformanceReviewController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\EmployeeDocumentController;
use App\Http\Controllers\ApplicantInterviewController;
use App\Http\Controllers\OfferLetterController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\TrainingController;
use App\Http\Controllers\EmployeeTrainingController;
use App\Http\Controllers\ComplianceController;
use App\Http\Controllers\DtrController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ChartOfAccountController;
use App\Http\Controllers\JournalEntryController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PermissionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('react-app');
})->middleware('auth');

Route::get('/time-clock', [TimeClockController::class, 'index'])->name('time-clock.index');
Route::post('/time-clock/clock-in', [TimeClockController::class, 'clockIn'])->name('time-clock.clock-in');
Route::post('/time-clock/clock-out', [TimeClockController::class, 'clockOut'])->name('time-clock.clock-out');

Route::get('/login', function () {
    return redirect('/auth');
})->name('login')->middleware('guest');

Route::get('/auth', function () {
    return view('react-app');
})->middleware('guest');

Route::post('/login', [LoginController::class, 'login'])->middleware('guest');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Force React app rendering for ESS pages (except server-generated PDF endpoint).
Route::middleware(['auth', 'ess.employee'])->get('/ess/{any?}', function () {
    return view('react-app');
})->where('any', '^(?!payslips/[^/]+/pdf$).*$');

// Force React app rendering for authenticated admin/staff pages.
// Keep server-generated file endpoints excluded so downloads still work.
Route::middleware(['auth', 'redirect.employee.to.ess'])->get('/{any}', function () {
    return view('react-app');
})->where('any', '^(?!api(?:/|$)|react(?:/|$)|storage(?:/|$)|_debugbar(?:/|$)|login$|logout$|time-clock(?:/|$)|dtr/[^/]+/pdf/[^/]+$|dtr/pdf-all/[^/]+$|reports/export-csv$|employees/[^/]+/documents/[^/]+/download$|payroll-periods/[^/]+/payroll/[^/]+/pdf$).*$');

Route::middleware(['auth'])->group(function () {
    Route::post('notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.mark-read')->where('notification', '[0-9]+');
    Route::post('notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.mark-all-read');

    Route::get('profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('profile/change-password', [ProfileController::class, 'showChangePasswordForm'])->name('profile.change-password');
    Route::put('profile/change-password', [ProfileController::class, 'updatePassword'])->name('profile.change-password.update');

    Route::middleware(['auth', 'ess.employee'])->prefix('ess')->name('ess.')->group(function () {
        Route::get('/dashboard', [EssController::class, 'dashboard'])->name('dashboard');
        Route::post('/clock-in', [EssController::class, 'clockIn'])->name('clock-in');
        Route::post('/clock-out', [EssController::class, 'clockOut'])->name('clock-out');
        Route::get('/payslips', [EssController::class, 'payslips'])->name('payslips');
        Route::get('/payslips/{id}/pdf', [EssController::class, 'payslipPdf'])->name('payslips.pdf');
        Route::get('/payslips/{id}', [EssController::class, 'showPayslip'])->name('payslips.show');
        Route::get('/leave-requests', [EssController::class, 'leaveRequests'])->name('leave-requests.index');
        Route::get('/leave-requests/create', [EssController::class, 'createLeaveRequest'])->name('leave-requests.create');
        Route::post('/leave-requests', [EssController::class, 'storeLeaveRequest'])->name('leave-requests.store');
        Route::get('/attendance', [EssController::class, 'attendance'])->name('attendance');
        Route::get('/profile', [EssController::class, 'profile'])->name('profile.show');
        Route::get('/profile/edit', [EssController::class, 'editProfile'])->name('profile.edit');
        Route::put('/profile', [EssController::class, 'updateProfile'])->name('profile.update');
        Route::get('/announcements', [EssController::class, 'announcements'])->name('announcements');
    });

    Route::middleware(['redirect.employee.to.ess'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Employee Database
    Route::resource('employees', EmployeeController::class);
    Route::get('employees/{employee}/documents/{document}/download', [EmployeeDocumentController::class, 'download'])->name('employees.documents.download');
    Route::resource('employees.documents', EmployeeDocumentController::class)->except(['show']);
    Route::resource('departments', DepartmentController::class)->except(['show']);
    Route::resource('positions', PositionController::class)->except(['show']);

    // Benefits - SSS, PhilHealth, Pag-IBIG
    Route::resource('sss-ranges', SssRangeController::class)->except(['show']);
    Route::resource('philhealth-ranges', PhilhealthRangeController::class)->except(['show']);
    Route::resource('pagibig-ranges', PagibigRangeController::class)->except(['show']);

    // Leave Management
    Route::resource('leave-types', LeaveTypeController::class)->except(['show']);
    Route::get('employee-leaves', [EmployeeLeaveController::class, 'index'])->name('employee-leaves.index');
    Route::get('employee-leaves/create', [EmployeeLeaveController::class, 'create'])->name('employee-leaves.create');
    Route::post('employee-leaves', [EmployeeLeaveController::class, 'store'])->name('employee-leaves.store');
    Route::get('employee-leaves/{employee_leave}', [EmployeeLeaveController::class, 'show'])->name('employee-leaves.show');
    Route::get('employee-leaves/{employee_leave}/edit', [EmployeeLeaveController::class, 'edit'])->name('employee-leaves.edit');
    Route::put('employee-leaves/{employee_leave}', [EmployeeLeaveController::class, 'update'])->name('employee-leaves.update');
    Route::delete('employee-leaves/{employee_leave}', [EmployeeLeaveController::class, 'destroy'])->name('employee-leaves.destroy');
    Route::post('employee-leaves/{employee_leave}/approve', [EmployeeLeaveController::class, 'approve'])->name('employee-leaves.approve');
    Route::post('employee-leaves/{employee_leave}/reject', [EmployeeLeaveController::class, 'reject'])->name('employee-leaves.reject');
    Route::get('leave-balances', [LeaveBalanceController::class, 'index'])->name('leave-balances.index');
    Route::get('leave-balances/{leave_balance}/edit', [LeaveBalanceController::class, 'edit'])->name('leave-balances.edit');
    Route::put('leave-balances/{leave_balance}', [LeaveBalanceController::class, 'update'])->name('leave-balances.update');
    Route::post('leave-balances/initialize', [LeaveBalanceController::class, 'initialize'])->name('leave-balances.initialize');

    // Shifts
    Route::resource('shifts', ShiftController::class)->except(['show']);

    // Attendance
    Route::get('attendance/monthly', [AttendanceController::class, 'monthly'])->name('attendance.monthly');
    Route::get('attendance/day-data', [AttendanceController::class, 'dayData'])->name('attendance.day-data');
    Route::post('attendance/bulk-update', [AttendanceController::class, 'bulkUpdate'])->name('attendance.bulk-update');
    Route::post('attendance/clear-date', [AttendanceController::class, 'clearDate'])->name('attendance.clear-date');
    Route::resource('attendance', AttendanceController::class);

    // DTR (Daily Time Record) PDF
    Route::get('dtr', [DtrController::class, 'index'])->name('dtr.index');
    Route::get('dtr/{employee}/pdf/{payroll_period}', [DtrController::class, 'pdf'])->name('dtr.pdf');
    Route::get('dtr/pdf-all/{payroll_period}', [DtrController::class, 'pdfAll'])->name('dtr.pdf-all');

    // Holidays
    Route::resource('holidays', HolidayController::class)->except(['show']);

    // Allowances & Deductions
    Route::resource('allowance-types', AllowanceTypeController::class)->except(['show']);
    Route::resource('deduction-types', DeductionTypeController::class)->except(['show']);

    // Payroll
    Route::resource('payroll-periods', PayrollPeriodController::class);
    Route::get('payroll-periods/{payroll_period}/payroll', [PayrollController::class, 'index'])->name('payroll.index');
    Route::post('payroll-periods/{payroll_period}/generate', [PayrollController::class, 'generate'])->name('payroll.generate');
    Route::get('payroll-periods/{payroll_period}/payroll/{payroll}/pdf', [PayrollController::class, 'viewPdf'])->name('payroll.pdf');
    Route::get('payroll-periods/{payroll_period}/payroll/{payroll}', [PayrollController::class, 'show'])->name('payroll.show');

    // Recruitment
    Route::resource('job-postings', JobPostingController::class);
    Route::resource('applicants', ApplicantController::class)->except(['index']);
    Route::get('applicants/{applicant}/hire', [ApplicantController::class, 'hireForm'])->name('applicants.hire-form');
    Route::post('applicants/{applicant}/hire', [ApplicantController::class, 'hire'])->name('applicants.hire');
    Route::resource('applicants.interviews', ApplicantInterviewController::class)->except(['show']);
    Route::post('applicants/{applicant}/offer-letters/{offer_letter}/mark-sent', [OfferLetterController::class, 'markSent'])->name('applicants.offer-letters.mark-sent');
    Route::resource('applicants.offer-letters', OfferLetterController::class)->except(['show']);

    // Announcements
    Route::resource('announcements', AnnouncementController::class)->except(['show']);

    // Performance
    Route::resource('performance-goals', PerformanceGoalController::class)->except(['show']);
    Route::resource('performance-reviews', PerformanceReviewController::class);

    // Training & Development
    Route::resource('trainings', TrainingController::class);
    Route::post('trainings/{training}/employee-trainings', [EmployeeTrainingController::class, 'store'])->name('trainings.employee-trainings.store');
    Route::delete('trainings/{training}/employee-trainings/{employee_training}', [EmployeeTrainingController::class, 'destroy'])->name('trainings.employee-trainings.destroy');

    // Compliance
    Route::get('compliance/expiring-documents', [ComplianceController::class, 'expiringDocuments'])->name('compliance.expiring-documents');

    // Accounting
    Route::get('chart-of-accounts', [ChartOfAccountController::class, 'index'])->name('chart-of-accounts.index');
    Route::resource('journal-entries', JournalEntryController::class)->only(['index', 'show']);

    // Assets
    Route::resource('assets', AssetController::class);

    // Reports
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/employee-demographics', [ReportController::class, 'employeeDemographics'])->name('reports.employee-demographics');
    Route::get('reports/attendance-summary', [ReportController::class, 'attendanceSummary'])->name('reports.attendance-summary');
    Route::get('reports/leave-utilization', [ReportController::class, 'leaveUtilization'])->name('reports.leave-utilization');
    Route::get('reports/payroll-register', [ReportController::class, 'payrollRegister'])->name('reports.payroll-register');
    Route::get('reports/tax-contributions', [ReportController::class, 'taxContributions'])->name('reports.tax-contributions');
    Route::get('reports/performance-trends', [ReportController::class, 'performanceTrends'])->name('reports.performance-trends');
    Route::get('reports/export-csv', [ReportController::class, 'exportCsv'])->name('reports.export-csv');

    // Audit Log (admin only)
    Route::get('activity-log', [ActivityLogController::class, 'index'])->name('activity-log.index')->middleware('role:admin');

    // User Management
    Route::resource('users', UserController::class)->except(['show'])->middleware('permission:manage users');

    // Roles & Permissions
    Route::get('roles', [RoleController::class, 'index'])->name('roles.index')->middleware('permission:manage roles');
    Route::post('roles/sync-permissions', [RoleController::class, 'syncPermissions'])->name('roles.sync-permissions')->middleware('permission:manage roles');
    Route::get('roles/create', [RoleController::class, 'create'])->name('roles.create')->middleware('permission:manage roles');
    Route::post('roles', [RoleController::class, 'store'])->name('roles.store')->middleware('permission:manage roles');
    Route::get('roles/{role}/edit', [RoleController::class, 'edit'])->name('roles.edit')->middleware('permission:manage roles');
    Route::put('roles/{role}', [RoleController::class, 'update'])->name('roles.update')->middleware('permission:manage roles');
    Route::delete('roles/{role}', [RoleController::class, 'destroy'])->name('roles.destroy')->middleware('permission:manage roles');
    Route::get('permissions', [PermissionController::class, 'index'])->name('permissions.index')->middleware('permission:manage permissions');
    Route::post('permissions', [PermissionController::class, 'store'])->name('permissions.store')->middleware('permission:manage permissions');
    Route::put('permissions/{permission}', [PermissionController::class, 'update'])->name('permissions.update')->middleware('permission:manage permissions');
    Route::delete('permissions/{permission}', [PermissionController::class, 'destroy'])->name('permissions.destroy')->middleware('permission:manage permissions');
    });
});

// Backward compatibility for old /react-prefixed URLs.
Route::get('/react/{any}', function ($any) {
    return redirect('/' . ltrim((string) $any, '/'));
})->where('any', '.*');

Route::get('/react', function () {
    return redirect('/');
});

