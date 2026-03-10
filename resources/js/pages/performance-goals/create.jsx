import React, { useEffect, useMemo, useState } from 'react';

function valueDate(raw) {
    if (!raw) return '';
    if (/^\d{4}-\d{2}-\d{2}$/.test(raw)) return raw;
    const d = new Date(raw);
    if (Number.isNaN(d.getTime())) return '';
    const m = `${d.getMonth() + 1}`.padStart(2, '0');
    const day = `${d.getDate()}`.padStart(2, '0');
    return `${d.getFullYear()}-${m}-${day}`;
}

export default function RootPerformanceGoalsCreate() {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [employees, setEmployees] = useState([]);
    const [loadingEmployees, setLoadingEmployees] = useState(true);
    const [saving, setSaving] = useState(false);
    const [form, setForm] = useState({
        employee_id: '',
        title: '',
        description: '',
        target_date: '',
        weight: '',
        status: 'Pending',
    });

    useEffect(() => {
        document.title = 'Add Performance Goal';
    }, []);

    useEffect(() => {
        const controller = new AbortController();
        async function loadEmployees() {
            try {
                const res = await fetch('/api/employees?limit=5000', {
                    method: 'GET',
                    credentials: 'same-origin',
                    signal: controller.signal,
                    headers: { Accept: 'application/json' },
                });
                if (!res.ok) throw new Error(`Load failed (${res.status})`);
                const payload = await res.json();
                setEmployees(Array.isArray(payload?.data) ? payload.data : []);
            } catch (err) {
                if (err.name !== 'AbortError') {
                    console.error(err);
                    window.alert('Unable to load employees.');
                }
            } finally {
                setLoadingEmployees(false);
            }
        }
        loadEmployees();
        return () => controller.abort();
    }, []);

    const employeeOptions = useMemo(() => {
        return [...employees].sort((a, b) => {
            const av = String(a?.full_name || '').toLowerCase();
            const bv = String(b?.full_name || '').toLowerCase();
            return av.localeCompare(bv);
        });
    }, [employees]);

    const submit = async (e) => {
        e.preventDefault();
        if (saving) return;
        setSaving(true);

        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('employee_id', form.employee_id);
        payload.append('title', form.title);
        payload.append('description', form.description);
        payload.append('target_date', valueDate(form.target_date));
        payload.append('weight', form.weight);
        payload.append('status', form.status);

        try {
            const res = await fetch('/performance-goals', {
                method: 'POST',
                body: payload,
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!res.ok) throw new Error(`Create failed (${res.status})`);
            window.location.href = '/performance-goals';
        } catch (err) {
            console.error(err);
            window.alert('Unable to create performance goal.');
            setSaving(false);
        }
    };

    return (
        <div className="page-content">
            <h1>Add Performance Goal</h1>
            <div className="form-card card">
                <div className="card-body">
                    <form onSubmit={submit}>
                        <div className="mb-3">
                            <label htmlFor="employee_id" className="form-label">Employee <span className="text-danger">*</span></label>
                            <select id="employee_id" className="form-select" value={form.employee_id} onChange={(e) => setForm((p) => ({ ...p, employee_id: e.target.value }))} required disabled={loadingEmployees}>
                                <option value="">- Select -</option>
                                {employeeOptions.map((emp) => (
                                    <option key={emp.id} value={emp.id}>{emp.full_name || [emp.first_name, emp.middle_name, emp.last_name].filter(Boolean).join(' ')}</option>
                                ))}
                            </select>
                        </div>
                        <div className="mb-3">
                            <label htmlFor="title" className="form-label">Title <span className="text-danger">*</span></label>
                            <input id="title" type="text" className="form-control" value={form.title} onChange={(e) => setForm((p) => ({ ...p, title: e.target.value }))} required />
                        </div>
                        <div className="mb-3">
                            <label htmlFor="description" className="form-label">Description</label>
                            <textarea id="description" className="form-control" rows="3" value={form.description} onChange={(e) => setForm((p) => ({ ...p, description: e.target.value }))}></textarea>
                        </div>
                        <div className="row">
                            <div className="col-md-6 mb-3">
                                <label htmlFor="target_date" className="form-label">Target Date</label>
                                <input id="target_date" type="date" className="form-control" value={form.target_date} onChange={(e) => setForm((p) => ({ ...p, target_date: e.target.value }))} />
                            </div>
                            <div className="col-md-6 mb-3">
                                <label htmlFor="weight" className="form-label">Weight (%)</label>
                                <input id="weight" type="number" step="0.01" min="0" max="100" className="form-control" value={form.weight} onChange={(e) => setForm((p) => ({ ...p, weight: e.target.value }))} />
                            </div>
                        </div>
                        <div className="mb-3">
                            <label htmlFor="status" className="form-label">Status</label>
                            <select id="status" className="form-select" value={form.status} onChange={(e) => setForm((p) => ({ ...p, status: e.target.value }))}>
                                <option value="Pending">Pending</option>
                                <option value="In Progress">In Progress</option>
                                <option value="Completed">Completed</option>
                                <option value="Cancelled">Cancelled</option>
                            </select>
                        </div>
                        <div>
                            <button type="submit" className="btn btn-primary" disabled={saving}>{saving ? 'Saving...' : 'Save Goal'}</button>
                            <a href="/performance-goals" className="btn btn-outline-secondary ms-2">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    );
}
