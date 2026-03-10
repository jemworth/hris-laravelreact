<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\EmployeeLeave;
use App\Models\Holiday;
use App\Models\PayrollPeriod;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

/**
 * Controller for Daily Time Record (DTR) PDF generation.
 */
class DtrController extends Controller
{
    /**
     * Show DTR print page with payroll period selector.
     */
    public function index(Request $request): View
    {
        $periods = PayrollPeriod::orderByDesc('period_end')->limit(24)->get();
        $periodId = $request->get('period_id');
        $period = $periodId ? PayrollPeriod::with('payrolls.employee')->find($periodId) : $periods->first();
        $employees = $period ? $period->payrolls->pluck('employee')->filter()->unique('id')->values() : collect();

        if (!$period && $periods->isNotEmpty()) {
            $period = $periods->first();
            $period->load('payrolls.employee');
            $employees = $period->payrolls->pluck('employee')->filter()->unique('id')->values();
        }

        if ($period && $employees->isEmpty()) {
            $employees = Employee::where('employment_status', 'Active')->get();
        }

        $search = trim((string) $request->get('search'));
        if ($search !== '' && $employees->isNotEmpty()) {
            $searchLower = strtolower($search);
            $employees = $employees->filter(function ($emp) use ($searchLower) {
                $firstName = strtolower($emp->first_name ?? '');
                $lastName = strtolower($emp->last_name ?? '');
                $fullName = strtolower($emp->full_name ?? '');
                return strpos($firstName, $searchLower) !== false
                    || strpos($lastName, $searchLower) !== false
                    || strpos($fullName, $searchLower) !== false;
            })->values();
        }

        return view('dtr.index', compact('periods', 'period', 'employees', 'search'));
    }

    /**
     * Generate DTR PDF for a single employee.
     */
    public function pdf(Employee $employee, PayrollPeriod $payroll_period)
    {
        try {
            $period = $payroll_period;
            $dtrData = $this->buildDtrData($employee, $period);
            $logoBase64 = $this->getLogoBase64();
            $pdf = app('dompdf.wrapper')->loadView('dtr.pdf', compact('employee', 'period', 'dtrData', 'logoBase64'));
            $pdf->setPaper('a5', 'portrait');
            return $pdf->stream('DTR_' . $employee->id . '_' . $period->id . '.pdf', ['Attachment' => false]);
        } catch (\Exception $e) {
            Log::error('DtrController@pdf: ' . $e->getMessage());
            return redirect()->route('dtr.index')->with('error', 'Failed to generate DTR.');
        }
    }

    /**
     * Generate DTR PDF for all employees in period (multi-page).
     */
    public function pdfAll(PayrollPeriod $payroll_period)
    {
        try {
            $period = $payroll_period;
            $period->load('payrolls.employee');
            $employees = $period->payrolls->pluck('employee')->filter()->unique('id')->values();
            if ($employees->isEmpty()) {
                $employees = Employee::where('employment_status', 'Active')->get();
            }
            if ($employees->isEmpty()) {
                return redirect()->route('dtr.index')->with('error', 'No employees found.');
            }

            $allData = [];
            foreach ($employees as $employee) {
                $allData[] = [
                    'employee' => $employee,
                    'period' => $period,
                    'dtrData' => $this->buildDtrData($employee, $period),
                ];
            }

            $logoBase64 = $this->getLogoBase64();
            $pdf = app('dompdf.wrapper')->loadView('dtr.pdf-all', compact('allData', 'period', 'logoBase64'));
            $pdf->setPaper('a5', 'portrait');
            return $pdf->stream('DTR_All_' . $period->id . '.pdf', ['Attachment' => false]);
        } catch (\Exception $e) {
            Log::error('DtrController@pdfAll: ' . $e->getMessage());
            return redirect()->route('dtr.index')->with('error', 'Failed to generate DTR.');
        }
    }

