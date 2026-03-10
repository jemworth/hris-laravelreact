@extends('layouts.app')
@section('title', 'Monthly Attendance')
@section('page-title', 'Monthly Attendance - Calendar')

@section('content')
@php
    $monthName = \Carbon\Carbon::createFromDate($year, $month, 1)->format('F Y');
    $prevMonth = $month <= 1 ? [$year - 1, 12] : [$year, $month - 1];
    $nextMonth = $month >= 12 ? [$year + 1, 1] : [$year, $month + 1];
    $prevUrl = route('attendance.monthly', ['month' => sprintf('%04d-%02d', $prevMonth[0], $prevMonth[1])]);
    $nextUrl = route('attendance.monthly', ['month' => sprintf('%04d-%02d', $nextMonth[0], $nextMonth[1])]);
    $dayNames = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
@endphp

<div class="page-toolbar d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('attendance.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> List View</a>
        <a href="{{ $prevUrl }}" class="btn btn-outline-secondary"><i class="bi bi-chevron-left"></i></a>
        <h5 class="mb-0">{{ $monthName }}</h5>
        <a href="{{ $nextUrl }}" class="btn btn-outline-secondary"><i class="bi bi-chevron-right"></i></a>
    </div>
    <form method="GET" class="d-flex align-items-center gap-2">
        <input type="month" name="month" class="form-control" value="{{ sprintf('%04d-%02d', $year, $month) }}" onchange="this.form.submit()">
        <button type="submit" class="btn btn-primary">Go</button>
    </form>
</div>

<div class="card page-card">
    <div class="card-body p-0">
        <div class="attendance-calendar">
            <div class="calendar-header d-flex">
                @foreach($dayNames as $d)
                    <div class="calendar-day-header">{{ $d }}</div>
                @endforeach
            </div>
            <div class="calendar-body">
                @php
                    $blankCells = $firstDayOfWeek;
                    $totalCells = $blankCells + $daysInMonth;
                    $weeks = ceil($totalCells / 7);
                    $cellIndex = 0;
                @endphp
                @for ($w = 0; $w < $weeks; $w++)
                    <div class="calendar-row d-flex">
                        @for ($dow = 0; $dow < 7; $dow++)
                            @php
                                $dayNum = $cellIndex - $blankCells + 1;
                                $isBlank = $cellIndex < $blankCells || $dayNum > $daysInMonth;
                                $dateStr = !$isBlank && $dayNum >= 1 && $dayNum <= $daysInMonth
                                    ? sprintf('%04d-%02d-%02d', $year, $month, $dayNum)
                                    : null;
                                $isWeekend = $dow === 0 || $dow === 6;
                                $holiday = $dateStr && isset($holidays[$dateStr]) ? $holidays[$dateStr] : null;
                                $isHoliday = (bool) $holiday;
                                $cellClass = 'calendar-cell';
                                if ($isBlank) $cellClass .= ' blank';
                                elseif ($isHoliday) $cellClass .= ' holiday-non-working';
                                elseif ($isWeekend) $cellClass .= ' weekend';
                                else $cellClass .= ' workday';
                            @endphp
                            <div class="{{ $cellClass }}" data-date="{{ $dateStr }}" data-day="{{ $dayNum }}">
                                @if (!$isBlank && $dayNum >= 1 && $dayNum <= $daysInMonth)
                                    <div class="day-num">{{ $dayNum }}</div>
                                    @if ($isHoliday)
                                        <div class="day-label text-muted small">{{ $holidays[$dateStr]->name ?? 'Holiday' }}</div>
                                    @elseif ($isWeekend)
                                        <div class="day-label text-muted small">{{ $dow === 0 ? 'Sunday' : 'Saturday' }}</div>
                                    @endif
                                    <div class="day-summary">
                                        @php
                                            $dayAtt = isset($attendanceByDate[$dateStr]) ? $attendanceByDate[$dateStr] : [];
                                            $present = collect($dayAtt)->filter(function ($a) { return in_array($a->status ?? '', ['Present','Late','Half-day','Official Travel']); })->count();
                                            $leave = collect($dayAtt)->filter(function ($a) { return ($a->status ?? '') === 'Leave'; })->count();
                                            $absent = collect($dayAtt)->filter(function ($a) { return ($a->status ?? '') === 'Absent'; })->count();
                                        @endphp
                                        @if (count($dayAtt) > 0)
                                            <span class="badge bg-success me-1" title="Present">{{ $present }}</span>
                                            @if ($leave > 0)<span class="badge bg-danger me-1" title="Leave">{{ $leave }}</span>@endif
                                            @if ($absent > 0)<span class="badge bg-secondary" title="Absent">{{ $absent }}</span>@endif
                                        @else
                                            <span class="text-muted small">—</span>
                                        @endif
                                    </div>
                                    <button type="button" class="btn btn-sm btn-outline-primary mt-1 w-100 day-edit-btn" data-date="{{ $dateStr }}" data-day="{{ $dayNum }}" data-weekend="{{ $isWeekend ? '1' : '0' }}" data-holiday="{{ $isHoliday ? '1' : '0' }}">
                                        <i class="bi bi-pencil"></i> Edit
                                    </button>
                                @endif
                            </div>
                            @php $cellIndex++; @endphp
                        @endfor
                    </div>
                @endfor
            </div>
        </div>
    </div>
</div>

