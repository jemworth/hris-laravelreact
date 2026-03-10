import React, { useEffect, useState } from 'react';

export default function RootPagibigRangesCreate() {
    const pageTitle = 'Add Pag-IBIG Range';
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
        payload.append('salary_min', form.salary_min || '');
        payload.append('salary_max', form.salary_max || '');
        payload.append('employee_contribution', form.employee_contribution || '');
        payload.append('employer_contribution', form.employer_contribution || '');
        payload.append('total_contribution', form.total_contribution || '');
        payload.append('sort_order', form.sort_order || '');
        if (form.is_active) payload.append('is_active', '1');

        try {
            const res = await fetch('/pagibig-ranges', {
                method: 'POST',
                body: payload,
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!res.ok) throw new Error(`Create failed (${res.status})`);
            window.location.href = '/pagibig-ranges';
        } catch (err) {
            console.error(err);
            window.alert('Unable to save range.');
        } finally {
            setSaving(false);
        }
    };

    return (
        <div className="page-content">
            <h1>{pageTitle}</h1>
            <div className="form-card card">
                <div className="card-body">
                    <form action="/pagibig-ranges" method="POST" onSubmit={onSubmit}>
                        <input type="hidden" name="_token" value={csrfToken} />
                        <div className="row g-3">
                            <div className="col-md-6">
                                <label htmlFor="salary_min" className="form-label">Salary Min <span className="text-danger">*</span></label>
                                <input type="number" step="0.01" name="salary_min" id="salary_min" className="form-control" value={form.salary_min} onChange={onChange} required />
                            </div>
                            <div className="col-md-6">
                                <label htmlFor="salary_max" className="form-label">Salary Max <span className="text-danger">*</span></label>
                                <input type="number" step="0.01" name="salary_max" id="salary_max" className="form-control" value={form.salary_max} onChange={onChange} required />
                            </div>
                            <div className="col-md-6">
                                <label htmlFor="employee_contribution" className="form-label">Employee Contribution <span className="text-danger">*</span></label>
                                <input type="number" step="0.01" name="employee_contribution" id="employee_contribution" className="form-control" value={form.employee_contribution} onChange={onChange} required />
                            </div>
                            <div className="col-md-6">
                                <label htmlFor="employer_contribution" className="form-label">Employer Contribution <span className="text-danger">*</span></label>
                                <input type="number" step="0.01" name="employer_contribution" id="employer_contribution" className="form-control" value={form.employer_contribution} onChange={onChange} required />
                            </div>
                            <div className="col-md-6">
                                <label htmlFor="total_contribution" className="form-label">Total Contribution <span className="text-danger">*</span></label>
                                <input type="number" step="0.01" name="total_contribution" id="total_contribution" className="form-control" value={form.total_contribution} onChange={onChange} required />
                            </div>
                            <div className="col-md-6">
                                <label htmlFor="sort_order" className="form-label">Sort Order</label>
                                <input type="number" name="sort_order" id="sort_order" className="form-control" value={form.sort_order} onChange={onChange} />
                            </div>
                            <div className="col-12">
                                <div className="form-check">
                                    <input type="checkbox" name="is_active" id="is_active" className="form-check-input" checked={form.is_active} onChange={onChange} />
                                    <label htmlFor="is_active" className="form-check-label">Active</label>
                                </div>
                            </div>
                        </div>
                        <div className="mt-3">
                            <button type="submit" className="btn btn-primary" disabled={saving}>{saving ? 'Saving...' : 'Save Range'}</button>
                            <a href="/pagibig-ranges" className="btn btn-outline-secondary ms-2">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    );
}
