import React, { useEffect, useMemo, useState } from 'react';
import DayEditModal from './modals/day-edit';

const PRESENT_STATUSES = new Set(['Present', 'Late', 'Half-day', 'Official Travel']);

function currentMonthValue() {
    return new Date().toISOString().slice(0, 7);
}

function getMonthFromSearch() {
    const params = new URLSearchParams(window.location.search);
    const raw = params.get('month') || '';
    return /^\d{4}-\d{2}$/.test(raw) ? raw : currentMonthValue();
}

function parseMonth(monthValue) {
    const [yearStr, monthStr] = monthValue.split('-');
    const year = Number(yearStr);
    const month = Number(monthStr);
    return { year, month };
}

function toIsoDate(value) {
    if (!value) return '';
    const date = new Date(value);
    if (Number.isNaN(date.getTime())) return '';
    return date.toISOString().slice(0, 10);
}

function formatMonthLabel(monthValue) {
    const [year, month] = monthValue.split('-').map(Number);
    const date = new Date(year, month - 1, 1);
    return date.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
}

function buildMonthGrid(year, month) {
    const firstDay = new Date(year, month - 1, 1);
    const firstDayOfWeek = firstDay.getDay();
    const daysInMonth = new Date(year, month, 0).getDate();
    const totalCells = firstDayOfWeek + daysInMonth;
    const weeks = Math.ceil(totalCells / 7);
    const cells = [];

    for (let index = 0; index < weeks * 7; index += 1) {
        const dayNum = index - firstDayOfWeek + 1;
        if (dayNum < 1 || dayNum > daysInMonth) {
            cells.push(null);
            continue;
        }

        const dateStr = `${year}-${String(month).padStart(2, '0')}-${String(dayNum).padStart(2, '0')}`;
        const weekday = index % 7;
        cells.push({ dayNum, dateStr, weekday });
    }

    return cells;
}

function previousMonth(monthValue) {
    const [year, month] = monthValue.split('-').map(Number);
    if (month === 1) return `${year - 1}-12`;
    return `${year}-${String(month - 1).padStart(2, '0')}`;
}

function nextMonth(monthValue) {
    const [year, month] = monthValue.split('-').map(Number);
    if (month === 12) return `${year + 1}-01`;
    return `${year}-${String(month + 1).padStart(2, '0')}`;
}