<div class="mt-3 d-flex flex-wrap gap-2">
    <span class="d-inline-flex align-items-center gap-1"><span class="badge bg-success">Present</span></span>
    <span class="d-inline-flex align-items-center gap-1"><span class="badge bg-danger">Leave</span></span>
    <span class="d-inline-flex align-items-center gap-1"><span class="badge bg-secondary">Absent</span></span>
    <span class="d-inline-flex align-items-center gap-1"><span class="calendar-legend-box weekend"></span> Weekend</span>
    <span class="d-inline-flex align-items-center gap-1"><span class="calendar-legend-box holiday-non-working"></span> Holiday</span>
</div>

@include('attendance.modals.day-edit')

@push('styles')
<style>
.attendance-calendar { font-size: 0.9rem; }
.calendar-header, .calendar-row { display: flex; flex-wrap: nowrap; }
.calendar-day-header, .calendar-cell {
    flex: 1;
    min-width: 0;
    min-height: 100px;
    border: 1px solid #dee2e6;
    padding: 6px;
}
.calendar-day-header {
    background: #f8f9fa;
    font-weight: 600;
    text-align: center;
    padding: 8px;
}
.calendar-cell.blank { background: #f8f9fa; }
.calendar-cell.weekend { background: #fff3e0; }
.calendar-cell.holiday-non-working { background: #ffcdd2; }
.calendar-cell.workday { background: #fff; }
.calendar-cell:hover:not(.blank) { background-color: #f0f7ff !important; }
.day-num { font-weight: 600; font-size: 1rem; }
.day-label { font-size: 0.7rem; }
.day-summary { margin-top: 4px; }
.calendar-legend-box { display: inline-block; width: 16px; height: 16px; border: 1px solid #dee2e6; }
.calendar-legend-box.weekend { background: #fff3e0; }
.calendar-legend-box.holiday-non-working { background: #ffcdd2; }
</style>
@endpush

@push('scripts')
<script>
(function() {
    const employees = {!! $employeesJson !!};
    const dayDataUrl = '{{ route("attendance.day-data") }}';

    function renderRows(tbody, dayData) {
        tbody.innerHTML = '';
        dayData = dayData || {};
        employees.forEach(function(emp) {
            const rec = dayData[String(emp.id)] || dayData[emp.id] || {};
            const row = document.createElement('tr');
            row.innerHTML = '<td>' + (emp.name || '—') + '<br><small class="text-muted">' + (emp.position || '') + '</small><input type="hidden" name="records[' + emp.id + '][employee_id]" value="' + emp.id + '"></td>' +
                '<td><input type="time" name="records[' + emp.id + '][time_in]" class="form-control form-control-sm" value="' + (rec.time_in || '') + '"></td>' +
                '<td><input type="time" name="records[' + emp.id + '][time_out]" class="form-control form-control-sm" value="' + (rec.time_out || '') + '"></td>' +
                '<td><select name="records[' + emp.id + '][status]" class="form-select form-select-sm attendance-status"><option value="Present"' + ((rec.status || '') === 'Present' ? ' selected' : '') + '>Present</option><option value="Absent"' + ((rec.status || '') === 'Absent' ? ' selected' : '') + '>Absent</option><option value="Leave"' + ((rec.status || '') === 'Leave' ? ' selected' : '') + '>Leave</option><option value="Half-day"' + ((rec.status || '') === 'Half-day' ? ' selected' : '') + '>Half-day</option><option value="Late"' + ((rec.status || '') === 'Late' ? ' selected' : '') + '>Late</option><option value="Official Travel"' + ((rec.status || '') === 'Official Travel' ? ' selected' : '') + '>Official Travel</option></select></td>';
            tbody.appendChild(row);
        });
    }

    document.querySelectorAll('.day-edit-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            const date = this.dataset.date;
            const modal = document.getElementById('dayEditModal');
            const form = document.getElementById('dayEditForm');
            const tbody = form.querySelector('#dayEditRecords');

            form.action = '{{ route("attendance.bulk-update") }}';
            form.querySelector('input[name="date"]').value = date;
            form.querySelector('input[name="month"]').value = '{{ sprintf("%04d-%02d", $year, $month) }}';
            document.getElementById('dayEditTitle').textContent = 'Edit Attendance - ' + date;
            var clearForm = document.getElementById('clearDateForm');
            if (clearForm) {
                document.getElementById('clearDateInput').value = date;
                document.getElementById('clearMonthInput').value = '{{ sprintf("%04d-%02d", $year, $month) }}';
            }

            renderRows(tbody, {});
            new bootstrap.Modal(modal).show();

            fetch(dayDataUrl + '?date=' + encodeURIComponent(date), {
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            })
            .then(function(r) { return r.json(); })
            .then(function(data) {
                renderRows(tbody, data.attendance || {});
            })
            .catch(function() {
                renderRows(tbody, {});
            });

            document.getElementById('populateAttendanceBtn').onclick = function() {
                tbody.querySelectorAll('tr').forEach(function(tr) {
                    tr.querySelector('input[name*="[time_in]"]').value = '08:00';
                    tr.querySelector('input[name*="[time_out]"]').value = '17:00';
                    tr.querySelector('select.attendance-status').value = 'Present';
                });
            };
            document.getElementById('clearAttendanceBtn').onclick = function() {
                tbody.querySelectorAll('tr').forEach(function(tr) {
                    tr.querySelector('input[name*="[time_in]"]').value = '';
                    tr.querySelector('input[name*="[time_out]"]').value = '';
                });
            };
            document.getElementById('deleteAllLogsBtn').onclick = function() {
                if (confirm('Permanently delete ALL attendance records for this date? This cannot be undone.')) {
                    document.getElementById('clearDateForm').submit();
                }
            };
        });
    });
})();
</script>
@endpush
@endsection
