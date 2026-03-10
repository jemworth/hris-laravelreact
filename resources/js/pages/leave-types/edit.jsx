import React, { useEffect, useState } from 'react';

function getIdFromPath() {
    const match = window.location.pathname.match(/\/leave-types\/([^/]+)\/edit\/?$/);
    return match ? match[1] : '';
}

export default function RootLeaveTypesEdit() {
    const pageTitle = 'Edit Leave Type';
    const id = getIdFromPath();
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    const [loading, setLoading] = useState(false);
    const [saving, setSaving] = useState(false);
    const [form, setForm] = useState({
        name: '',
        code: '',
        default_days_per_year: '',
        description: '',
        is_paid: true,
        requires_approval: true,
        is_active: true,
    });

    useEffect(() => {
        document.title = pageTitle;
    }, []);

    useEffect(() => {
        const controller = new AbortController();
        async function loadOne() {
            if (!id) return;
            setLoading(true);
            try {
                const res = await fetch(`/api/leave-types/${id}`, {
                    method: 'GET',
                    credentials: 'same-origin',
                    signal: controller.signal,
                    headers: { Accept: 'application/json' },
                });
                if (!res.ok) throw new Error(`Load failed (${res.status})`);
                const item = await res.json();
                setForm({
                    name: item?.name || '',
                    code: item?.code || '',
                    default_days_per_year: item?.default_days_per_year != null ? String(item.default_days_per_year) : '',
                    description: item?.description || '',
                    is_paid: Boolean(item?.is_paid),
                    requires_approval: Boolean(item?.requires_approval),
                    is_active: Boolean(item?.is_active),
                });
            } catch (err) {
                if (err.name !== 'AbortError') {
                    console.error(err);
                    window.alert('Unable to load leave type.');
                }
            } finally {
                setLoading(false);
            }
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
        payload.append('default_days_per_year', form.default_days_per_year || '');
        payload.append('description', form.description || '');
        if (form.is_paid) payload.append('is_paid', '1');
        if (form.requires_approval) payload.append('requires_approval', '1');
        if (form.is_active) payload.append('is_active', '1');

        try {
            const res = await fetch(`/leave-types/${id}`, {
                method: 'POST',
                body: payload,
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!res.ok) throw new Error(`Update failed (${res.status})`);
            window.location.href = '/leave-types';
        } catch (err) {
            console.error(err);
            window.alert('Unable to update leave type.');
        } finally {
            setSaving(false);
        }
    };

    return (
        <div className="page-content">
            <h1>{pageTitle}</h1>
            <div className="form-card card">
                <div className="card-body">
                    <form action={id ? `/leave-types/${id}` : '#'} method="POST" onSubmit={onSubmit}>
                        <input type="hidden" name="_token" value={csrfToken} />
                        <input type="hidden" name="_method" value="PUT" />
                        <div className="mb-3">
                            <label htmlFor="name" className="form-label">Name <span className="text-danger">*</span></label>
                            <input type="text" name="name" id="name" className="form-control" value={form.name} onChange={onChange} required disabled={loading} />
                        </div>
                        <div className="mb-3">
                            <label htmlFor="code" className="form-label">Code</label>
                            <input type="text" name="code" id="code" className="form-control" value={form.code} onChange={onChange} disabled={loading} />
                        </div>
                        <div className="mb-3">
                            <label htmlFor="default_days_per_year" className="form-label">Default Days Per Year</label>
                            <input type="number" step="0.01" name="default_days_per_year" id="default_days_per_year" className="form-control" value={form.default_days_per_year} onChange={onChange} disabled={loading} />
                        </div>
                        <div className="mb-3">
                            <label htmlFor="description" className="form-label">Description</label>
                            <textarea name="description" id="description" className="form-control" rows="3" value={form.description} onChange={onChange} disabled={loading}></textarea>
                        </div>
                        <div className="mb-3 form-check">
                            <input type="checkbox" name="is_paid" id="is_paid" className="form-check-input" checked={form.is_paid} onChange={onChange} disabled={loading} />
                            <label htmlFor="is_paid" className="form-check-label">Paid Leave</label>
                        </div>
                        <div className="mb-3 form-check">
                            <input type="checkbox" name="requires_approval" id="requires_approval" className="form-check-input" checked={form.requires_approval} onChange={onChange} disabled={loading} />
                            <label htmlFor="requires_approval" className="form-check-label">Requires Approval</label>
                        </div>
                        <div className="mb-3 form-check">
                            <input type="checkbox" name="is_active" id="is_active" className="form-check-input" checked={form.is_active} onChange={onChange} disabled={loading} />
                            <label htmlFor="is_active" className="form-check-label">Active</label>
                        </div>
                        <div>
                            <button type="submit" className="btn btn-primary" disabled={saving || loading}>{saving ? 'Saving...' : 'Update Leave Type'}</button>
                            <a href="/leave-types" className="btn btn-outline-secondary ms-2">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    );
}
