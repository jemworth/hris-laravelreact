<?php

namespace App\Repositories;

use App\Helpers\SortHelper;
use App\Models\Attendance;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Repository for Attendance data access.
 */
class AttendanceRepository
{
    public const SORTABLE = ['date', 'time_in', 'time_out', 'overtime_hours', 'created_at'];

    /**
     * Get paginated attendance records.
     *
     * @param  int  $perPage
     * @return LengthAwarePaginator<Attendance>
     */
    public function paginate(int $perPage = 10, ?string $search = null, ?string $dateFrom = null, ?string $dateTo = null, ?string $sortBy = null, ?string $sortOrder = null): LengthAwarePaginator
    {
        $query = Attendance::with('employee');

        if ($search) {
            $query->whereHas('employee', function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('employee_id', 'like', "%{$search}%");
            });
        }

        if ($dateFrom) {
            $query->where('date', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->where('date', '<=', $dateTo);
        }

        SortHelper::applySort($query, $sortBy, $sortOrder, self::SORTABLE, 'date', 'desc');
        $query->orderBy('time_in', 'desc');

        return $query->paginate($perPage);
    }

    /**
     * Find attendance by ID.
     */
    public function find(int $id): ?Attendance
    {
        return Attendance::with('employee')->find($id);
    }

    /**
     * Create a new attendance record.
     */
    public function create(array $data): Attendance
    {
        return Attendance::create($data);
    }

    /**
     * Update an attendance record.
     */
    public function update(Attendance $attendance, array $data): Attendance
    {
        $attendance->update($data);
        return $attendance->fresh();
    }

    /**
     * Delete an attendance record.
     */
    public function delete(Attendance $attendance): bool
    {
        return $attendance->delete();
    }

    /**
     * Create or update attendance for employee+date.
     */
    public function upsert(array $data): Attendance
    {
        $attendance = Attendance::updateOrCreate(
            [
                'employee_id' => $data['employee_id'],
                'date' => $data['date'],
            ],
            array_intersect_key($data, array_flip([
                'employee_id', 'date', 'time_in', 'time_out', 'total_hours', 'overtime_hours',
                'status', 'clock_method', 'remarks',
            ]))
        );

        if (!empty($attendance->time_in) && !empty($attendance->time_out)) {
            $in = \Carbon\Carbon::parse($attendance->date->format('Y-m-d') . ' ' . $attendance->time_in);
            $out = \Carbon\Carbon::parse($attendance->date->format('Y-m-d') . ' ' . $attendance->time_out);
            $totalHours = round($in->diffInMinutes($out) / 60, 2);
            $attendance->update(['total_hours' => $totalHours]);
        }

        return $attendance->fresh();
    }

    /**
     * Get active employees for dropdown.
     *
     * @return \Illuminate\Database\Eloquent\Collection<int, \App\Models\Employee>
     */
    public function getActiveEmployees(): \Illuminate\Database\Eloquent\Collection
    {
        return \App\Models\Employee::where('employment_status', 'Active')
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();
    }

    /**
     * Get all attendance records for a month.
     *
     * @return \Illuminate\Database\Eloquent\Collection<int, Attendance>
     */
    public function getMonthlyAttendance(int $year, int $month): \Illuminate\Database\Eloquent\Collection
    {
        return Attendance::with('employee')
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->get();
    }

    /**
     * Get attendance records for a specific date, keyed by employee_id.
     *
     * @return array<int, Attendance>
     */
    public function getAttendanceForDate(string $date): array
    {
        $records = Attendance::whereDate('date', $date)->get();
        $byEmployee = [];
        foreach ($records as $a) {
            $byEmployee[$a->employee_id] = $a;
        }
        return $byEmployee;
    }

    /**
     * Delete all attendance records for a specific date.
     */
    public function deleteAllForDate(string $date): int
    {
        return Attendance::whereDate('date', $date)->delete();
    }

    /**
     * Get total overtime hours for an employee within a date range.
     */
    public function getTotalOvertimeHours(int $employeeId, string $dateFrom, string $dateTo): float
    {
        return (float) Attendance::where('employee_id', $employeeId)
            ->whereBetween('date', [$dateFrom, $dateTo])
            ->sum('overtime_hours');
    }
}