    protected function buildDtrData(Employee $employee, PayrollPeriod $period): array
    {
        $start = Carbon::parse($period->period_start);
        $end = Carbon::parse($period->period_end);
        $holidays = Holiday::whereBetween('date', [$start, $end])
            ->get()
            ->keyBy(function ($h) { return $h->date->format('Y-m-d'); });

        $attendance = Attendance::where('employee_id', $employee->id)
            ->whereBetween('date', [$start, $end])
            ->get()
            ->keyBy(function ($a) { return $a->date->format('Y-m-d'); });

        $leaves = EmployeeLeave::where('employee_id', $employee->id)
            ->whereIn('status', ['approved', 'Approved'])
            ->where('start_date', '<=', $end)
            ->where('end_date', '>=', $start)
            ->get();

        $rows = [];
        $current = $start->copy();
        while ($current->lte($end)) {
            $dateStr = $current->format('Y-m-d');
            $dayNum = (int) $current->format('d');
            $dayOfWeek = (int) $current->format('w');
            $att = $attendance->get($dateStr);
            $holiday = $holidays->get($dateStr);
            $onLeave = $leaves->contains(function ($l) use ($current) {
                return $current->between($l->start_date, $l->end_date);
            });

            $label = null;
            if ($dayOfWeek === 0) {
                $label = 'SUNDAY';
            } elseif ($dayOfWeek === 6) {
                $label = 'SATURDAY';
            } elseif ($holiday) {
                $label = 'HOLIDAY';
            } elseif ($att) {
                if (($att->status ?? '') === 'Leave') {
                    $label = 'LEAVE';
                } elseif (($att->status ?? '') === 'Official Travel') {
                    $label = 'TRAVEL';
                }
            } elseif ($onLeave) {
                $label = 'LEAVE';
            }

            $rows[] = [
                'day' => $dayNum,
                'date' => $current->copy(),
                'label' => $label,
                'attendance' => $att,
                'time_in_am' => $att ? $this->timeInAm($att) : '',
                'time_out_am' => $att ? $this->timeOutAm($att) : '',
                'time_in_pm' => $att ? $this->timeInPm($att) : '',
                'time_out_pm' => $att ? $this->timeOutPm($att) : '',
                'undertime_hours' => 0,
                'undertime_minutes' => 0,
                'overtime_hours' => $att ? (int) floor($att->overtime_hours ?? 0) : 0,
                'overtime_minutes' => $att ? (int) round((($att->overtime_hours ?? 0) - floor($att->overtime_hours ?? 0)) * 60) : 0,
            ];

            $current->addDay();
        }

        return $rows;
    }

    protected function formatTime($time): string
    {
        if ($time === null || $time === '') {
            return '';
        }
        $str = (string) $time;
        if (preg_match('/^(\d{1,2}):(\d{2})/', $str, $m)) {
            return $m[1] . ':' . $m[2];
        }
        return $str;
    }

    protected function timeInAm(Attendance $att): string
    {
        $t = $att->time_in;
        if (!$t) {
            return '';
        }
        $h = (int) substr((string) $t, 0, 2);
        return $h < 12 ? $this->formatTime($t) : '';
    }

    protected function timeOutAm(Attendance $att): string
    {
        $t = $att->time_out;
        if (!$t) {
            return '';
        }
        $h = (int) substr((string) $t, 0, 2);
        return $h < 12 ? $this->formatTime($t) : '';
    }

    protected function timeInPm(Attendance $att): string
    {
        $t = $att->time_in;
        if (!$t) {
            return '';
        }
        $h = (int) substr((string) $t, 0, 2);
        return $h >= 12 ? $this->formatTime($t) : '';
    }

    protected function timeOutPm(Attendance $att): string
    {
        $t = $att->time_out;
        if (!$t) {
            return '';
        }
        $h = (int) substr((string) $t, 0, 2);
        return $h >= 12 ? $this->formatTime($t) : '';
    }

    protected function getLogoBase64(): ?string
    {
        $logoPath = public_path('images/logo.png');
        return (file_exists($logoPath)) ? base64_encode(file_get_contents($logoPath)) : null;
    }
}
