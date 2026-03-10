import React, { useEffect, useState } from 'react';

function todayIsoDate() {
    return new Date().toISOString().slice(0, 10);
}

export default function RootAttendanceCreate() {
    const pageTitle = 'Add Attendance';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [employees, setEmployees] = useState([]);
    const [saving, setSaving] = useState(false);
    const [form, setForm] = useState({
        employee_id: '',
        date: todayIsoDate(),
        time_in: '',
        time_out: '',
        total_hours: '',
        overtime_hours: '',
        remarks: '',
    });

    useEffect(() => {
        document.title = pageTitle;
    }, []);

    useEffect(() => {
        const controller = new AbortController();

        async function loadEmployees() {
            try {
                const res = await fetch('/api/employees?limit=500', {
                    method: 'GET',
                    credentials: 'same-origin',
                    signal: controller.signal,
                    headers: { Accept: 'application/json' },
                });

                if (!res.ok) throw new Error(`Employees load failed (${res.status})`);
                const payload = await res.json();
                setEmployees(Array.isArray(payload?.data) ? payload.data : []);
            } catch (err) {
                if (err.name !== 'AbortError') {
                    console.error(err);
                }
            }
        }

        loadEmployees();
        return () => controller.abort();
    }, []);

    const handleChange = (e) => {
        const { name, value } = e.target;
        setForm((prev) => ({ ...prev, [name]: value }));
    };

    const handleSubmit = async (e) => {
        e.preventDefault();
        setSaving(true);

        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('employee_id', form.employee_id || '');
        payload.append('date', form.date || '');
        payload.append('time_in', form.time_in || '');
        payload.append('time_out', form.time_out || '');
        payload.append('total_hours', form.total_hours || '');
        payload.append('overtime_hours', form.overtime_hours || '');
        payload.append('remarks', form.remarks || '');

        try {
            const res = await fetch('/attendance', {
                method: 'POST',
                body: payload,
                credentials: 'same-origin',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (!res.ok) throw new Error(`Create failed (${res.status})`);
            window.location.href = '/attendance';
        } catch (err) {
            console.error(err);
            window.alert('Unable to save attendance record.');
        } finally {
            setSaving(false);
        }
    };

    return (
        <div className="page-content">
            <h1>{pageTitle}</h1>
            <div className="form-card card">
                <div className="card-body">
                    <form action="/attendance" method="POST" onSubmit={handleSubmit}>
                        <input type="hidden" name="_token" value={csrfToken} />
                        <div className="mb-3">
                            <label htmlFor="employee_id" className="form-label">Employee <span className="text-danger">*</span></label>
                            <select name="employee_id" id="employee_id" className="form-select" value={form.employee_id} onChange={handleChange} required>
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
                            <input type="date" name="date" id="date" className="form-control" value={form.date} onChange={handleChange} required />
                        </div>
                        <div className="row g-3">
                            <div className="col-md-6">
                                <label htmlFor="time_in" className="form-label">Time In <span className="text-danger">*</span></label>
                                <input type="time" name="time_in" id="time_in" className="form-control" value={form.time_in} onChange={handleChange} required />
                            </div>
                            <div className="col-md-6">
                                <label htmlFor="time_out" className="form-label">Time Out</label>
                                <input type="time" name="time_out" id="time_out" className="form-control" value={form.time_out} onChange={handleChange} />
                            </div>
                        </div>
                        <div className="row g-3 mt-1">
                            <div className="col-md-6">
                                <label htmlFor="total_hours" className="form-label">Total Hours</label>
                                <input type="number" step="0.01" name="total_hours" id="total_hours" className="form-control" value={form.total_hours} onChange={handleChange} />
                            </div>
                            <div className="col-md-6">
                                <label htmlFor="overtime_hours" className="form-label">Overtime Hours</label>
                                <input type="number" step="0.01" name="overtime_hours" id="overtime_hours" className="form-control" value={form.overtime_hours} onChange={handleChange} />
                            </div>
                        </div>
                        <div className="mb-3 mt-3">
                            <label htmlFor="remarks" className="form-label">Remarks</label>
                            <textarea name="remarks" id="remarks" className="form-control" rows="2" value={form.remarks} onChange={handleChange}></textarea>
                        </div>
                        <div>
                            <button type="submit" className="btn btn-primary" disabled={saving}>{saving ? 'Saving...' : 'Save Attendance'}</button>
                            <a href="/attendance" className="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    );
}
