import React, { useEffect, useState } from 'react';

export default function RootLeaveTypesCreate() {
    const pageTitle = 'Add Leave Type';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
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

    const onChange = (e) => {
        const { name, value, type, checked } = e.target;
        setForm((prev) => ({ ...prev, [name]: type === 'checkbox' ? checked : value }));
    };

    const onSubmit = async (e) => {
        e.preventDefault();
        setSaving(true);

        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('name', form.name || '');
        payload.append('code', form.code || '');
        payload.append('default_days_per_year', form.default_days_per_year || '');
        payload.append('description', form.description || '');
        if (form.is_paid) payload.append('is_paid', '1');
        if (form.requires_approval) payload.append('requires_approval', '1');
        if (form.is_active) payload.append('is_active', '1');

        try {
            const res = await fetch('/leave-types', {
                method: 'POST',
                body: payload,
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!res.ok) throw new Error(`Save failed (${res.status})`);
            window.location.href = '/leave-types';
        } catch (err) {
            console.error(err);
            window.alert('Unable to save leave type.');
        } finally {
            setSaving(false);
        }
    };

    return (
        <div className="page-content">
            <h1>{pageTitle}</h1>
            <div className="form-card card">
                <div className="card-body">
                    <form action="/leave-types" method="POST" onSubmit={onSubmit}>
                        <input type="hidden" name="_token" value={csrfToken} />
                        <div className="mb-3">
                            <label htmlFor="name" className="form-label">Name <span className="text-danger">*</span></label>
                            <input type="text" name="name" id="name" className="form-control" value={form.name} onChange={onChange} required />
                        </div>
                        <div className="mb-3">
                            <label htmlFor="code" className="form-label">Code</label>
                            <input type="text" name="code" id="code" className="form-control" value={form.code} onChange={onChange} />
                        </div>
                        <div className="mb-3">
                            <label htmlFor="default_days_per_year" className="form-label">Default Days Per Year</label>
                            <input type="number" step="0.01" name="default_days_per_year" id="default_days_per_year" className="form-control" value={form.default_days_per_year} onChange={onChange} />
                        </div>
                        <div className="mb-3">
                            <label htmlFor="description" className="form-label">Description</label>
                            <textarea name="description" id="description" className="form-control" rows="3" value={form.description} onChange={onChange}></textarea>
                        </div>
                        <div className="mb-3 form-check">
                            <input type="checkbox" name="is_paid" id="is_paid" className="form-check-input" checked={form.is_paid} onChange={onChange} />
                            <label htmlFor="is_paid" className="form-check-label">Paid Leave</label>
                        </div>
                        <div className="mb-3 form-check">
                            <input type="checkbox" name="requires_approval" id="requires_approval" className="form-check-input" checked={form.requires_approval} onChange={onChange} />
                            <label htmlFor="requires_approval" className="form-check-label">Requires Approval</label>
                        </div>
                        <div className="mb-3 form-check">
                            <input type="checkbox" name="is_active" id="is_active" className="form-check-input" checked={form.is_active} onChange={onChange} />
                            <label htmlFor="is_active" className="form-check-label">Active</label>
                        </div>
                        <div>
                            <button type="submit" className="btn btn-primary" disabled={saving}>{saving ? 'Saving...' : 'Save Leave Type'}</button>
                            <a href="/leave-types" className="btn btn-outline-secondary ms-2">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    );
}
