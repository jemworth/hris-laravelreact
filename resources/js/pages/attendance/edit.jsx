import React, { useEffect, useState } from 'react';

function getAttendanceIdFromPath() {
    const match = window.location.pathname.match(/\/attendance\/([^/]+)\/edit\/?$/);
    return match ? match[1] : '';
}

function toIsoDate(value) {
    if (!value) return '';
    const date = new Date(value);
    if (Number.isNaN(date.getTime())) return '';
    return date.toISOString().slice(0, 10);
}

function normalizeTime(value) {
    if (!value) return '';
    const str = String(value);
    if (/^\d{2}:\d{2}$/.test(str)) return str;
    if (/^\d{2}:\d{2}:\d{2}$/.test(str)) return str.slice(0, 5);
    return '';
}

export default function RootAttendanceEdit() {
    const pageTitle = 'Edit Attendance';
    const attendanceId = getAttendanceIdFromPath();
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [employees, setEmployees] = useState([]);
    const [loading, setLoading] = useState(false);
    const [saving, setSaving] = useState(false);
    const [form, setForm] = useState({
        employee_id: '',
        date: '',
        time_in: '',
        time_out: '',
        total_hours: '',
        overtime_hours: '',
        status: '',
        remarks: '',
    });

    useEffect(() => {
        document.title = pageTitle;
    }, []);

    useEffect(() => {
        const controller = new AbortController();

        async function loadData() {
            if (!attendanceId) return;
            setLoading(true);

            try {
                const [attendanceRes, employeesRes] = await Promise.all([
                    fetch(`/api/attendance/${attendanceId}`, {
                        method: 'GET',
                        credentials: 'same-origin',
                        signal: controller.signal,
                        headers: { Accept: 'application/json' },
                    }),
                    fetch('/api/employees?limit=500', {
                        method: 'GET',
                        credentials: 'same-origin',
                        signal: controller.signal,
                        headers: { Accept: 'application/json' },
                    }),
                ]);

                if (!attendanceRes.ok) throw new Error(`Attendance load failed (${attendanceRes.status})`);
                if (!employeesRes.ok) throw new Error(`Employees load failed (${employeesRes.status})`);

                const attendancePayload = await attendanceRes.json();
                const employeesPayload = await employeesRes.json();

                setEmployees(Array.isArray(employeesPayload?.data) ? employeesPayload.data : []);
                setForm({
                    employee_id: attendancePayload?.employee_id ? String(attendancePayload.employee_id) : '',
                    date: toIsoDate(attendancePayload?.date),
                    time_in: normalizeTime(attendancePayload?.time_in),
                    time_out: normalizeTime(attendancePayload?.time_out),
                    total_hours: attendancePayload?.total_hours ? String(attendancePayload.total_hours) : '',
                    overtime_hours: attendancePayload?.overtime_hours ? String(attendancePayload.overtime_hours) : '',
                    status: attendancePayload?.status || '',
                    remarks: attendancePayload?.remarks || '',
                });
            } catch (err) {
                if (err.name !== 'AbortError') {
                    console.error(err);
                    window.alert('Unable to load attendance details.');
                }
            } finally {
                setLoading(false);
            }
        }

        loadData();
        return () => controller.abort();
    }, [attendanceId]);

    const handleChange = (e) => {
        const { name, value } = e.target;
        setForm((prev) => ({ ...prev, [name]: value }));
    };

    const handleSubmit = async (e) => {
        e.preventDefault();
        if (!attendanceId) return;

        setSaving(true);

        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('_method', 'PUT');
        payload.append('employee_id', form.employee_id || '');
        payload.append('date', form.date || '');
        payload.append('time_in', form.time_in || '');
        payload.append('time_out', form.time_out || '');
        payload.append('total_hours', form.total_hours || '');
        payload.append('overtime_hours', form.overtime_hours || '');
        payload.append('status', form.status || '');
        payload.append('remarks', form.remarks || '');

        try {
            const res = await fetch(`/attendance/${attendanceId}`, {
                method: 'POST',
                body: payload,
                credentials: 'same-origin',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (!res.ok) throw new Error(`Update failed (${res.status})`);
            window.location.href = '/attendance';
        } catch (err) {
            console.error(err);
            window.alert('Unable to update attendance record.');
        } finally {
            setSaving(false);
        }
    };

    return (
        <div className="page-content">
            <h1>{pageTitle}</h1>
            <div className="form-card card">
                <div className="card-body">
                    <form action={attendanceId ? `/attendance/${attendanceId}` : '#'} method="POST" onSubmit={handleSubmit}>
                        <input type="hidden" name="_token" value={csrfToken} />
                        <input type="hidden" name="_method" value="PUT" />
                        <div className="mb-3">
                            <label htmlFor="employee_id" className="form-label">Employee <span className="text-danger">*</span></label>
                            <select name="employee_id" id="employee_id" className="form-select" value={form.employee_id} onChange={handleChange} required disabled={loading}>
                                <option value="">- Select Employee -</option>
                                {employees.map((employee) => {
                                    const fullName = employee.full_name || [employee.first_name, employee.middle_name, employee.last_name].filter(Boolean).join(' ');
                                    const employeeCode = employee.employee_id ? ` (${employee.employee_id})` : '';
                                    return <option key={employee.id} value={employee.id}>{`${fullName || `Employee #${employee.id}`}${employeeCode}`}</option>;
                                })}
                            </select>
                        </div>
                        <div className="mb-3">
                            <label htmlFor="date" className="form-label">Date <span className="text-danger">*</span></label>
                            <input type="date" name="date" id="date" className="form-control" value={form.date} onChange={handleChange} required disabled={loading} />
                        </div>
                        <div className="row g-3">
                            <div className="col-md-6">
                                <label htmlFor="time_in" className="form-label">Time In</label>
                                <input type="time" name="time_in" id="time_in" className="form-control" value={form.time_in} onChange={handleChange} disabled={loading} />
                            </div>
                            <div className="col-md-6">
                                <label htmlFor="time_out" className="form-label">Time Out</label>
                                <input type="time" name="time_out" id="time_out" className="form-control" value={form.time_out} onChange={handleChange} disabled={loading} />
                            </div>
                        </div>
                        <div className="row g-3 mt-1">
                            <div className="col-md-6">
                                <label htmlFor="total_hours" className="form-label">Total Hours</label>
                                <input type="number" step="0.01" name="total_hours" id="total_hours" className="form-control" value={form.total_hours} onChange={handleChange} disabled={loading} />
                            </div>
                            <div className="col-md-6">
                                <label htmlFor="overtime_hours" className="form-label">Overtime Hours</label>
                                <input type="number" step="0.01" name="overtime_hours" id="overtime_hours" className="form-control" value={form.overtime_hours} onChange={handleChange} disabled={loading} />
                            </div>
                        </div>
                        <div className="mb-3 mt-3">
                            <label htmlFor="status" className="form-label">Status</label>
                            <select name="status" id="status" className="form-select" value={form.status} onChange={handleChange} disabled={loading}>
                                <option value="">- Select -</option>
                                <option value="Present">Present</option>
                                <option value="Absent">Absent</option>
                                <option value="Leave">Leave</option>
                                <option value="Half-day">Half-day</option>
                                <option value="Late">Late</option>
                                <option value="Official Travel">Official Travel</option>
                            </select>
                        </div>
                        <div className="mb-3">
                            <label htmlFor="remarks" className="form-label">Remarks</label>
                            <textarea name="remarks" id="remarks" className="form-control" rows="2" value={form.remarks} onChange={handleChange} disabled={loading}></textarea>
                        </div>
                        <div>
                            <button type="submit" className="btn btn-primary" disabled={saving || loading}>{saving ? 'Saving...' : 'Update Attendance'}</button>
                            <a href="/attendance" className="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    );
}
