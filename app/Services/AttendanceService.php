<?php

namespace App\Services;

use App\Models\Attendance;
use App\Repositories\AttendanceRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Service for Attendance business logic.
 */
class AttendanceService
{
    /** @var AttendanceRepository */
    protected $repository;

    public function __construct(AttendanceRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Get paginated attendance records.
     *
     * @param  int  $perPage
     * @return LengthAwarePaginator<Attendance>
     */
    public function paginate(int $perPage = 10, ?string $search = null, ?string $dateFrom = null, ?string $dateTo = null, ?string $sortBy = null, ?string $sortOrder = null): LengthAwarePaginator
    {
        return $this->repository->paginate($perPage, $search, $dateFrom, $dateTo, $sortBy, $sortOrder);
    }

    /**
     * Find attendance by ID.
     */
    public function find(int $id): ?Attendance
    {
        return $this->repository->find($id);
    }

    /**
     * Create a new attendance record.
     */
    public function create(array $data): Attendance
    {
        return $this->repository->create($data);
    }

    /**
     * Update an attendance record.
     */
    public function update(Attendance $attendance, array $data): Attendance
    {
        return $this->repository->update($attendance, $data);
    }

    /**
     * Delete an attendance record.
     */
    public function delete(Attendance $attendance): bool
    {
        return $this->repository->delete($attendance);
    }

    /**
     * Create or update attendance for employee+date.
     */
    public function upsert(array $data): Attendance
    {
        return $this->repository->upsert($data);
    }

    /**
     * Get monthly attendance data for calendar view.
     *
     * @return array{employees: \Illuminate\Database\Eloquent\Collection, attendanceByDate: array, holidays: \Illuminate\Support\Collection, year: int, month: int, daysInMonth: int, firstDayOfWeek: int}
     */
    public function getMonthlyData(int $year, int $month): array
    {
        $employees = $this->repository->getActiveEmployees();
        $attendance = $this->repository->getMonthlyAttendance($year, $month);

        $attendanceByDate = [];
        foreach ($attendance as $a) {
            $key = $a->date->format('Y-m-d');
            if (!isset($attendanceByDate[$key])) {
                $attendanceByDate[$key] = [];
            }
            $attendanceByDate[$key][$a->employee_id] = $a;
        }

        $holidays = \App\Models\Holiday::whereYear('date', $year)
            ->whereMonth('date', $month)
            ->get()
            ->keyBy(fn ($h) => $h->date->format('Y-m-d'));

        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
        $firstDay = \Carbon\Carbon::createFromDate($year, $month, 1);
        $firstDayOfWeek = (int) $firstDay->format('w');

        return [
            'employees' => $employees,
            'attendanceByDate' => $attendanceByDate,
            'holidays' => $holidays,
            'year' => $year,
            'month' => $month,
            'daysInMonth' => $daysInMonth,
            'firstDayOfWeek' => $firstDayOfWeek,
        ];
    }

    /**
     * Get attendance for a specific date as array keyed by employee_id.
     *
     * @return array<int, array{time_in: string, time_out: string, status: string}>
     */
    public function getDayAttendanceData(string $date): array
    {
        $records = $this->repository->getAttendanceForDate($date);
        $result = [];
        foreach ($records as $empId => $a) {
            $timeIn = $a->time_in;
            $timeOut = $a->time_out;
            $result[(string) $empId] = [
                'time_in' => $timeIn ? date('H:i', strtotime($timeIn)) : '',
                'time_out' => $timeOut ? date('H:i', strtotime($timeOut)) : '',
                'status' => $a->status ?? 'Present',
            ];
        }
        return $result;
    }

    /**
     * Delete all attendance records for a date.
     */
    public function deleteAllForDate(string $date): int
    {
        return $this->repository->deleteAllForDate($date);
    }
}
