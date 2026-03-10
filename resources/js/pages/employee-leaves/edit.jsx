import React, { useEffect, useState } from 'react';

function getIdFromPath() {
    const match = window.location.pathname.match(/\/employee-leaves\/([^/]+)\/edit\/?$/);
    return match ? match[1] : '';
}

function toDate(value) {
    if (!value) return '';
    const d = new Date(value);
    if (Number.isNaN(d.getTime())) return '';
    return d.toISOString().slice(0, 10);
}

export default function RootEmployeeLeavesEdit() {
    const pageTitle = 'Edit Leave Request';
    const leaveId = getIdFromPath();
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [employees, setEmployees] = useState([]);
    const [leaveTypes, setLeaveTypes] = useState([]);
    const [form, setForm] = useState({ employee_id: '', leave_type_id: '', start_date: '', end_date: '', days: '', reason: '', status: 'pending', approval_remarks: '' });
    const [loading, setLoading] = useState(false);
    const [saving, setSaving] = useState(false);

    useEffect(() => { document.title = pageTitle; }, []);

    useEffect(() => {
        const controller = new AbortController();
        async function loadData() {
            if (!leaveId) return;
            setLoading(true);
            try {
                const [leaveRes, empRes, typesRes] = await Promise.all([
                    fetch(`/api/employee-leaves/${leaveId}`, { method: 'GET', credentials: 'same-origin', headers: { Accept: 'application/json' }, signal: controller.signal }),
                    fetch('/api/employees?limit=5000', { method: 'GET', credentials: 'same-origin', headers: { Accept: 'application/json' }, signal: controller.signal }),
                    fetch('/api/leave-types?limit=5000', { method: 'GET', credentials: 'same-origin', headers: { Accept: 'application/json' }, signal: controller.signal }),
                ]);

                if (leaveRes.ok) {
                    const leave = await leaveRes.json();
                    setForm({
                        employee_id: String(leave.employee_id || ''),
                        leave_type_id: String(leave.leave_type_id || ''),
                        start_date: toDate(leave.start_date),
                        end_date: toDate(leave.end_date),
                        days: leave.days ?? '',
                        reason: leave.reason || '',
                        status: leave.status || 'pending',
                        approval_remarks: leave.approval_remarks || '',
                    });
                }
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
            } finally {
                setLoading(false);
            }
        }
        loadData();
        return () => controller.abort();
    }, [leaveId]);

    const onSubmit = async (e) => {
        e.preventDefault();
        if (!leaveId) return;
        setSaving(true);
        const body = new FormData();
        body.append('_token', csrfToken);
        body.append('_method', 'PUT');
        Object.entries(form).forEach(([k, v]) => body.append(k, v || ''));

        try {
            const res = await fetch(`/employee-leaves/${leaveId}`, {
                method: 'POST',
                body,
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!res.ok) throw new Error(`Update failed (${res.status})`);
            window.location.href = '/employee-leaves';
        } catch (err) {
            console.error(err);
            window.alert('Unable to update leave request.');
        } finally { setSaving(false); }
    };

    const onChange = (e) => setForm((prev) => ({ ...prev, [e.target.name]: e.target.value }));

    if (!leaveId) return <div className="page-content"><h1>{pageTitle}</h1><div className="alert alert-info">Missing leave request id in URL.</div></div>;

    return (
        <div className="page-content">
            <h1>{pageTitle}</h1>
            <div className="form-card card">
                <div className="card-body">
                    <form action={`/employee-leaves/${leaveId}`} method="POST" onSubmit={onSubmit}>
                        <input type="hidden" name="_token" value={csrfToken} />
                        <input type="hidden" name="_method" value="PUT" />
                        <div className="mb-3"><label htmlFor="employee_id" className="form-label">Employee <span className="text-danger">*</span></label><select name="employee_id" id="employee_id" className="form-select" value={form.employee_id} onChange={onChange} required disabled={loading}><option value="">- Select Employee -</option>{employees.map((emp) => <option key={emp.id} value={emp.id}>{emp.full_name || `${emp.first_name || ''} ${emp.last_name || ''}`} ({emp.employee_id || emp.id})</option>)}</select></div>
                        <div className="mb-3"><label htmlFor="leave_type_id" className="form-label">Leave Type <span className="text-danger">*</span></label><select name="leave_type_id" id="leave_type_id" className="form-select" value={form.leave_type_id} onChange={onChange} required disabled={loading}><option value="">- Select Leave Type -</option>{leaveTypes.map((lt) => <option key={lt.id} value={lt.id}>{lt.name}</option>)}</select></div>
                        <div className="row g-3"><div className="col-md-6"><label htmlFor="start_date" className="form-label">Start Date <span className="text-danger">*</span></label><input type="date" name="start_date" id="start_date" className="form-control" value={form.start_date} onChange={onChange} required disabled={loading} /></div><div className="col-md-6"><label htmlFor="end_date" className="form-label">End Date <span className="text-danger">*</span></label><input type="date" name="end_date" id="end_date" className="form-control" value={form.end_date} onChange={onChange} required disabled={loading} /></div></div>
                        <div className="mb-3 mt-3"><label htmlFor="days" className="form-label">Days</label><input type="number" step="0.01" name="days" id="days" className="form-control" value={form.days} onChange={onChange} disabled={loading} /></div>
                        <div className="mb-3"><label htmlFor="reason" className="form-label">Reason</label><textarea name="reason" id="reason" className="form-control" rows="3" value={form.reason} onChange={onChange} disabled={loading}></textarea></div>
                        <div className="mb-3"><label htmlFor="status" className="form-label">Status</label><select name="status" id="status" className="form-select" value={form.status} onChange={onChange} disabled={loading}><option value="pending">Pending</option><option value="approved">Approved</option><option value="rejected">Rejected</option></select></div>
                        <div className="mb-3"><label htmlFor="approval_remarks" className="form-label">Approval Remarks</label><textarea name="approval_remarks" id="approval_remarks" className="form-control" rows="2" value={form.approval_remarks} onChange={onChange} disabled={loading}></textarea></div>
                        <div><button type="submit" className="btn btn-primary" disabled={loading || saving}>{saving ? 'Updating...' : 'Update Leave Request'}</button><a href="/employee-leaves" className="btn btn-outline-secondary ms-2">Cancel</a></div>
                    </form>
                </div>
            </div>
        </div>
    );
}
