import React, { useEffect, useState } from 'react';

export default function RootEssProfileEdit() {
    const pageTitle = 'Edit Profile';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [employee, setEmployee] = useState(null);
    const [saving, setSaving] = useState(false);
    const [form, setForm] = useState({ email: '', phone: '', mobile: '', address: '', emergency_contact: '' });

    useEffect(() => { document.title = pageTitle; }, []);
    useEffect(() => {
        const controller = new AbortController();
        async function loadProfile() {
            try {
                const res = await fetch('/api/employees?limit=1', { method: 'GET', credentials: 'same-origin', headers: { Accept: 'application/json' }, signal: controller.signal });
                if (!res.ok) throw new Error(`Load failed (${res.status})`);
                const payload = await res.json();
                const first = Array.isArray(payload?.data) && payload.data.length > 0 ? payload.data[0] : null;
                setEmployee(first);
                setForm({ email: first?.email || '', phone: first?.phone || '', mobile: first?.mobile || '', address: first?.address || '', emergency_contact: first?.emergency_contact || '' });
            } catch (err) {
                if (err.name !== 'AbortError') console.error(err);
            }
        }
        loadProfile();
        return () => controller.abort();
    }, []);

    const onChange = (e) => setForm((prev) => ({ ...prev, [e.target.name]: e.target.value }));

    const onSubmit = async (e) => {
        e.preventDefault();
        setSaving(true);
        const body = new FormData();
        body.append('_token', csrfToken);
        body.append('_method', 'PUT');
        Object.entries(form).forEach(([k, v]) => body.append(k, v || ''));

        try {
            const res = await fetch('/ess/profile', { method: 'POST', body, credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            if (!res.ok) throw new Error(`Update failed (${res.status})`);
            window.location.href = '/ess/profile';
        } catch (err) {
            console.error(err);
            window.alert('Unable to update profile.');
        } finally { setSaving(false); }
    };

    return <div className="page-content"><h1>{pageTitle}</h1><div className="form-card card"><div className="card-body">{!employee ? <div className="text-muted">No profile data available.</div> : <form action="/ess/profile" method="POST" onSubmit={onSubmit}><input type="hidden" name="_token" value={csrfToken} /><input type="hidden" name="_method" value="PUT" /><div className="mb-3"><label htmlFor="email" className="form-label">Email</label><input type="email" name="email" id="email" className="form-control" value={form.email} onChange={onChange} /></div><div className="mb-3"><label htmlFor="phone" className="form-label">Phone</label><input type="text" name="phone" id="phone" className="form-control" value={form.phone} onChange={onChange} /></div><div className="mb-3"><label htmlFor="mobile" className="form-label">Mobile</label><input type="text" name="mobile" id="mobile" className="form-control" value={form.mobile} onChange={onChange} /></div><div className="mb-3"><label htmlFor="address" className="form-label">Address</label><textarea name="address" id="address" className="form-control" rows="3" value={form.address} onChange={onChange}></textarea></div><div className="mb-3"><label htmlFor="emergency_contact" className="form-label">Emergency Contact</label><textarea name="emergency_contact" id="emergency_contact" className="form-control" rows="2" value={form.emergency_contact} onChange={onChange}></textarea></div><div><button type="submit" className="btn btn-primary" disabled={saving}>{saving ? 'Saving...' : 'Save Changes'}</button><a href="/ess/profile" className="btn btn-outline-secondary ms-2">Cancel</a></div></form>}</div></div></div>;
}
