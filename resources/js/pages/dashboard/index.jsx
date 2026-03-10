import React, { useEffect, useMemo, useState } from 'react';

function formatDateLong(value) {
    const date = value instanceof Date ? value : new Date(value);
    if (Number.isNaN(date.getTime())) return '';
    return date.toLocaleDateString('en-US', { weekday: 'long', month: 'long', day: 'numeric', year: 'numeric' });
}

function monthKey(date) {
    return `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}`;
}

function toIsoDate(value) {
    if (!value) return '';
    const d = new Date(value);
    if (Number.isNaN(d.getTime())) return '';
    return d.toISOString().slice(0, 10);
}

function buildCalendarCells(date) {
    const start = new Date(date.getFullYear(), date.getMonth(), 1);
    const end = new Date(date.getFullYear(), date.getMonth() + 1, 0);
    const firstWeekday = start.getDay();
    const daysInMonth = end.getDate();

    const cells = [];
    for (let i = 0; i < firstWeekday; i += 1) cells.push(null);
    for (let d = 1; d <= daysInMonth; d += 1) cells.push(d);

    // Keep the calendar visually consistent by filling trailing blanks to complete weeks.
    while (cells.length % 7 !== 0) {
        cells.push(null);
    }

    return cells;
}

export default function RootDashboardIndex() {
    const pageTitle = 'Dashboard';
    const [today] = useState(new Date());
    const [calendarDate, setCalendarDate] = useState(() => {
        const params = new URLSearchParams(window.location.search);
        const year = Number(params.get('year')) || new Date().getFullYear();
        const month = Number(params.get('month')) || new Date().getMonth() + 1;
        return new Date(year, month - 1, 1);
    });

    const [employees, setEmployees] = useState([]);
    const [leaves, setLeaves] = useState([]);
    const [attendance, setAttendance] = useState([]);
    const [documents, setDocuments] = useState([]);
    const [holidays, setHolidays] = useState([]);
    const [periods, setPeriods] = useState([]);

    useEffect(() => {
        document.title = pageTitle;
    }, []);

    useEffect(() => {
        const controller = new AbortController();
        async function loadData() {
            try {
                const [employeesRes, leavesRes, attendanceRes, docsRes, holidaysRes, periodsRes] = await Promise.all([
                    fetch('/api/employees?limit=2000', { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } }),
                    fetch('/api/employee-leaves?limit=2000', { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } }),
                    fetch('/api/attendance?limit=5000', { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } }),
                    fetch('/api/employee-documents?limit=5000', { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } }),
                    fetch('/api/holidays?limit=1000', { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } }),
                    fetch('/api/payroll-periods?limit=1', { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } }),
                ]);

                if (employeesRes.ok) {
                    const p = await employeesRes.json();
                    setEmployees(Array.isArray(p?.data) ? p.data : []);
                }
                if (leavesRes.ok) {
                    const p = await leavesRes.json();
                    setLeaves(Array.isArray(p?.data) ? p.data : []);
                }
                if (attendanceRes.ok) {
                    const p = await attendanceRes.json();
                    setAttendance(Array.isArray(p?.data) ? p.data : []);
                }
                if (docsRes.ok) {
                    const p = await docsRes.json();
                    setDocuments(Array.isArray(p?.data) ? p.data : []);
                }
                if (holidaysRes.ok) {
                    const p = await holidaysRes.json();
                    setHolidays(Array.isArray(p?.data) ? p.data : []);
                }
                if (periodsRes.ok) {
                    const p = await periodsRes.json();
                    setPeriods(Array.isArray(p?.data) ? p.data : []);
                }
            } catch (err) {
                if (err.name !== 'AbortError') console.error(err);
            }
        }

        loadData();
        return () => controller.abort();
    }, []);

    useEffect(() => {
        const params = new URLSearchParams(window.location.search);
        params.set('year', String(calendarDate.getFullYear()));
        params.set('month', String(calendarDate.getMonth() + 1));
        window.history.replaceState({}, '', `/dashboard?${params.toString()}`);
    }, [calendarDate]);

    const activeEmployees = useMemo(() => employees.filter((e) => String(e.employment_status || '').toLowerCase() === 'active'), [employees]);

    const todayIso = toIsoDate(today);

    const presentToday = useMemo(() => attendance.filter((a) => toIsoDate(a.date) === todayIso && ['Present', 'Late', 'Half-day', 'Official Travel'].includes(a.status)).length, [attendance, todayIso]);

    const onLeaveToday = useMemo(() => leaves.filter((l) => {
        const status = String(l.status || '').toLowerCase();
        if (!['approved', 'approve'].includes(status)) return false;
        const start = toIsoDate(l.start_date);
        const end = toIsoDate(l.end_date);
        if (!start || !end) return false;
        return todayIso >= start && todayIso <= end;
    }).length, [leaves, todayIso]);

    const pendingLeaves = useMemo(() => leaves.filter((l) => String(l.status || '').toLowerCase() === 'pending'), [leaves]);

    const expiringDocsCount = useMemo(() => documents.filter((d) => {
        const exp = toIsoDate(d.expiry_date);
        if (!exp) return false;
        const days = Math.round((new Date(`${exp}T00:00:00`).getTime() - new Date(`${todayIso}T00:00:00`).getTime()) / 86400000);
        return days >= 0 && days <= 90;
    }).length, [documents, todayIso]);

    const latestPeriod = periods[0] || null;
    const absenceRate = activeEmployees.length > 0 ? Math.round(((activeEmployees.length - presentToday) / activeEmployees.length) * 100) : 0;

    const thisMonthKey = monthKey(calendarDate);
    const birthdayDays = useMemo(() => {
        const result = [];
        employees.forEach((e) => {
            const b = toIsoDate(e.birth_date);
            if (!b) return;
            const d = new Date(`${b}T00:00:00`);
            if (d.getMonth() === calendarDate.getMonth()) result.push(d.getDate());
        });
        return result;
    }, [employees, calendarDate]);

    const holidayDays = useMemo(() => {
        const result = [];
        holidays.forEach((h) => {
            const d = toIsoDate(h.date);
            if (!d) return;
            if (d.startsWith(thisMonthKey)) result.push(Number(d.slice(-2)));
        });
        return result;
    }, [holidays, thisMonthKey]);

    const leaveDays = useMemo(() => {
        const result = new Set();
        leaves.forEach((l) => {
            if (String(l.status || '').toLowerCase() !== 'approved') return;
            const start = toIsoDate(l.start_date);
            const end = toIsoDate(l.end_date);
            if (!start || !end) return;
            let cur = new Date(`${start}T00:00:00`);
            const endDate = new Date(`${end}T00:00:00`);
            while (cur <= endDate) {
                if (monthKey(cur) === thisMonthKey) result.add(cur.getDate());
                cur = new Date(cur.getFullYear(), cur.getMonth(), cur.getDate() + 1);
            }
        });
        return Array.from(result);
    }, [leaves, thisMonthKey]);

    const calendarCells = useMemo(() => buildCalendarCells(calendarDate), [calendarDate]);

    return (
        <div className="page-content">
            <div className="dashboard-header">
                <div className="dashboard-title-section">
                    <h1><i className="bi bi-grid-1x2 title-icon"></i>Dashboard</h1>
                    <p className="date-text">{formatDateLong(today)}</p>
                </div>
            </div>

            {pendingLeaves.length > 0 ? <div className="alert alert-warning d-flex align-items-center mb-3"><i className="bi bi-exclamation-triangle me-2 fs-4"></i><div><strong>Pending Leave Requests:</strong> {pendingLeaves.length}</div><a href="/employee-leaves" className="btn btn-sm btn-warning ms-auto">View All</a></div> : null}
            {activeEmployees.length - presentToday > 0 ? <div className="alert alert-info d-flex align-items-center mb-3"><i className="bi bi-clock-history me-2 fs-4"></i><div><strong>{activeEmployees.length - presentToday}</strong> active employees have no attendance recorded today.</div><a href="/attendance" className="btn btn-sm btn-info ms-auto">View Attendance</a></div> : null}
            {expiringDocsCount > 0 ? <div className="alert alert-warning d-flex align-items-center mb-3"><i className="bi bi-exclamation-triangle me-2 fs-4"></i><div><strong>{expiringDocsCount}</strong> document(s) expiring in the next 90 days.</div><a href="/compliance" className="btn btn-sm btn-warning ms-auto">View Compliance</a></div> : null}

            <div className="row g-4 mb-4">
                <div className="col-sm-6 col-lg-3"><div className="dashboard-metric-card"><div className="card-accent blue"></div><div className="card-body-inner"><div className="card-icon-wrap blue"><i className="bi bi-people"></i></div><div><div className="card-label">Total Employees</div><div className="card-value">{employees.length}</div></div></div></div></div>
                <div className="col-sm-6 col-lg-3"><div className="dashboard-metric-card"><div className="card-accent green"></div><div className="card-body-inner"><div className="card-icon-wrap green"><i className="bi bi-people"></i></div><div><div className="card-label">Present Today</div><div className="card-value">{presentToday}</div></div></div></div></div>
                <div className="col-sm-6 col-lg-3"><div className="dashboard-metric-card"><div className="card-accent amber"></div><div className="card-body-inner"><div className="card-icon-wrap amber"><i className="bi bi-calendar-event"></i></div><div><div className="card-label">On Leave</div><div className="card-value">{onLeaveToday}</div></div></div></div></div>
                <div className="col-sm-6 col-lg-3"><div className="dashboard-metric-card"><div className="card-accent red"></div><div className="card-body-inner"><div className="card-icon-wrap red"><i className="bi bi-file-earmark-text"></i></div><div><div className="card-label">Pending Approvals</div><div className="card-value">{pendingLeaves.length}</div></div></div></div></div>
            </div>

            <div className="row g-4 mb-4">
                <div className="col-md-4"><div className="dashboard-list-card"><div className="card-accent green"></div><div className="card-body-inner"><div className="card-header">Recent Time Logs</div><table className="card-table"><thead><tr><th>Name</th><th>Type</th><th>Time</th></tr></thead><tbody>{attendance.slice(0, 8).map((a) => <tr key={a.id}><td>{a.employee?.full_name || `Employee #${a.employee_id || '-'}`}</td><td><span className={`badge-${String((a.status || 'present')).toLowerCase()}`}>{a.status || 'Present'}</span></td><td>{a.time_in || '-'}</td></tr>)}{attendance.length === 0 ? <tr><td colSpan="3" className="text-muted text-center py-3">No time logs today</td></tr> : null}</tbody></table></div></div></div>
                <div className="col-md-4"><div className="dashboard-list-card"><div className="card-accent amber"></div><div className="card-body-inner"><div className="card-header d-flex justify-content-between align-items-center"><span>Pending Leave Requests</span><a href="/employee-leaves" className="btn btn-sm btn-outline-primary">View All</a></div><table className="card-table"><thead><tr><th>Name</th><th>Type</th><th>Date</th></tr></thead><tbody>{pendingLeaves.slice(0, 8).map((l) => <tr key={l.id}><td>{l.employee?.full_name || `Employee #${l.employee_id || '-'}`}</td><td>{l.leave_type?.name || '-'}</td><td>{toIsoDate(l.start_date) || '-'}</td></tr>)}{pendingLeaves.length === 0 ? <tr><td colSpan="3" className="text-muted text-center py-3">No pending requests</td></tr> : null}</tbody></table></div></div></div>
                <div className="col-md-4"><div className="dashboard-list-card"><div className="card-accent blue"></div><div className="card-body-inner"><div className="card-header">Quick Stats</div><table className="card-table"><thead><tr><th>Metric</th><th>Value</th></tr></thead><tbody><tr><td>Absence Rate Today</td><td className="text-end"><strong className={`text-${absenceRate > 20 ? 'danger' : 'secondary'}`}>{absenceRate}%</strong></td></tr><tr><td>Payroll Period</td><td className="text-end"><strong>{latestPeriod?.name || '-'}</strong></td></tr><tr><td>Net Payroll (Latest)</td><td className="text-end"><strong>PHP 0.00</strong></td></tr></tbody></table></div></div></div>
            </div>

            <div className="row g-4 mb-4">
                <div className="col-md-7">
                    <div className="dashboard-list-card h-100">
                        <div className="card-accent green"></div>
                        <div className="card-body-inner">
                            <div className="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
                                <div className="d-flex align-items-center gap-2"><i className="bi bi-calendar3"></i><span>{calendarDate.toLocaleDateString('en-US', { month: 'long', year: 'numeric' })}</span></div>
                                <div className="ess-calendar-nav d-flex align-items-center gap-1">
                                    <button type="button" className="btn btn-sm btn-outline-secondary" onClick={() => setCalendarDate(new Date(calendarDate.getFullYear(), calendarDate.getMonth() - 1, 1))}><i className="bi bi-chevron-left"></i></button>
                                    <button type="button" className="btn btn-sm btn-outline-primary" onClick={() => setCalendarDate(new Date(today.getFullYear(), today.getMonth(), 1))}>Today</button>
                                    <button type="button" className="btn btn-sm btn-outline-secondary" onClick={() => setCalendarDate(new Date(calendarDate.getFullYear(), calendarDate.getMonth() + 1, 1))}><i className="bi bi-chevron-right"></i></button>
                                </div>
                            </div>
                            <div className="ess-calendar">
                                <div className="ess-calendar-weekdays"><span>Sun</span><span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span></div>
                                <div className="ess-calendar-days">
                                    {calendarCells.map((d, idx) => {
                                        if (!d) return <span key={`e-${idx}`} className="ess-calendar-day empty"></span>;
                                        const classes = [];
                                        if (holidayDays.includes(d)) classes.push('holiday');
                                        if (leaveDays.includes(d)) classes.push('leave');
                                        if (birthdayDays.includes(d)) classes.push('birthday');
                                        if (calendarDate.getFullYear() === today.getFullYear() && calendarDate.getMonth() === today.getMonth() && d === today.getDate()) classes.push('today');
                                        const labels = [];
                                        if (holidayDays.includes(d)) labels.push('Holiday');
                                        if (leaveDays.includes(d)) labels.push('Leave');
                                        if (birthdayDays.includes(d)) labels.push('Birthday');
                                        return <span key={`d-${idx}`} className={`ess-calendar-day ${classes.join(' ')}`} title={labels.join(' · ')}><span className="day-num">{d}</span></span>;
                                    })}
                                </div>
                            </div>
                            <div className="ess-calendar-legend mt-2 small text-muted"><span className="d-inline-block me-3"><span className="legend-dot today"></span> Today</span><span className="d-inline-block me-3"><span className="legend-dot holiday"></span> Holiday</span><span className="d-inline-block me-3"><span className="legend-dot leave"></span> On Leave</span><span className="d-inline-block"><span className="legend-dot birthday"></span> Birthday</span></div>
                        </div>
                    </div>
                </div>
                <div className="col-md-5">
                    <div className="dashboard-list-card ess-birthday-card h-100"><div className="card-accent amber"></div><div className="card-body-inner"><div className="card-header d-flex justify-content-between align-items-center"><span><i className="bi bi-balloon-heart me-2"></i>Birthdays in {calendarDate.toLocaleDateString('en-US', { month: 'long' })}</span><a href="/employees" className="btn btn-sm btn-outline-primary">View All</a></div><table className="card-table"><tbody>{employees.filter((e) => { const b = toIsoDate(e.birth_date); return b && new Date(`${b}T00:00:00`).getMonth() === calendarDate.getMonth(); }).slice(0, 10).map((e) => { const name = e.full_name || [e.first_name, e.middle_name, e.last_name].filter(Boolean).join(' '); const b = toIsoDate(e.birth_date); return <tr key={e.id}><td>{name || `Employee #${e.id}`}</td><td className="text-end">{b ? new Date(`${b}T00:00:00`).toLocaleDateString('en-US', { month: 'short', day: 'numeric' }) : '-'}</td></tr>; })}{employees.filter((e) => { const b = toIsoDate(e.birth_date); return b && new Date(`${b}T00:00:00`).getMonth() === calendarDate.getMonth(); }).length === 0 ? <tr><td colSpan="2" className="text-muted text-center py-3">No birthdays in {calendarDate.toLocaleDateString('en-US', { month: 'long' })}</td></tr> : null}</tbody></table></div></div>
                </div>
            </div>
        </div>
    );
}
