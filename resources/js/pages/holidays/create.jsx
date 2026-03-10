import React, { useEffect, useState } from 'react';

export default function RootHolidaysCreate() {
    const pageTitle = 'Add Holiday';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [saving, setSaving] = useState(false);
    const [form, setForm] = useState({ name: '', date: '', type: '', rate: '', is_recurring: false, description: '' });

    useEffect(() => { document.title = pageTitle; }, []);

    const onChange = (e) => {
        const { name, value, type, checked } = e.target;
        setForm((prev) => ({ ...prev, [name]: type === 'checkbox' ? checked : value }));
    };

    const onSubmit = async (e) => {
        e.preventDefault();
        setSaving(true);
        const body = new FormData();
        body.append('_token', csrfToken);
        Object.entries(form).forEach(([k, v]) => body.append(k, k === 'is_recurring' ? (v ? '1' : '') : (v || '')));

        try {
            const res = await fetch('/holidays', { method: 'POST', body, credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            if (!res.ok) throw new Error(`Create failed (${res.status})`);
            window.location.href = '/holidays';
        } catch (err) {
            console.error(err);
            window.alert('Unable to save holiday.');
        } finally { setSaving(false); }
    };

    return <div className="page-content"><h1>{pageTitle}</h1><div className="form-card card"><div className="card-body"><form action="/holidays" method="POST" onSubmit={onSubmit}><input type="hidden" name="_token" value={csrfToken} /><div className="mb-3"><label htmlFor="name" className="form-label">Name <span className="text-danger">*</span></label><input type="text" name="name" id="name" className="form-control" value={form.name} onChange={onChange} required /></div><div className="mb-3"><label htmlFor="date" className="form-label">Date <span className="text-danger">*</span></label><input type="date" name="date" id="date" className="form-control" value={form.date} onChange={onChange} required /></div><div className="mb-3"><label htmlFor="type" className="form-label">Type</label><input type="text" name="type" id="type" className="form-control" value={form.type} onChange={onChange} placeholder="e.g. Regular, Special" /></div><div className="mb-3"><label htmlFor="rate" className="form-label">Rate (e.g. 1.5 for 150%)</label><input type="number" step="0.01" name="rate" id="rate" className="form-control" value={form.rate} onChange={onChange} /></div><div className="mb-3 form-check"><input type="checkbox" name="is_recurring" id="is_recurring" className="form-check-input" checked={form.is_recurring} onChange={onChange} /><label htmlFor="is_recurring" className="form-check-label">Recurring (same date every year)</label></div><div className="mb-3"><label htmlFor="description" className="form-label">Description</label><textarea name="description" id="description" className="form-control" rows="3" value={form.description} onChange={onChange}></textarea></div><div><button type="submit" className="btn btn-primary" disabled={saving}>{saving ? 'Saving...' : 'Save Holiday'}</button><a href="/holidays" className="btn btn-outline-secondary ms-2">Cancel</a></div></form></div></div></div>;
}
