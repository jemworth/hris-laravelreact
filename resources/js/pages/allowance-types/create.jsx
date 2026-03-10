import React, { useEffect, useState } from 'react';

export default function RootAllowanceTypesCreate() {
    const pageTitle = 'Add Allowance Type';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [saving, setSaving] = useState(false);
    const [form, setForm] = useState({
        name: '',
        code: '',
        type: '',
        amount: '',
        is_taxable: false,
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
        payload.append('type', form.type || '');
        payload.append('amount', form.amount || '');
        if (form.is_taxable) payload.append('is_taxable', '1');
        if (form.is_active) payload.append('is_active', '1');

        try {
            const res = await fetch('/allowance-types', {
                method: 'POST',
                body: payload,
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!res.ok) throw new Error(`Save failed (${res.status})`);
            window.location.href = '/allowance-types';
        } catch (err) {
            console.error(err);
            window.alert('Unable to save allowance type.');
        } finally {
            setSaving(false);
        }
    };

    return (
        <div className="page-content">
            <h1>{pageTitle}</h1>
            <div className="form-card card">
                <div className="card-body">
                    <form action="/allowance-types" method="POST" onSubmit={onSubmit}>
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
                            <label htmlFor="type" className="form-label">Type</label>
                            <input type="text" name="type" id="type" className="form-control" value={form.type} onChange={onChange} placeholder="e.g. fixed, percentage" />
                        </div>
                        <div className="mb-3">
                            <label htmlFor="amount" className="form-label">Amount</label>
                            <input type="number" step="0.01" name="amount" id="amount" className="form-control" value={form.amount} onChange={onChange} />
                        </div>
                        <div className="mb-3 form-check">
                            <input type="checkbox" name="is_taxable" id="is_taxable" className="form-check-input" checked={form.is_taxable} onChange={onChange} />
                            <label htmlFor="is_taxable" className="form-check-label">Taxable</label>
                        </div>
                        <div className="mb-3 form-check">
                            <input type="checkbox" name="is_active" id="is_active" className="form-check-input" checked={form.is_active} onChange={onChange} />
                            <label htmlFor="is_active" className="form-check-label">Active</label>
                        </div>
                        <div className="d-flex gap-2">
                            <button type="submit" className="btn btn-primary" disabled={saving}>{saving ? 'Saving...' : 'Save Allowance Type'}</button>
                            <a href="/allowance-types" className="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    );
}
