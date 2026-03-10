import React, { useEffect, useState } from 'react';

const defaultForm = {
    employee_id: '',
    leave_type_id: '',
    start_date: '',
    end_date: '',
    days: '',
    reason: '',
    status: 'pending',
};

export default function RootEmployeeLeavesCreate() {
    const pageTitle = 'Add Leave Request';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [employees, setEmployees] = useState([]);
    const [leaveTypes, setLeaveTypes] = useState([]);
    const [form, setForm] = useState(defaultForm);
    const [saving, setSaving] = useState(false);

    useEffect(() => {
        document.title = pageTitle;
    }, []);

    useEffect(() => {
        const controller = new AbortController();
        async function loadData() {
            try {
                const [empRes, typesRes] = await Promise.all([
                    fetch('/api/employees?limit=5000', { method: 'GET', credentials: 'same-origin', headers: { Accept: 'application/json' }, signal: controller.signal }),
                    fetch('/api/leave-types?limit=5000', { method: 'GET', credentials: 'same-origin', headers: { Accept: 'application/json' }, signal: controller.signal }),
                ]);
                if (empRes.ok) {
                    const empPayload = await empRes.json();
                    setEmployees(Array.isArray(empPayload?.data) ? empPayload.data : []);
                }
                if (typesRes.ok) {
                    const typePayload = await typesRes.json();
                    setLeaveTypes(Array.isArray(typePayload?.data) ? typePayload.data : []);
                }
            } catch (err) {
                if (err.name !== 'AbortError') console.error(err);
            }
        }
        loadData();
        return () => controller.abort();
    }, []);

    const onChange = (e) => {
        const { name, value } = e.target;
        setForm((prev) => ({ ...prev, [name]: value }));
    };

    const onSubmit = async (e) => {
        e.preventDefault();
        setSaving(true);
        const body = new FormData();
        body.append('_token', csrfToken);
        Object.entries(form).forEach(([k, v]) => body.append(k, v || ''));

        try {
            const res = await fetch('/employee-leaves', {
                method: 'POST',
                body,
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!res.ok) throw new Error(`Create failed (${res.status})`);
            window.location.href = '/employee-leaves';
        } catch (err) {
            console.error(err);
            window.alert('Unable to save leave request.');
        } finally {
            setSaving(false);
        }
    };

    return (
        <div className="page-content">
            <h1>{pageTitle}</h1>
            <div className="form-card card">
                <div className="card-body">
                    <form action="/employee-leaves" method="POST" onSubmit={onSubmit}>
                        <input type="hidden" name="_token" value={csrfToken} />
                        <div className="mb-3">
                            <label htmlFor="employee_id" className="form-label">Employee <span className="text-danger">*</span></label>
                            <select name="employee_id" id="employee_id" className="form-select" value={form.employee_id} onChange={onChange} required>
                                <option value="">- Select Employee -</option>
                                {employees.map((emp) => <option key={emp.id} value={emp.id}>{emp.full_name || `${emp.first_name || ''} ${emp.last_name || ''}`} ({emp.employee_id || emp.id})</option>)}
                            </select>
                        </div>
                        <div className="mb-3">
                            <label htmlFor="leave_type_id" className="form-label">Leave Type <span className="text-danger">*</span></label>
                            <select name="leave_type_id" id="leave_type_id" className="form-select" value={form.leave_type_id} onChange={onChange} required>
                                <option value="">- Select Leave Type -</option>
                                {leaveTypes.map((lt) => <option key={lt.id} value={lt.id}>{lt.name}</option>)}
                            </select>
                        </div>
                        <div className="row g-3">
                            <div className="col-md-6"><label htmlFor="start_date" className="form-label">Start Date <span className="text-danger">*</span></label><input type="date" name="start_date" id="start_date" className="form-control" value={form.start_date} onChange={onChange} required /></div>
                            <div className="col-md-6"><label htmlFor="end_date" className="form-label">End Date <span className="text-danger">*</span></label><input type="date" name="end_date" id="end_date" className="form-control" value={form.end_date} onChange={onChange} required /></div>
                        </div>
                        <div className="mb-3 mt-3"><label htmlFor="days" className="form-label">Days</label><input type="number" step="0.01" name="days" id="days" className="form-control" value={form.days} onChange={onChange} /></div>
                        <div className="mb-3"><label htmlFor="reason" className="form-label">Reason</label><textarea name="reason" id="reason" className="form-control" rows="3" value={form.reason} onChange={onChange}></textarea></div>
                        <div className="mb-3">
                            <label htmlFor="status" className="form-label">Status</label>
                            <select name="status" id="status" className="form-select" value={form.status} onChange={onChange}>
                                <option value="pending">Pending</option>
                                <option value="approved">Approved</option>
                                <option value="rejected">Rejected</option>
                            </select>
                        </div>
                        <div>
                            <button type="submit" className="btn btn-primary" disabled={saving}>{saving ? 'Saving...' : 'Save Leave Request'}</button>
                            <a href="/employee-leaves" className="btn btn-outline-secondary ms-2">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    );
}
