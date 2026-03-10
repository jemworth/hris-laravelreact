import React, { useEffect, useState } from 'react';

function getIdFromPath() {
    const match = window.location.pathname.match(/\/holidays\/([^/]+)\/edit\/?$/);
    return match ? match[1] : '';
}

function toDate(value) {
    if (!value) return '';
    const d = new Date(value);
    if (Number.isNaN(d.getTime())) return '';
    return d.toISOString().slice(0, 10);
}

export default function RootHolidaysEdit() {
    const pageTitle = 'Edit Holiday';
    const id = getIdFromPath();
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [loading, setLoading] = useState(false);
    const [saving, setSaving] = useState(false);
    const [form, setForm] = useState({ name: '', date: '', type: '', rate: '', is_recurring: false, description: '' });

    useEffect(() => { document.title = pageTitle; }, []);
    useEffect(() => {
        const controller = new AbortController();
        async function loadHoliday() {
            if (!id) return;
            setLoading(true);
            try {
                const res = await fetch(`/api/holidays/${id}`, { method: 'GET', credentials: 'same-origin', headers: { Accept: 'application/json' }, signal: controller.signal });
                if (!res.ok) throw new Error(`Load failed (${res.status})`);
                const holiday = await res.json();
                setForm({ name: holiday.name || '', date: toDate(holiday.date), type: holiday.type || '', rate: holiday.rate ?? '', is_recurring: Boolean(holiday.is_recurring), description: holiday.description || '' });
            } catch (err) {
                if (err.name !== 'AbortError') console.error(err);
            } finally { setLoading(false); }
        }
        loadHoliday();
        return () => controller.abort();
    }, [id]);

    const onChange = (e) => {
        const { name, value, type, checked } = e.target;
        setForm((prev) => ({ ...prev, [name]: type === 'checkbox' ? checked : value }));
    };

    const onSubmit = async (e) => {
        e.preventDefault();
        if (!id) return;
        setSaving(true);
        const body = new FormData();
        body.append('_token', csrfToken);
        body.append('_method', 'PUT');
        Object.entries(form).forEach(([k, v]) => body.append(k, k === 'is_recurring' ? (v ? '1' : '') : (v || '')));

        try {
            const res = await fetch(`/holidays/${id}`, { method: 'POST', body, credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            if (!res.ok) throw new Error(`Update failed (${res.status})`);
            window.location.href = '/holidays';
        } catch (err) {
            console.error(err);
            window.alert('Unable to update holiday.');
        } finally { setSaving(false); }
    };

    if (!id) return <div className="page-content"><h1>{pageTitle}</h1><div className="alert alert-info">Missing holiday id in URL.</div></div>;

    return <div className="page-content"><h1>{pageTitle}</h1><div className="form-card card"><div className="card-body"><form action={`/holidays/${id}`} method="POST" onSubmit={onSubmit}><input type="hidden" name="_token" value={csrfToken} /><input type="hidden" name="_method" value="PUT" /><div className="mb-3"><label htmlFor="name" className="form-label">Name <span className="text-danger">*</span></label><input type="text" name="name" id="name" className="form-control" value={form.name} onChange={onChange} required disabled={loading} /></div><div className="mb-3"><label htmlFor="date" className="form-label">Date <span className="text-danger">*</span></label><input type="date" name="date" id="date" className="form-control" value={form.date} onChange={onChange} required disabled={loading} /></div><div className="mb-3"><label htmlFor="type" className="form-label">Type</label><input type="text" name="type" id="type" className="form-control" value={form.type} onChange={onChange} placeholder="e.g. Regular, Special" disabled={loading} /></div><div className="mb-3"><label htmlFor="rate" className="form-label">Rate (e.g. 1.5 for 150%)</label><input type="number" step="0.01" name="rate" id="rate" className="form-control" value={form.rate} onChange={onChange} disabled={loading} /></div><div className="mb-3 form-check"><input type="checkbox" name="is_recurring" id="is_recurring" className="form-check-input" checked={form.is_recurring} onChange={onChange} disabled={loading} /><label htmlFor="is_recurring" className="form-check-label">Recurring (same date every year)</label></div><div className="mb-3"><label htmlFor="description" className="form-label">Description</label><textarea name="description" id="description" className="form-control" rows="3" value={form.description} onChange={onChange} disabled={loading}></textarea></div><div><button type="submit" className="btn btn-primary" disabled={loading || saving}>{saving ? 'Updating...' : 'Update Holiday'}</button><a href="/holidays" className="btn btn-outline-secondary ms-2">Cancel</a></div></form></div></div></div>;
}
