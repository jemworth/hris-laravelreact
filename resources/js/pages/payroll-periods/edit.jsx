import React, { useEffect, useState } from 'react';

function getIdFromPath() {
    const match = window.location.pathname.match(/\/payroll-periods\/([^/]+)\/edit\/?$/);
    return match ? match[1] : '';
}

function valueDate(raw) {
    if (!raw) return '';
    if (/^\d{4}-\d{2}-\d{2}$/.test(raw)) return raw;
    const d = new Date(raw);
    if (Number.isNaN(d.getTime())) return '';
    const m = `${d.getMonth() + 1}`.padStart(2, '0');
    const day = `${d.getDate()}`.padStart(2, '0');
    return `${d.getFullYear()}-${m}-${day}`;
}

export default function RootPayrollPeriodsEdit() {
    const id = getIdFromPath();
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [form, setForm] = useState({
        name: '',
        period_start: '',
        period_end: '',
        pay_date: '',
        status: 'draft',
    });

    useEffect(() => {
        document.title = 'Edit Payroll Period';
    }, []);

    useEffect(() => {
        const controller = new AbortController();

        async function loadRow() {
            if (!id) {
                setLoading(false);
                return;
            }
            try {
                const res = await fetch(`/api/payroll-periods/${id}`, {
                    method: 'GET',
                    credentials: 'same-origin',
                    signal: controller.signal,
                    headers: { Accept: 'application/json' },
                });
                if (!res.ok) throw new Error(`Load failed (${res.status})`);
                const row = await res.json();
                setForm({
                    name: row?.name || '',
                    period_start: valueDate(row?.period_start || row?.start_date),
                    period_end: valueDate(row?.period_end || row?.end_date),
                    pay_date: valueDate(row?.pay_date),
                    status: row?.status || 'draft',
                });
            } catch (err) {
                if (err.name !== 'AbortError') {
                    console.error(err);
                    window.alert('Unable to load payroll period.');
                }
            } finally {
                setLoading(false);
            }
        }

        loadRow();
        return () => controller.abort();
    }, [id]);

    const submit = async (e) => {
        e.preventDefault();
        if (!id || saving) return;
        setSaving(true);

        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('_method', 'PUT');
        payload.append('name', form.name);
        payload.append('period_start', form.period_start);
        payload.append('period_end', form.period_end);
        payload.append('pay_date', form.pay_date);
        payload.append('status', form.status);

        try {
            const res = await fetch(`/payroll-periods/${id}`, {
                method: 'POST',
                body: payload,
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!res.ok) throw new Error(`Update failed (${res.status})`);
            window.location.href = '/payroll-periods';
        } catch (err) {
            console.error(err);
            window.alert('Unable to update payroll period.');
            setSaving(false);
        }
    };

    return (
        <div className="page-content">
            <h1>Edit Payroll Period</h1>
            <div className="form-card card">
                <div className="card-body">
                    {loading ? <p className="text-muted mb-0">Loading payroll period...</p> : (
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
                                <button type="submit" className="btn btn-primary" disabled={saving}>{saving ? 'Saving...' : 'Update Payroll Period'}</button>
                            </div>
                        </form>
                    )}
                </div>
            </div>
        </div>
    );
}
