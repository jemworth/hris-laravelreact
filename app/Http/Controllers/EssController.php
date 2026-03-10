<?php

namespace App\Http\Controllers;

use App\Helpers\ListParams;
use App\Http\Requests\StoreEssLeaveRequest;
use App\Http\Requests\UpdateEssProfileRequest;
use App\Services\EssService;
use App\Services\EmployeeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller for Employee Self-Service (ESS) portal.
 */
class EssController extends Controller
{
    /** @var EssService */
    protected $essService;

    /** @var EmployeeService */
    protected $employeeService;

    public function __construct(EssService $essService, EmployeeService $employeeService)
    {
        $this->essService = $essService;
        $this->employeeService = $employeeService;
    }

    /**
     * Get the authenticated employee.
     */
    protected function getEmployee()
    {
        return auth()->user()->employee;
    }

    /**
     * ESS Dashboard.
     */
    public function dashboard(Request $request): View
    {
        $employee = $this->getEmployee();
        $payslips = $this->essService->getPayslipsForEmployee($employee, 5)->items();
        $leaveRequests = $this->essService->getLeaveRequestsForEmployee($employee, 5)->items();
        $announcements = $this->essService->getPublishedAnnouncements(3)->items();

        $calYear = (int) ($request->get('year') ?? now()->year);
        $calMonth = (int) ($request->get('month') ?? now()->month);
        $calYear = max(2010, min(2040, $calYear));
        $calMonth = max(1, min(12, $calMonth));

        $calDate = \Carbon\Carbon::createFromDate($calYear, $calMonth, 1);
        $birthdaysThisMonth = $this->essService->getBirthdaysForMonth($calYear, $calMonth, 10);
        $holidaysThisMonth = $this->essService->getHolidaysForMonth($calYear, $calMonth);
        $leaveDaysThisMonth = $this->essService->getEmployeeLeaveDaysForMonth($employee, $calYear, $calMonth);

        $prevDate = $calDate->copy()->subMonth();
        $nextDate = $calDate->copy()->addMonth();
        $prevUrl = route('ess.dashboard', ['year' => $prevDate->year, 'month' => $prevDate->month]);
        $nextUrl = route('ess.dashboard', ['year' => $nextDate->year, 'month' => $nextDate->month]);
        $todayUrl = route('ess.dashboard');
        $isViewingCurrentMonth = $calYear === (int) now()->year && $calMonth === (int) now()->month;

        return view('ess.dashboard', compact(
            'employee', 'payslips', 'leaveRequests', 'announcements', 'birthdaysThisMonth',
            'holidaysThisMonth', 'leaveDaysThisMonth', 'calDate', 'prevUrl', 'nextUrl', 'todayUrl', 'isViewingCurrentMonth'
        ));
    }

    /**
     * Clock in (ESS - logged-in employee).
     */
    public function clockIn(): JsonResponse
    {
        $employee = $this->getEmployee();
        if (!$employee) {
            return response()->json(['success' => false, 'message' => 'Employee not found.'], 400);
        }

        $attendance = $this->essService->clockIn($employee, 'ESS');
        $timeIn = $attendance->time_in ? \Carbon\Carbon::parse($attendance->time_in)->format('g:i A') : null;

        return response()->json([
            'success' => true,
            'message' => 'Clocked in successfully.',
            'time_in' => $timeIn,
        ]);
    }

    /**
     * Clock out (ESS - logged-in employee).
     */
    public function clockOut(): JsonResponse
    {
        $employee = $this->getEmployee();
        if (!$employee) {
            return response()->json(['success' => false, 'message' => 'Employee not found.'], 400);
        }

        $attendance = $this->essService->clockOut($employee, 'ESS');
        if (!$attendance) {
            return response()->json(['success' => false, 'message' => 'No clock-in record found for today. Please clock in first.'], 400);
        }

        $timeIn = $attendance->time_in ? \Carbon\Carbon::parse($attendance->time_in)->format('g:i A') : null;
        $timeOut = $attendance->time_out ? \Carbon\Carbon::parse($attendance->time_out)->format('g:i A') : null;

        return response()->json([
            'success' => true,
            'message' => 'Clocked out successfully.',
            'time_in' => $timeIn,
            'time_out' => $timeOut,
            'total_hours' => $attendance->total_hours,
            'overtime_hours' => $attendance->overtime_hours ?? 0,
        ]);
    }

