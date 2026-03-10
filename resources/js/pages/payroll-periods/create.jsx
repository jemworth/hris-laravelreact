import React, { useEffect, useState } from 'react';

function todayIso() {
    const d = new Date();
    const m = `${d.getMonth() + 1}`.padStart(2, '0');
    const day = `${d.getDate()}`.padStart(2, '0');
    return `${d.getFullYear()}-${m}-${day}`;
}

export default function RootPayrollPeriodsCreate() {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [loading, setLoading] = useState(false);
    const [form, setForm] = useState({
        name: '',
        period_start: todayIso(),
        period_end: todayIso(),
        pay_date: todayIso(),
        status: 'draft',
    });

    useEffect(() => {
        document.title = 'Create Payroll Period';
    }, []);

    const submit = async (e) => {
        e.preventDefault();
        if (loading) return;
        setLoading(true);

        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('name', form.name);
        payload.append('period_start', form.period_start);
        payload.append('period_end', form.period_end);
        payload.append('pay_date', form.pay_date);
        payload.append('status', form.status);

        try {
            const res = await fetch('/payroll-periods', {
                method: 'POST',
                body: payload,
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!res.ok) throw new Error(`Create failed (${res.status})`);
            window.location.href = '/payroll-periods';
        } catch (err) {
            console.error(err);
            window.alert('Unable to create payroll period.');
            setLoading(false);
        }
    };

    return (
        <div className="page-content">
            <h1>Create Payroll Period</h1>
            <div className="form-card card">
                <div className="card-body">
                    <form onSubmit={submit}>
                        <div className="mb-3">
                            <label className="form-label">Name</label>
                            <input type="text" className="form-control" value={form.name} onChange={(e) => setForm((p) => ({ ...p, name: e.target.value }))} required />
                        </div>
                        <div className="row">
                            <div className="col-md-4 mb-3">
                                <label className="form-label">Period Start</label>
                                <input type="date" className="form-control" value={form.period_start} onChange={(e) => setForm((p) => ({ ...p, period_start: e.target.value }))} required />
                            </div>
                            <div className="col-md-4 mb-3">
                                <label className="form-label">Period End</label>
                                <input type="date" className="form-control" value={form.period_end} onChange={(e) => setForm((p) => ({ ...p, period_end: e.target.value }))} required />
                            </div>
                            <div className="col-md-4 mb-3">
                                <label className="form-label">Pay Date</label>
                                <input type="date" className="form-control" value={form.pay_date} onChange={(e) => setForm((p) => ({ ...p, pay_date: e.target.value }))} required />
                            </div>
                        </div>
                        <div className="mb-3">
                            <label className="form-label">Status</label>
                            <select className="form-select" value={form.status} onChange={(e) => setForm((p) => ({ ...p, status: e.target.value }))}>
                                <option value="draft">Draft</option>
                                <option value="processed">Processed</option>
                            </select>
                        </div>
                        <div className="d-flex justify-content-end gap-2">
                            <a href="/payroll-periods" className="btn btn-outline-secondary">Cancel</a>
                            <button type="submit" className="btn btn-primary" disabled={loading}>{loading ? 'Saving...' : 'Create Payroll Period'}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    );
}
