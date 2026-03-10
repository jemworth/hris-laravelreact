import React, { useEffect, useState } from 'react';

function getIdFromPath() {
    const m = window.location.pathname.match(/\/trainings\/([^/]+)\/edit\/?$/);
    return m ? m[1] : '';
}

function toDate(raw) {
    if (!raw) return '';
    if (/^\d{4}-\d{2}-\d{2}$/.test(raw)) return raw;
    const d = new Date(raw);
    if (Number.isNaN(d.getTime())) return '';
    return `${d.getFullYear()}-${`${d.getMonth() + 1}`.padStart(2, '0')}-${`${d.getDate()}`.padStart(2, '0')}`;
}

export default function RootTrainingsEdit() {
    const id = getIdFromPath();
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [form, setForm] = useState({ title: '', description: '', start_date: '', end_date: '', provider: '', type: '', status: 'scheduled' });

    useEffect(() => { document.title = 'Edit Training'; }, []);

    useEffect(() => {
        const controller = new AbortController();
        async function loadOne() {
            if (!id) { setLoading(false); return; }
            try {
                const res = await fetch(`/api/trainings/${id}`, { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } });
                if (!res.ok) throw new Error(`Load failed (${res.status})`);
                const row = await res.json();
                setForm({
                    title: row?.title || '',
                    description: row?.description || '',
                    start_date: toDate(row?.start_date),
                    end_date: toDate(row?.end_date),
                    provider: row?.provider || '',
                    type: row?.type || '',
                    status: row?.status || 'scheduled',
                });
            } catch (err) {
                if (err.name !== 'AbortError') { console.error(err); window.alert('Unable to load training.'); }
            } finally { setLoading(false); }
        }
        loadOne();
        return () => controller.abort();
    }, [id]);

    const onSubmit = async (e) => {
        e.preventDefault();
        if (!id) return;
        setSaving(true);
        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('_method', 'PUT');
        Object.entries(form).forEach(([k, v]) => payload.append(k, v || ''));
        try {
            const res = await fetch(`/api/trainings/${id}`, { method: 'POST', body: payload, credentials: 'same-origin', headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
            if (!res.ok) throw new Error(`Update failed (${res.status})`);
            window.location.href = `/trainings/${id}`;
        } catch (err) {
            console.error(err);
            window.alert('Unable to update training.');
            setSaving(false);
        }
    };

    return (
        <div className="page-content"><h1>Edit Training</h1><div className="form-card card"><div className="card-body">
            {loading ? <p className="text-muted mb-0">Loading training...</p> : (
                <form onSubmit={onSubmit}>
                    <div className="mb-3"><label className="form-label">Title <span className="text-danger">*</span></label><input type="text" required className="form-control" value={form.title} onChange={(e) => setForm((p) => ({ ...p, title: e.target.value }))} /></div>
                    <div className="mb-3"><label className="form-label">Description</label><textarea className="form-control" rows="3" value={form.description} onChange={(e) => setForm((p) => ({ ...p, description: e.target.value }))}></textarea></div>
                    <div className="row"><div className="col-md-6 mb-3"><label className="form-label">Start Date <span className="text-danger">*</span></label><input type="date" required className="form-control" value={form.start_date} onChange={(e) => setForm((p) => ({ ...p, start_date: e.target.value }))} /></div><div className="col-md-6 mb-3"><label className="form-label">End Date <span className="text-danger">*</span></label><input type="date" required className="form-control" value={form.end_date} onChange={(e) => setForm((p) => ({ ...p, end_date: e.target.value }))} /></div></div>
                    <div className="row"><div className="col-md-6 mb-3"><label className="form-label">Provider</label><input type="text" className="form-control" value={form.provider} onChange={(e) => setForm((p) => ({ ...p, provider: e.target.value }))} /></div><div className="col-md-6 mb-3"><label className="form-label">Type</label><input type="text" className="form-control" value={form.type} onChange={(e) => setForm((p) => ({ ...p, type: e.target.value }))} /></div></div>
                    <div className="mb-3"><label className="form-label">Status</label><select className="form-select" value={form.status} onChange={(e) => setForm((p) => ({ ...p, status: e.target.value }))}><option value="scheduled">Scheduled</option><option value="in_progress">In Progress</option><option value="completed">Completed</option><option value="cancelled">Cancelled</option></select></div>
                    <div><button type="submit" className="btn btn-primary" disabled={saving}>{saving ? 'Saving...' : 'Update Training'}</button><a href={`/trainings/${id}`} className="btn btn-outline-secondary ms-2">Cancel</a></div>
                </form>
            )}
        </div></div></div>
    );
}
