import React, { useEffect, useState } from 'react';

export default function RootTrainingsCreate() {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [saving, setSaving] = useState(false);
    const [form, setForm] = useState({ title: '', description: '', start_date: '', end_date: '', provider: '', type: '', status: 'scheduled' });

    useEffect(() => { document.title = 'Add Training'; }, []);

    const onSubmit = async (e) => {
        e.preventDefault();
        setSaving(true);
        const payload = new FormData();
        payload.append('_token', csrfToken);
        Object.entries(form).forEach(([k, v]) => payload.append(k, v || ''));
        try {
            const res = await fetch('/api/trainings', { method: 'POST', body: payload, credentials: 'same-origin', headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
            if (!res.ok) throw new Error(`Save failed (${res.status})`);
            window.location.href = '/trainings';
        } catch (err) {
            console.error(err);
            window.alert('Unable to save training.');
            setSaving(false);
        }
    };

    return (
        <div className="page-content"><h1>Add Training</h1>
            <div className="form-card card"><div className="card-body">
                <form onSubmit={onSubmit}>
                    <div className="mb-3"><label className="form-label">Title <span className="text-danger">*</span></label><input type="text" required className="form-control" value={form.title} onChange={(e) => setForm((p) => ({ ...p, title: e.target.value }))} /></div>
                    <div className="mb-3"><label className="form-label">Description</label><textarea className="form-control" rows="3" value={form.description} onChange={(e) => setForm((p) => ({ ...p, description: e.target.value }))}></textarea></div>
                    <div className="row"><div className="col-md-6 mb-3"><label className="form-label">Start Date <span className="text-danger">*</span></label><input type="date" required className="form-control" value={form.start_date} onChange={(e) => setForm((p) => ({ ...p, start_date: e.target.value }))} /></div><div className="col-md-6 mb-3"><label className="form-label">End Date <span className="text-danger">*</span></label><input type="date" required className="form-control" value={form.end_date} onChange={(e) => setForm((p) => ({ ...p, end_date: e.target.value }))} /></div></div>
                    <div className="row"><div className="col-md-6 mb-3"><label className="form-label">Provider</label><input type="text" className="form-control" value={form.provider} onChange={(e) => setForm((p) => ({ ...p, provider: e.target.value }))} /></div><div className="col-md-6 mb-3"><label className="form-label">Type</label><input type="text" className="form-control" placeholder="e.g. workshop, seminar" value={form.type} onChange={(e) => setForm((p) => ({ ...p, type: e.target.value }))} /></div></div>
                    <div className="mb-3"><label className="form-label">Status</label><select className="form-select" value={form.status} onChange={(e) => setForm((p) => ({ ...p, status: e.target.value }))}><option value="scheduled">Scheduled</option><option value="in_progress">In Progress</option><option value="completed">Completed</option><option value="cancelled">Cancelled</option></select></div>
                    <div><button type="submit" className="btn btn-primary" disabled={saving}>{saving ? 'Saving...' : 'Save Training'}</button><a href="/trainings" className="btn btn-outline-secondary ms-2">Cancel</a></div>
                </form>
            </div></div>
        </div>
    );
}
