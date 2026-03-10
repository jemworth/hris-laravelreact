import React, { useEffect, useState } from 'react';

function getId() {
    const match = window.location.pathname.match(/\/departments\/([^/]+)\/edit\/?$/);
    return match ? match[1] : '';
}

export default function RootDepartmentsEdit() {
    const pageTitle = 'Edit Department';
    const id = getId();
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [loading, setLoading] = useState(false);
    const [saving, setSaving] = useState(false);
    const [form, setForm] = useState({ name: '', code: '', description: '', is_active: true });

    useEffect(() => { document.title = pageTitle; }, []);

    useEffect(() => {
        const controller = new AbortController();
        async function loadOne() {
            if (!id) return;
            setLoading(true);
            try {
                const res = await fetch(`/api/departments/${id}`, { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } });
                if (!res.ok) throw new Error(`Load failed (${res.status})`);
                const data = await res.json();
                setForm({ name: data?.name || '', code: data?.code || '', description: data?.description || '', is_active: Boolean(data?.is_active) });
            } catch (err) {
                if (err.name !== 'AbortError') { console.error(err); window.alert('Unable to load department.'); }
            } finally { setLoading(false); }
        }
        loadOne();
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
        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('_method', 'PUT');
        payload.append('name', form.name || '');
        payload.append('code', form.code || '');
        payload.append('description', form.description || '');
        if (form.is_active) payload.append('is_active', '1');
        try {
            const res = await fetch(`/departments/${id}`, { method: 'POST', body: payload, credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            if (!res.ok) throw new Error(`Update failed (${res.status})`);
            window.location.href = '/departments';
        } catch (err) {
            console.error(err);
            window.alert('Unable to update department.');
        } finally { setSaving(false); }
    };

    return (
        <div className="page-content"><h1>{pageTitle}</h1><div className="form-card card"><div className="card-body">
            <form action={id ? `/departments/${id}` : '#'} method="POST" onSubmit={onSubmit}>
                <input type="hidden" name="_token" value={csrfToken} /><input type="hidden" name="_method" value="PUT" />
                <div className="mb-3"><label htmlFor="name" className="form-label">Name <span className="text-danger">*</span></label><input type="text" name="name" id="name" className="form-control" value={form.name} onChange={onChange} required disabled={loading} /></div>
                <div className="mb-3"><label htmlFor="code" className="form-label">Code</label><input type="text" name="code" id="code" className="form-control" value={form.code} onChange={onChange} disabled={loading} /></div>
                <div className="mb-3"><label htmlFor="description" className="form-label">Description</label><textarea name="description" id="description" className="form-control" rows="3" value={form.description} onChange={onChange} disabled={loading}></textarea></div>
                <div className="mb-3 form-check"><input type="checkbox" name="is_active" id="is_active" className="form-check-input" checked={form.is_active} onChange={onChange} disabled={loading} /><label htmlFor="is_active" className="form-check-label">Active</label></div>
                <div><button type="submit" className="btn btn-primary" disabled={saving || loading}>{saving ? 'Saving...' : 'Update Department'}</button><a href="/departments" className="btn btn-outline-secondary">Cancel</a></div>
            </form>
        </div></div></div>
    );
}