export default function RootAttendanceMonthly() {
    const pageTitle = 'Monthly Attendance';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [monthValue, setMonthValue] = useState(getMonthFromSearch);
    const [employees, setEmployees] = useState([]);
    const [attendance, setAttendance] = useState([]);
    const [holidays, setHolidays] = useState([]);
    const [selectedDate, setSelectedDate] = useState('');
    const [dayRecords, setDayRecords] = useState({});
    const [modalOpen, setModalOpen] = useState(false);
    const [loading, setLoading] = useState(false);
    const [saving, setSaving] = useState(false);

    useEffect(() => {
        document.title = `${pageTitle} - Calendar`;
    }, []);

    useEffect(() => {
        const controller = new AbortController();

        async function loadData() {
            setLoading(true);
            try {
                const [employeesRes, attendanceRes, holidaysRes] = await Promise.all([
                    fetch('/api/employees?limit=500', {
                        method: 'GET',
                        credentials: 'same-origin',
                        signal: controller.signal,
                        headers: { Accept: 'application/json' },
                    }),
                    fetch('/api/attendance?limit=10000', {
                        method: 'GET',
                        credentials: 'same-origin',
                        signal: controller.signal,
                        headers: { Accept: 'application/json' },
                    }),
                    fetch('/api/holidays?limit=1000', {
                        method: 'GET',
                        credentials: 'same-origin',
                        signal: controller.signal,
                        headers: { Accept: 'application/json' },
                    }),
                ]);

                if (!employeesRes.ok) throw new Error(`Employees load failed (${employeesRes.status})`);
                if (!attendanceRes.ok) throw new Error(`Attendance load failed (${attendanceRes.status})`);
                if (!holidaysRes.ok) throw new Error(`Holidays load failed (${holidaysRes.status})`);

                const employeesPayload = await employeesRes.json();
                const attendancePayload = await attendanceRes.json();
                const holidaysPayload = await holidaysRes.json();

                const employeeRows = Array.isArray(employeesPayload?.data) ? employeesPayload.data : [];
                const holidayRows = Array.isArray(holidaysPayload?.data) ? holidaysPayload.data : [];
                const attendanceRows = Array.isArray(attendancePayload?.data) ? attendancePayload.data : [];

                setEmployees(employeeRows);
                setHolidays(holidayRows);
                setAttendance(attendanceRows);
            } catch (err) {
                if (err.name !== 'AbortError') {
                    console.error(err);
                    window.alert('Unable to load monthly attendance data.');
                }
            } finally {
                setLoading(false);
            }
        }

        loadData();
        return () => controller.abort();
    }, []);

    useEffect(() => {
        const params = new URLSearchParams(window.location.search);
        params.set('month', monthValue);
        window.history.replaceState({}, '', `/attendance/monthly?${params.toString()}`);
    }, [monthValue]);

    const { year, month } = useMemo(() => parseMonth(monthValue), [monthValue]);

    const employeesWithDisplay = useMemo(
        () => employees.map((employee) => ({
            ...employee,
            name: employee.full_name || [employee.first_name, employee.middle_name, employee.last_name].filter(Boolean).join(' ') || `Employee #${employee.id}`,
            position: employee.position?.name || '',
        })),
        [employees],
    );

    const monthPrefix = `${year}-${String(month).padStart(2, '0')}-`;

    const attendanceByDate = useMemo(() => {
        const grouped = new Map();
        attendance.forEach((row) => {
            const dateStr = toIsoDate(row.date);
            if (!dateStr || !dateStr.startsWith(monthPrefix)) return;
            if (!grouped.has(dateStr)) grouped.set(dateStr, []);
            grouped.get(dateStr).push(row);
        });
        return grouped;
    }, [attendance, monthPrefix]);

    const holidayMap = useMemo(() => {
        const map = new Map();
        holidays.forEach((holiday) => {
            const dateStr = toIsoDate(holiday.date);
            if (dateStr) map.set(dateStr, holiday);
        });
        return map;
    }, [holidays]);

    const gridCells = useMemo(() => buildMonthGrid(year, month), [year, month]);

    const openDayModal = async (dateStr) => {
        setSelectedDate(dateStr);
        setModalOpen(true);

        const fallback = {};
        employeesWithDisplay.forEach((employee) => {
            fallback[String(employee.id)] = { time_in: '', time_out: '', status: 'Present' };
        });
        setDayRecords(fallback);

        try {
            const res = await fetch(`/attendance/day-data?date=${encodeURIComponent(dateStr)}`, {
                method: 'GET',
                credentials: 'same-origin',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    Accept: 'application/json',
                },
            });
            if (!res.ok) return;

            const payload = await res.json();
            const fetched = payload?.attendance || {};
            const next = { ...fallback };

            Object.keys(fetched).forEach((employeeId) => {
                const row = fetched[employeeId] || {};
                next[String(employeeId)] = {
                    time_in: row.time_in || '',
                    time_out: row.time_out || '',
                    status: row.status || 'Present',
                };
            });

            setDayRecords(next);
        } catch (err) {
            console.error(err);
        }
    };

    const closeDayModal = () => {
        setModalOpen(false);
        setSelectedDate('');
    };

    const handleDayRecordChange = (employeeId, field, value) => {
        setDayRecords((prev) => ({
            ...prev,
            [String(employeeId)]: {
                ...(prev[String(employeeId)] || { time_in: '', time_out: '', status: 'Present' }),
                [field]: value,
            },
        }));
    };

    const handlePopulate = () => {
        setDayRecords((prev) => {
            const next = { ...prev };
            Object.keys(next).forEach((employeeId) => {
                next[employeeId] = {
                    ...next[employeeId],
                    time_in: '08:00',
                    time_out: '17:00',
                    status: 'Present',
                };
            });
            return next;
        });
    };

    const handleClearTime = () => {
        setDayRecords((prev) => {
            const next = { ...prev };
            Object.keys(next).forEach((employeeId) => {
                next[employeeId] = {
                    ...next[employeeId],
                    time_in: '',
                    time_out: '',
                };
            });
            return next;
        });
    };

    const handleSaveAll = async (dateStr, monthStr) => {
        if (!dateStr) return;
        setSaving(true);

        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('date', dateStr);
        payload.append('month', monthStr);

        Object.keys(dayRecords).forEach((employeeId) => {
            const row = dayRecords[employeeId] || {};
            payload.append(`records[${employeeId}][employee_id]`, employeeId);
            payload.append(`records[${employeeId}][time_in]`, row.time_in || '');
            payload.append(`records[${employeeId}][time_out]`, row.time_out || '');
            payload.append(`records[${employeeId}][status]`, row.status || 'Present');
        });

        try {
            const res = await fetch('/attendance/bulk-update', {
                method: 'POST',
                body: payload,
                credentials: 'same-origin',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (!res.ok) throw new Error(`Bulk update failed (${res.status})`);
            window.location.href = `/attendance/monthly?month=${encodeURIComponent(monthStr)}`;
        } catch (err) {
            console.error(err);
            window.alert('Unable to save attendance for selected date.');
        } finally {
            setSaving(false);
        }
    };

    const handleDeleteAll = async (dateStr, monthStr) => {
        if (!dateStr) return;
        if (!window.confirm('Permanently delete ALL attendance records for this date? This cannot be undone.')) return;

        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('date', dateStr);
        payload.append('month', monthStr);

        try {
            const res = await fetch('/attendance/clear-date', {
                method: 'POST',
                body: payload,
                credentials: 'same-origin',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (!res.ok) throw new Error(`Clear date failed (${res.status})`);
            window.location.href = `/attendance/monthly?month=${encodeURIComponent(monthStr)}`;
        } catch (err) {
            console.error(err);
            window.alert('Unable to clear logs for selected date.');
        }
    };

    return (
        <div className="page-content">
            <h1>{pageTitle}</h1>

            <div className="page-toolbar d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
                <div className="d-flex align-items-center gap-2">
                    <a href="/attendance" className="btn btn-outline-secondary"><i className="bi bi-arrow-left me-1"></i> List View</a>
                    <button type="button" className="btn btn-outline-secondary" onClick={() => setMonthValue(previousMonth(monthValue))}><i className="bi bi-chevron-left"></i></button>
                    <h5 className="mb-0">{formatMonthLabel(monthValue)}</h5>
                    <button type="button" className="btn btn-outline-secondary" onClick={() => setMonthValue(nextMonth(monthValue))}><i className="bi bi-chevron-right"></i></button>
                </div>
                <form className="d-flex align-items-center gap-2" onSubmit={(e) => e.preventDefault()}>
                    <input type="month" name="month" className="form-control" value={monthValue} onChange={(e) => setMonthValue(e.target.value || currentMonthValue())} />
                    <button type="button" className="btn btn-primary" onClick={() => setMonthValue(monthValue)}>Go</button>
                </form>
            </div>

            <div className="card page-card">
                <div className="card-body p-0">
                    <div className="attendance-calendar">
                        <div className="calendar-header d-flex">
                            {['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'].map((day) => (
                                <div key={day} className="calendar-day-header">{day}</div>
                            ))}
                        </div>
                        <div className="calendar-body">
                            {loading ? (
                                <div className="p-3 text-muted">Loading calendar...</div>
                            ) : (
                                Array.from({ length: gridCells.length / 7 }).map((_, weekIndex) => (
                                    <div key={`week-${weekIndex}`} className="calendar-row d-flex">
                                        {gridCells.slice(weekIndex * 7, weekIndex * 7 + 7).map((cell, dayOffset) => {
                                            if (!cell) {
                                                return <div key={`blank-${weekIndex}-${dayOffset}`} className="calendar-cell blank"></div>;
                                            }

                                            const weekend = cell.weekday === 0 || cell.weekday === 6;
                                            const holiday = holidayMap.get(cell.dateStr);
                                            const dayRows = attendanceByDate.get(cell.dateStr) || [];
                                            const present = dayRows.filter((row) => PRESENT_STATUSES.has(row.status || '')).length;
                                            const leave = dayRows.filter((row) => (row.status || '') === 'Leave').length;
                                            const absent = dayRows.filter((row) => (row.status || '') === 'Absent').length;

                                            const classes = ['calendar-cell'];
                                            if (holiday) classes.push('holiday-non-working');
                                            else if (weekend) classes.push('weekend');
                                            else classes.push('workday');

                                            return (
                                                <div key={cell.dateStr} className={classes.join(' ')}>
                                                    <div className="day-num">{cell.dayNum}</div>
                                                    {holiday ? <div className="day-label text-muted small">{holiday.name || 'Holiday'}</div> : null}
                                                    {!holiday && weekend ? <div className="day-label text-muted small">{cell.weekday === 0 ? 'Sunday' : 'Saturday'}</div> : null}

                                                    <div className="day-summary">
                                                        {dayRows.length > 0 ? (
                                                            <>
                                                                <span className="badge bg-success me-1" title="Present">{present}</span>
                                                                {leave > 0 ? <span className="badge bg-danger me-1" title="Leave">{leave}</span> : null}
                                                                {absent > 0 ? <span className="badge bg-secondary" title="Absent">{absent}</span> : null}
                                                            </>
                                                        ) : (
                                                            <span className="text-muted small">-</span>
                                                        )}
                                                    </div>

                                                    <button
                                                        type="button"
                                                        className="btn btn-sm btn-outline-primary mt-1 w-100"
                                                        onClick={() => openDayModal(cell.dateStr)}
                                                    >
                                                        <i className="bi bi-pencil"></i> Edit
                                                    </button>
                                                </div>
                                            );
                                        })}
                                    </div>
                                ))
                            )}
                        </div>
                    </div>
                </div>
            </div>

            <div className="mt-3 d-flex flex-wrap gap-2">
                <span className="d-inline-flex align-items-center gap-1"><span className="badge bg-success">Present</span></span>
                <span className="d-inline-flex align-items-center gap-1"><span className="badge bg-danger">Leave</span></span>
                <span className="d-inline-flex align-items-center gap-1"><span className="badge bg-secondary">Absent</span></span>
                <span className="d-inline-flex align-items-center gap-1"><span className="calendar-legend-box weekend"></span> Weekend</span>
                <span className="d-inline-flex align-items-center gap-1"><span className="calendar-legend-box holiday-non-working"></span> Holiday</span>
            </div>

            <DayEditModal
                isOpen={modalOpen}
                selectedDate={selectedDate}
                monthValue={monthValue}
                employees={employeesWithDisplay}
                records={dayRecords}
                onClose={closeDayModal}
                onRecordChange={handleDayRecordChange}
                onPopulate={handlePopulate}
                onClearTime={handleClearTime}
                onDeleteAll={handleDeleteAll}
                onSave={handleSaveAll}
                saving={saving}
            />

            <style>{`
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
            `}</style>
        </div>
    );
}
