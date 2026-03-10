import React, { useEffect, useState } from 'react';

function getIdFromPath() {
    const match = window.location.pathname.match(/\/pagibig-ranges\/([^/]+)\/edit\/?$/);
    return match ? match[1] : '';
}

export default function RootPagibigRangesEdit() {
    const pageTitle = 'Edit Pag-IBIG Range';
    const id = getIdFromPath();
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    const [loading, setLoading] = useState(false);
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
        document.title = pageTitle;
    }, []);

    useEffect(() => {
        const controller = new AbortController();
        async function loadOne() {
            if (!id) return;
            setLoading(true);
            try {
                const res = await fetch(`/api/pagibig-ranges/${id}`, {
                    method: 'GET',
                    credentials: 'same-origin',
                    signal: controller.signal,
                    headers: { Accept: 'application/json' },
                });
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
        payload.append('salary_min', form.salary_min || '');
        payload.append('salary_max', form.salary_max || '');
        payload.append('employee_contribution', form.employee_contribution || '');
        payload.append('employer_contribution', form.employer_contribution || '');
        payload.append('total_contribution', form.total_contribution || '');
        payload.append('sort_order', form.sort_order || '');
        if (form.is_active) payload.append('is_active', '1');

        try {
            const res = await fetch(`/pagibig-ranges/${id}`, {
                method: 'POST',
                body: payload,
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!res.ok) throw new Error(`Update failed (${res.status})`);
            window.location.href = '/pagibig-ranges';
        } catch (err) {
            console.error(err);
            window.alert('Unable to update range.');
        } finally {
            setSaving(false);
        }
    };

    return (
        <div className="page-content">
            <h1>{pageTitle}</h1>
            <div className="form-card card">
                <div className="card-body">
                    <form action={id ? `/pagibig-ranges/${id}` : '#'} method="POST" onSubmit={onSubmit}>
                        <input type="hidden" name="_token" value={csrfToken} />
                        <input type="hidden" name="_method" value="PUT" />
                        <div className="row g-3">
                            <div className="col-md-6">
                                <label htmlFor="salary_min" className="form-label">Salary Min <span className="text-danger">*</span></label>
                                <input type="number" step="0.01" name="salary_min" id="salary_min" className="form-control" value={form.salary_min} onChange={onChange} required disabled={loading} />
                            </div>
                            <div className="col-md-6">
                                <label htmlFor="salary_max" className="form-label">Salary Max <span className="text-danger">*</span></label>
                                <input type="number" step="0.01" name="salary_max" id="salary_max" className="form-control" value={form.salary_max} onChange={onChange} required disabled={loading} />
                            </div>
                            <div className="col-md-6">
                                <label htmlFor="employee_contribution" className="form-label">Employee Contribution <span className="text-danger">*</span></label>
                                <input type="number" step="0.01" name="employee_contribution" id="employee_contribution" className="form-control" value={form.employee_contribution} onChange={onChange} required disabled={loading} />
                            </div>
                            <div className="col-md-6">
                                <label htmlFor="employer_contribution" className="form-label">Employer Contribution <span className="text-danger">*</span></label>
                                <input type="number" step="0.01" name="employer_contribution" id="employer_contribution" className="form-control" value={form.employer_contribution} onChange={onChange} required disabled={loading} />
                            </div>
                            <div className="col-md-6">
                                <label htmlFor="total_contribution" className="form-label">Total Contribution <span className="text-danger">*</span></label>
                                <input type="number" step="0.01" name="total_contribution" id="total_contribution" className="form-control" value={form.total_contribution} onChange={onChange} required disabled={loading} />
                            </div>
                            <div className="col-md-6">
                                <label htmlFor="sort_order" className="form-label">Sort Order</label>
                                <input type="number" name="sort_order" id="sort_order" className="form-control" value={form.sort_order} onChange={onChange} disabled={loading} />
                            </div>
                            <div className="col-12">
                                <div className="form-check">
                                    <input type="checkbox" name="is_active" id="is_active" className="form-check-input" checked={form.is_active} onChange={onChange} disabled={loading} />
                                    <label htmlFor="is_active" className="form-check-label">Active</label>
                                </div>
                            </div>
                        </div>
                        <div className="mt-3">
                            <button type="submit" className="btn btn-primary" disabled={saving || loading}>{saving ? 'Saving...' : 'Update Range'}</button>
                            <a href="/pagibig-ranges" className="btn btn-outline-secondary ms-2">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    );
}
