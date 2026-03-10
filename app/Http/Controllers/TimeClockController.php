<?php

namespace App\Http\Controllers;

use App\Services\EssService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller for time clock (PIN-based clock in/out).
 */
class TimeClockController extends Controller
{
    /** @var EssService */
    protected $essService;

    public function __construct(EssService $essService)
    {
        $this->essService = $essService;
    }

    /**
     * Show time clock form (standalone kiosk page).
     */
    public function index(): View
    {
        $employees = $this->essService->getActiveEmployeesForTimeClock();

        return view('time-clock.index', compact('employees'));
    }

    /**
     * Clock in (select employee first, then PIN to confirm).
     */
    public function clockIn(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|integer|exists:employees,id',
            'pin' => 'required|string|max:20',
        ]);

        $employeeId = (int) $request->input('employee_id');
        $pin = $request->input('pin');
        $employee = $this->essService->validateEmployeePin($employeeId, $pin);

        if (!$employee) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Invalid PIN for selected employee.'], 400);
            }
            return back()->withErrors(['pin' => 'Invalid PIN for selected employee.'])->withInput();
        }

        $attendance = $this->essService->clockIn($employee, 'PIN');
        $timeIn = $attendance->time_in ? \Carbon\Carbon::parse($attendance->time_in)->format('g:i A') : null;

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Clocked in successfully. Welcome, {$employee->full_name}!",
                'time_in' => $timeIn,
            ]);
        }

        return back()->with('success', "Clocked in successfully. Welcome, {$employee->full_name}!");
    }

    /**
     * Clock out (select employee first, then PIN to confirm).
     */
    public function clockOut(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|integer|exists:employees,id',
            'pin' => 'required|string|max:20',
        ]);

        $employeeId = (int) $request->input('employee_id');
        $pin = $request->input('pin');
        $employee = $this->essService->validateEmployeePin($employeeId, $pin);

        if (!$employee) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Invalid PIN for selected employee.'], 400);
            }
            return back()->withErrors(['pin' => 'Invalid PIN for selected employee.'])->withInput();
        }

        $attendance = $this->essService->clockOut($employee, 'PIN');

        if (!$attendance) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'No clock-in record found for today. Please clock in first.'], 400);
            }
            return back()->withErrors(['pin' => 'No clock-in record found for today. Please clock in first.'])->withInput();
        }

        $timeIn = $attendance->time_in ? \Carbon\Carbon::parse($attendance->time_in)->format('g:i A') : null;
        $timeOut = $attendance->time_out ? \Carbon\Carbon::parse($attendance->time_out)->format('g:i A') : null;

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Clocked out successfully. Goodbye, {$employee->full_name}!",
                'time_in' => $timeIn,
                'time_out' => $timeOut,
                'total_hours' => $attendance->total_hours,
                'overtime_hours' => $attendance->overtime_hours ?? 0,
            ]);
        }

        return back()->with('success', "Clocked out successfully. Goodbye, {$employee->full_name}!");
    }
}
