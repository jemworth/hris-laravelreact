<?php

namespace App\Http\Controllers;

use App\Helpers\ListParams;
use App\Http\Requests\StoreAttendanceRequest;
use App\Http\Requests\UpdateAttendanceRequest;
use App\Models\Attendance;
use App\Services\AttendanceService;
use App\Services\EmployeeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller for Attendance resource.
 */
class AttendanceController extends Controller
{
    /** @var AttendanceService */
    protected $attendanceService;

    /** @var EmployeeService */
    protected $employeeService;

    public function __construct(AttendanceService $attendanceService, EmployeeService $employeeService)
    {
        $this->attendanceService = $attendanceService;
        $this->employeeService = $employeeService;
    }

    /**
     * Display a listing of attendance records.
     */
    public function index(Request $request): View
    {
        $attendance = $this->attendanceService->paginate(
            ListParams::perPage($request),
            $request->get('search'),
            $request->get('date_from'),
            $request->get('date_to'),
            ListParams::sortBy($request),
            ListParams::sortOrder($request)
        );

        return view('attendance.index', compact('attendance'));
    }

    /**
     * Show the form for creating a new attendance record.
     */
    public function create(): View
    {
        $employees = $this->employeeService->all();

        return view('attendance.create', compact('employees'));
    }

    /**
     * Store a newly created attendance record.
     */
    public function store(StoreAttendanceRequest $request): RedirectResponse
    {
        $this->attendanceService->create($request->validated());

        return redirect()->route('attendance.index')->with('success', 'Attendance record created successfully.');
    }

    /**
     * Show the form for editing the specified attendance record.
     */
    public function edit(Attendance $attendance): View
    {
        $attendance->load('employee');
        $employees = $this->employeeService->all();

        return view('attendance.edit', compact('attendance', 'employees'));
    }

    /**
     * Update the specified attendance record.
     */
    public function update(UpdateAttendanceRequest $request, Attendance $attendance): RedirectResponse
    {
        $this->attendanceService->update($attendance, $request->validated());

        return redirect()->route('attendance.index')->with('success', 'Attendance record updated successfully.');
    }

    /**
     * Display monthly calendar edit view.
     */
    public function monthly(Request $request): View
    {
        $month = $request->get('month', date('Y-m'));
        [$year, $monthNum] = explode('-', $month);
        $year = (int) $year;
        $monthNum = (int) $monthNum;

        $data = $this->attendanceService->getMonthlyData($year, $monthNum);
        $data['employeesJson'] = json_encode($data['employees']->map(function ($e) {
            return [
                'id' => $e->id,
                'name' => $e->full_name ?? '—',
                'position' => optional($e->position)->name ?? '',
            ];
        })->values());

        return view('attendance.monthly', $data);
    }

    /**
     * Get attendance data for a specific date (JSON for AJAX).
     */
    public function dayData(Request $request)
    {
        $date = $request->get('date');
        if (!$date) {
            return response()->json(['attendance' => []], 400);
        }
        $attendance = $this->attendanceService->getDayAttendanceData($date);

        return response()->json(['attendance' => $attendance]);
    }

    /**
     * Bulk update attendance for a date.
     */
    public function bulkUpdate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'records' => 'required|array',
            'records.*.employee_id' => 'required|exists:employees,id',
            'records.*.time_in' => 'nullable|string|max:10',
            'records.*.time_out' => 'nullable|string|max:10',
            'records.*.status' => 'nullable|string|in:Present,Absent,Leave,Half-day,Late,Official Travel',
        ]);

        foreach ($validated['records'] as $rec) {
            $this->attendanceService->upsert(array_merge($rec, ['date' => $validated['date']]));
        }

        $month = $request->get('month');
        $redirect = $month
            ? route('attendance.monthly', ['month' => $month])
            : route('attendance.monthly');

        return redirect($redirect)->with('success', 'Attendance updated.');
    }

    /**
     * Delete all attendance records for a date.
     */
    public function clearDate(Request $request): RedirectResponse
    {
        $validated = $request->validate(['date' => 'required|date']);
        $count = $this->attendanceService->deleteAllForDate($validated['date']);
        $month = $request->get('month');
        $redirect = $month ? route('attendance.monthly', ['month' => $month]) : route('attendance.monthly');

        return redirect($redirect)->with('success', "Deleted {$count} attendance record(s).");
    }

    /**
     * Remove the specified attendance record.
     */
    public function destroy(Attendance $attendance): RedirectResponse
    {
        $this->attendanceService->delete($attendance);

        return redirect()->route('attendance.index')->with('success', 'Attendance record deleted successfully.');
    }
}