    /**
     * My Payslips.
     */
    public function payslips(Request $request): View
    {
        $employee = $this->getEmployee();
        $payslips = $this->essService->getPayslipsForEmployee(
            $employee,
            ListParams::perPage($request),
            $request->get('search'),
            ListParams::sortBy($request),
            ListParams::sortOrder($request)
        );

        return view('ess.payslips', compact('employee', 'payslips'));
    }

    /**
     * Show payslip.
     */
    public function showPayslip(int $id)
    {
        $employee = $this->getEmployee();
        $payroll = $this->essService->findPayrollForEmployee($id, $employee);

        if (!$payroll) {
            abort(404);
        }

        return view('ess.payslip-show', [
            'payroll' => $payroll,
            'payrollPeriod' => $payroll->payrollPeriod,
        ]);
    }

    /**
     * Generate payslip PDF (BMIS format).
     */
    public function payslipPdf(int $id)
    {
        $employee = $this->getEmployee();
        $payroll = $this->essService->findPayrollForEmployee($id, $employee);

        if (!$payroll) {
            abort(404);
        }

        $payroll->load(['employee.department', 'employee.position', 'items']);
        $logoPath = public_path('images/logo.png');
        $logoBase64 = (file_exists($logoPath)) ? base64_encode(file_get_contents($logoPath)) : null;

        $pdf = app('dompdf.wrapper')->loadView('payroll.pdf', [
            'payroll' => $payroll,
            'payrollPeriod' => $payroll->payrollPeriod,
            'logoBase64' => $logoBase64,
        ]);
        $pdf->setPaper('a5', 'landscape');
        return $pdf->stream('payslip_' . $payroll->id . '.pdf', ['Attachment' => false]);
    }

    /**
     * Leave requests index.
     */
    public function leaveRequests(Request $request): View
    {
        $employee = $this->getEmployee();
        $leaveRequests = $this->essService->getLeaveRequestsForEmployee(
            $employee,
            ListParams::perPage($request),
            ListParams::sortBy($request),
            ListParams::sortOrder($request)
        );

        return view('ess.leave-requests.index', compact('employee', 'leaveRequests'));
    }

    /**
     * Leave request create form.
     */
    public function createLeaveRequest(): View
    {
        $leaveTypes = $this->essService->getLeaveTypes();

        return view('ess.leave-requests.create', compact('leaveTypes'));
    }

    /**
     * Store leave request.
     */
    public function storeLeaveRequest(StoreEssLeaveRequest $request): RedirectResponse
    {
        $employee = $this->getEmployee();
        $leave = $this->essService->createLeaveRequest($employee, $request->validated());
        app(\App\Services\NotificationService::class)->notifyNewLeaveRequest($leave);

        return redirect()->route('ess.leave-requests.index')->with('success', 'Leave request submitted successfully.');
    }

    /**
     * My Attendance.
     */
    public function attendance(Request $request): View
    {
        $employee = $this->getEmployee();
        $attendance = $this->essService->getAttendanceForEmployee(
            $employee,
            ListParams::perPage($request),
            $request->get('date_from'),
            $request->get('date_to'),
            $request->get('search'),
            ListParams::sortBy($request),
            ListParams::sortOrder($request)
        );

        return view('ess.attendance', compact('employee', 'attendance'));
    }

    /**
     * My Profile (show).
     */
    public function profile(): View
    {
        $employee = $this->getEmployee();
        $employee->load(['department', 'position']);

        return view('ess.profile.show', compact('employee'));
    }

    /**
     * My Profile (edit form).
     */
    public function editProfile(): View
    {
        $employee = $this->getEmployee();

        return view('ess.profile.edit', compact('employee'));
    }

    /**
     * Update profile.
     */
    public function updateProfile(UpdateEssProfileRequest $request): RedirectResponse
    {
        $employee = $this->getEmployee();
        $this->employeeService->update($employee, $request->validated());

        return redirect()->route('ess.profile.show')->with('success', 'Profile updated successfully.');
    }

    /**
     * Announcements.
     */
    public function announcements(Request $request): View
    {
        $announcements = $this->essService->getPublishedAnnouncements(
            ListParams::perPage($request),
            $request->get('search'),
            ListParams::sortBy($request),
            ListParams::sortOrder($request)
        );

        return view('ess.announcements', compact('announcements'));
    }
}
