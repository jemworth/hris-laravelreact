import React, { useEffect, useState } from 'react';

export default function RootEssLeaveRequestsCreate() {
    const pageTitle = 'New Leave Request';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [leaveTypes, setLeaveTypes] = useState([]);
    const [saving, setSaving] = useState(false);
    const [form, setForm] = useState({ leave_type_id: '', start_date: '', end_date: '', days: '', reason: '' });

    useEffect(() => { document.title = pageTitle; }, []);
    useEffect(() => {
        const controller = new AbortController();
        async function loadLeaveTypes() {
            try {
                const res = await fetch('/api/leave-types?limit=5000', { method: 'GET', credentials: 'same-origin', headers: { Accept: 'application/json' }, signal: controller.signal });
                if (!res.ok) throw new Error(`Load failed (${res.status})`);
                const payload = await res.json();
                setLeaveTypes(Array.isArray(payload?.data) ? payload.data : []);
            } catch (err) {
                if (err.name !== 'AbortError') console.error(err);
            }
        }
        loadLeaveTypes();
        return () => controller.abort();
    }, []);

    const onChange = (e) => setForm((prev) => ({ ...prev, [e.target.name]: e.target.value }));

    const onSubmit = async (e) => {
        e.preventDefault();
        setSaving(true);
        const body = new FormData();
        body.append('_token', csrfToken);
        Object.entries(form).forEach(([k, v]) => body.append(k, v || ''));

        try {
            const res = await fetch('/ess/leave-requests', { method: 'POST', body, credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            if (!res.ok) throw new Error(`Create failed (${res.status})`);
            window.location.href = '/ess/leave-requests';
        } catch (err) {
            console.error(err);
            window.alert('Unable to submit leave request.');
        } finally { setSaving(false); }
    };

    return <div className="page-content"><h1>{pageTitle}</h1><div className="form-card card"><div className="card-body"><form action="/ess/leave-requests" method="POST" onSubmit={onSubmit}><input type="hidden" name="_token" value={csrfToken} /><div className="mb-3"><label htmlFor="leave_type_id" className="form-label">Leave Type <span className="text-danger">*</span></label><select name="leave_type_id" id="leave_type_id" className="form-select" value={form.leave_type_id} onChange={onChange} required><option value="">- Select Leave Type -</option>{leaveTypes.map((lt) => <option key={lt.id} value={lt.id}>{lt.name}</option>)}</select></div><div className="row g-3"><div className="col-md-6"><label htmlFor="start_date" className="form-label">Start Date <span className="text-danger">*</span></label><input type="date" name="start_date" id="start_date" className="form-control" value={form.start_date} onChange={onChange} required /></div><div className="col-md-6"><label htmlFor="end_date" className="form-label">End Date <span className="text-danger">*</span></label><input type="date" name="end_date" id="end_date" className="form-control" value={form.end_date} onChange={onChange} required /></div></div><div className="mb-3 mt-3"><label htmlFor="days" className="form-label">Days</label><input type="number" step="0.01" name="days" id="days" className="form-control" value={form.days} onChange={onChange} placeholder="Auto-calculated if blank" /></div><div className="mb-3"><label htmlFor="reason" className="form-label">Reason</label><textarea name="reason" id="reason" className="form-control" rows="3" value={form.reason} onChange={onChange}></textarea></div><div><button type="submit" className="btn btn-primary" disabled={saving}>{saving ? 'Submitting...' : 'Submit Leave Request'}</button><a href="/ess/leave-requests" className="btn btn-outline-secondary ms-2">Cancel</a></div></form></div></div></div>;
}
