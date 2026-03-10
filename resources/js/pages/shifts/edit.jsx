import React, { useEffect, useState } from 'react';

function getIdFromPath() {
    const m = window.location.pathname.match(/\/shifts\/([^/]+)\/edit\/?$/);
    return m ? m[1] : '';
}

function toTimeValue(raw) {
    if (!raw) return '';
    return String(raw).slice(0, 5);
}

export default function RootShiftsEdit() {
    const id = getIdFromPath();
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [form, setForm] = useState({ name: '', start_time: '', end_time: '', break_minutes: '60', is_night_shift: false });

    useEffect(() => {
        document.title = 'Edit Shift';
    }, []);

    useEffect(() => {
        const controller = new AbortController();
        async function loadOne() {
            if (!id) {
                setLoading(false);
                return;
            }
            try {
                const res = await fetch(`/api/shifts/${id}`, { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } });
                if (!res.ok) throw new Error(`Load failed (${res.status})`);
                const shift = await res.json();
                setForm({
                    name: shift?.name || '',
                    start_time: toTimeValue(shift?.start_time),
                    end_time: toTimeValue(shift?.end_time),
                    break_minutes: shift?.break_minutes != null ? String(shift.break_minutes) : '60',
                    is_night_shift: Boolean(shift?.is_night_shift),
                });
            } catch (err) {
                if (err.name !== 'AbortError') {
                    console.error(err);
                    window.alert('Unable to load shift.');
                }
            } finally {
                setLoading(false);
            }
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
        payload.append('name', form.name || '');
        payload.append('start_time', form.start_time || '');
        payload.append('end_time', form.end_time || '');
        payload.append('break_minutes', form.break_minutes || '0');
        if (form.is_night_shift) payload.append('is_night_shift', '1');

        try {
            const res = await fetch(`/api/shifts/${id}`, { method: 'POST', body: payload, credentials: 'same-origin', headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
            if (!res.ok) throw new Error(`Update failed (${res.status})`);
            window.location.href = '/shifts';
        } catch (err) {
            console.error(err);
            window.alert('Unable to update shift.');
            setSaving(false);
        }
    };

    return (
        <div className="page-content">
            <h1>Edit Shift</h1>
            <div className="form-card card"><div className="card-body">
                {loading ? <p className="text-muted mb-0">Loading shift...</p> : (
                    <form onSubmit={onSubmit}>
                        <div className="mb-3"><label className="form-label">Name <span className="text-danger">*</span></label><input type="text" required className="form-control" value={form.name} onChange={(e) => setForm((p) => ({ ...p, name: e.target.value }))} /></div>
                        <div className="row">
                            <div className="col-md-6 mb-3"><label className="form-label">Start Time <span className="text-danger">*</span></label><input type="time" required className="form-control" value={form.start_time} onChange={(e) => setForm((p) => ({ ...p, start_time: e.target.value }))} /></div>
                            <div className="col-md-6 mb-3"><label className="form-label">End Time <span className="text-danger">*</span></label><input type="time" required className="form-control" value={form.end_time} onChange={(e) => setForm((p) => ({ ...p, end_time: e.target.value }))} /></div>
                        </div>
                        <div className="mb-3"><label className="form-label">Break (minutes)</label><input type="number" min="0" max="480" className="form-control" value={form.break_minutes} onChange={(e) => setForm((p) => ({ ...p, break_minutes: e.target.value }))} /></div>
                        <div className="mb-3 form-check"><input id="is_night_shift" type="checkbox" className="form-check-input" checked={form.is_night_shift} onChange={(e) => setForm((p) => ({ ...p, is_night_shift: e.target.checked }))} /><label htmlFor="is_night_shift" className="form-check-label">Night Shift</label></div>
                        <div><button type="submit" className="btn btn-primary" disabled={saving}>{saving ? 'Saving...' : 'Update Shift'}</button><a href="/shifts" className="btn btn-outline-secondary ms-2">Cancel</a></div>
                    </form>
                )}
            </div></div>
        </div>
    );
}
