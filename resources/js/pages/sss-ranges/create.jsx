import React, { useEffect, useState } from 'react';

export default function RootSssRangesCreate() {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [saving, setSaving] = useState(false);
    const [form, setForm] = useState({
        salary_min: '',
        salary_max: '',
        employee_contribution: '',
        employer_contribution: '',
        total_contribution: '',
        sort_order: '',
        is_active: true,
    });

    useEffect(() => {
        document.title = 'Add SSS Range';
    }, []);

    const onSubmit = async (e) => {
        e.preventDefault();
        setSaving(true);
        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('salary_min', form.salary_min || '');
        payload.append('salary_max', form.salary_max || '');
        payload.append('employee_contribution', form.employee_contribution || '');
        payload.append('employer_contribution', form.employer_contribution || '');
        payload.append('total_contribution', form.total_contribution || '');
        payload.append('sort_order', form.sort_order || '');
        if (form.is_active) payload.append('is_active', '1');

        try {
            const res = await fetch('/api/sss-ranges', { method: 'POST', body: payload, credentials: 'same-origin', headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
            if (!res.ok) throw new Error(`Save failed (${res.status})`);
            window.location.href = '/sss-ranges';
        } catch (err) {
            console.error(err);
            window.alert('Unable to save range.');
            setSaving(false);
        }
    };

    return (
        <div className="page-content">
            <h1>Add SSS Range</h1>
            <div className="form-card card"><div className="card-body">
                <form onSubmit={onSubmit}>
                    <div className="row g-3">
                        <div className="col-md-6"><label className="form-label">Salary Min <span className="text-danger">*</span></label><input type="number" step="0.01" required className="form-control" value={form.salary_min} onChange={(e) => setForm((p) => ({ ...p, salary_min: e.target.value }))} /></div>
                        <div className="col-md-6"><label className="form-label">Salary Max <span className="text-danger">*</span></label><input type="number" step="0.01" required className="form-control" value={form.salary_max} onChange={(e) => setForm((p) => ({ ...p, salary_max: e.target.value }))} /></div>
                        <div className="col-md-6"><label className="form-label">Employee Contribution <span className="text-danger">*</span></label><input type="number" step="0.01" required className="form-control" value={form.employee_contribution} onChange={(e) => setForm((p) => ({ ...p, employee_contribution: e.target.value }))} /></div>
                        <div className="col-md-6"><label className="form-label">Employer Contribution <span className="text-danger">*</span></label><input type="number" step="0.01" required className="form-control" value={form.employer_contribution} onChange={(e) => setForm((p) => ({ ...p, employer_contribution: e.target.value }))} /></div>
                        <div className="col-md-6"><label className="form-label">Total Contribution</label><input type="number" step="0.01" className="form-control" value={form.total_contribution} onChange={(e) => setForm((p) => ({ ...p, total_contribution: e.target.value }))} /></div>
                        <div className="col-md-6"><label className="form-label">Sort Order</label><input type="number" className="form-control" value={form.sort_order} onChange={(e) => setForm((p) => ({ ...p, sort_order: e.target.value }))} /></div>
                        <div className="col-12"><div className="form-check"><input id="is_active" type="checkbox" className="form-check-input" checked={form.is_active} onChange={(e) => setForm((p) => ({ ...p, is_active: e.target.checked }))} /><label htmlFor="is_active" className="form-check-label">Active</label></div></div>
                    </div>
                    <div className="mt-3"><button type="submit" className="btn btn-primary" disabled={saving}>{saving ? 'Saving...' : 'Save Range'}</button><a href="/sss-ranges" className="btn btn-outline-secondary ms-2">Cancel</a></div>
                </form>
            </div></div>
        </div>
    );
}
