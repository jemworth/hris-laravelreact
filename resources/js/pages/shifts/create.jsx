import React, { useEffect, useState } from 'react';

export default function RootShiftsCreate() {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [saving, setSaving] = useState(false);
    const [form, setForm] = useState({ name: '', start_time: '', end_time: '', break_minutes: '60', is_night_shift: false });

    useEffect(() => {
        document.title = 'Add Shift';
    }, []);

    const onSubmit = async (e) => {
        e.preventDefault();
        setSaving(true);
        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('name', form.name || '');
        payload.append('start_time', form.start_time || '');
        payload.append('end_time', form.end_time || '');
        payload.append('break_minutes', form.break_minutes || '0');
        if (form.is_night_shift) payload.append('is_night_shift', '1');

        try {
            const res = await fetch('/api/shifts', { method: 'POST', body: payload, credentials: 'same-origin', headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
            if (!res.ok) throw new Error(`Save failed (${res.status})`);
            window.location.href = '/shifts';
        } catch (err) {
            console.error(err);
            window.alert('Unable to save shift.');
            setSaving(false);
        }
    };

    return (
        <div className="page-content">
            <h1>Add Shift</h1>
            <div className="form-card card">
                <div className="card-body">
                    <form onSubmit={onSubmit}>
                        <div className="mb-3"><label className="form-label">Name <span className="text-danger">*</span></label><input type="text" required className="form-control" value={form.name} onChange={(e) => setForm((p) => ({ ...p, name: e.target.value }))} /></div>
                        <div className="row">
                            <div className="col-md-6 mb-3"><label className="form-label">Start Time <span className="text-danger">*</span></label><input type="time" required className="form-control" value={form.start_time} onChange={(e) => setForm((p) => ({ ...p, start_time: e.target.value }))} /></div>
                            <div className="col-md-6 mb-3"><label className="form-label">End Time <span className="text-danger">*</span></label><input type="time" required className="form-control" value={form.end_time} onChange={(e) => setForm((p) => ({ ...p, end_time: e.target.value }))} /></div>
                        </div>
                        <div className="mb-3"><label className="form-label">Break (minutes)</label><input type="number" min="0" max="480" className="form-control" value={form.break_minutes} onChange={(e) => setForm((p) => ({ ...p, break_minutes: e.target.value }))} /></div>
                        <div className="mb-3 form-check"><input id="is_night_shift" type="checkbox" className="form-check-input" checked={form.is_night_shift} onChange={(e) => setForm((p) => ({ ...p, is_night_shift: e.target.checked }))} /><label htmlFor="is_night_shift" className="form-check-label">Night Shift</label></div>
                        <div><button type="submit" className="btn btn-primary" disabled={saving}>{saving ? 'Saving...' : 'Save Shift'}</button><a href="/shifts" className="btn btn-outline-secondary ms-2">Cancel</a></div>
                    </form>
                </div>
            </div>
        </div>
    );
}
