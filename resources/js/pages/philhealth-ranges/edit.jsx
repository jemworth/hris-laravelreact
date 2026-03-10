import React, { useEffect, useState } from 'react';

function getIdFromPath() {
    const m = window.location.pathname.match(/\/philhealth-ranges\/([^/]+)\/edit\/?$/);
    return m ? m[1] : '';
}

export default function RootPhilhealthRangesEdit() {
    const id = getIdFromPath();
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [form, setForm] = useState({ salary_min: '', salary_max: '', employee_contribution: '', employer_contribution: '', total_contribution: '', sort_order: '', is_active: true });

    useEffect(() => {
        document.title = 'Edit PhilHealth Range';
    }, []);

    useEffect(() => {
        const controller = new AbortController();
        async function loadRow() {
            if (!id) {
                setLoading(false);
                return;
            }
            try {
                const res = await fetch(`/api/philhealth-ranges/${id}`, { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } });
                if (!res.ok) throw new Error(`Load failed (${res.status})`);
                const row = await res.json();
                setForm({
                    salary_min: row?.salary_min != null ? String(row.salary_min) : '',
                    salary_max: row?.salary_max != null ? String(row.salary_max) : '',
                    employee_contribution: row?.employee_contribution != null ? String(row.employee_contribution) : '',
                    employer_contribution: row?.employer_contribution != null ? String(row.employer_contribution) : '',
                    total_contribution: row?.total_contribution != null ? String(row.total_contribution) : '',
                    sort_order: row?.sort_order != null ? String(row.sort_order) : '',
                    is_active: Boolean(row?.is_active),
                });
            } catch (err) {
                if (err.name !== 'AbortError') {
                    console.error(err);
                    window.alert('Unable to load range.');
                }
            } finally {
                setLoading(false);
            }
        }
        loadRow();
        return () => controller.abort();
    }, [id]);

    const onSubmit = async (e) => {
        e.preventDefault();
        if (!id || saving) return;
        setSaving(true);

        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('_method', 'PUT');
        payload.append('salary_min', form.salary_min || '');
        payload.append('salary_max', form.salary_max || '');
        payload.append('employee_contribution', form.employee_contribution || '');
        payload.append('employer_contribution', form.employer_contribution || '');
        payload.append('total_contribution', form.total_contribution || '');
        payload.append('sort_order', form.sort_order || '');
        if (form.is_active) payload.append('is_active', '1');

        try {
            const res = await fetch(`/philhealth-ranges/${id}`, { method: 'POST', body: payload, credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            if (!res.ok) throw new Error(`Update failed (${res.status})`);
            window.location.href = '/philhealth-ranges';
        } catch (err) {
            console.error(err);
            window.alert('Unable to update range.');
            setSaving(false);
        }
    };

    return (
        <div className="page-content">
            <h1>Edit PhilHealth Range</h1>
            <div className="form-card card">
                <div className="card-body">
                    {loading ? <p className="text-muted mb-0">Loading range...</p> : (
                        <form onSubmit={onSubmit}>
                            <div className="row g-3">
                                <div className="col-md-6"><label className="form-label">Salary Min <span className="text-danger">*</span></label><input type="number" step="0.01" required className="form-control" value={form.salary_min} onChange={(e) => setForm((p) => ({ ...p, salary_min: e.target.value }))} /></div>
                                <div className="col-md-6"><label className="form-label">Salary Max <span className="text-danger">*</span></label><input type="number" step="0.01" required className="form-control" value={form.salary_max} onChange={(e) => setForm((p) => ({ ...p, salary_max: e.target.value }))} /></div>
                                <div className="col-md-6"><label className="form-label">Employee Contribution <span className="text-danger">*</span></label><input type="number" step="0.01" required className="form-control" value={form.employee_contribution} onChange={(e) => setForm((p) => ({ ...p, employee_contribution: e.target.value }))} /></div>
                                <div className="col-md-6"><label className="form-label">Employer Contribution <span className="text-danger">*</span></label><input type="number" step="0.01" required className="form-control" value={form.employer_contribution} onChange={(e) => setForm((p) => ({ ...p, employer_contribution: e.target.value }))} /></div>
                                <div className="col-md-6"><label className="form-label">Total Contribution <span className="text-danger">*</span></label><input type="number" step="0.01" required className="form-control" value={form.total_contribution} onChange={(e) => setForm((p) => ({ ...p, total_contribution: e.target.value }))} /></div>
                                <div className="col-md-6"><label className="form-label">Sort Order</label><input type="number" className="form-control" value={form.sort_order} onChange={(e) => setForm((p) => ({ ...p, sort_order: e.target.value }))} /></div>
                                <div className="col-12"><div className="form-check"><input id="is_active" type="checkbox" className="form-check-input" checked={form.is_active} onChange={(e) => setForm((p) => ({ ...p, is_active: e.target.checked }))} /><label className="form-check-label" htmlFor="is_active">Active</label></div></div>
                            </div>
                            <div className="mt-3">
                                <button type="submit" className="btn btn-primary" disabled={saving}>{saving ? 'Saving...' : 'Update Range'}</button>
                                <a href="/philhealth-ranges" className="btn btn-outline-secondary ms-2">Cancel</a>
                            </div>
                        </form>
                    )}
                </div>
            </div>
        </div>
    );
}
