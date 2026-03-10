import React, { useEffect, useState } from 'react';

function getIdFromPath() {
    const m = window.location.pathname.match(/\/positions\/([^/]+)\/edit\/?$/);
    return m ? m[1] : '';
}

export default function RootPositionsEdit() {
    const id = getIdFromPath();
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [departments, setDepartments] = useState([]);
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [form, setForm] = useState({ name: '', description: '', department_id: '', salary_grade: '', status: 'Active' });

    useEffect(() => {
        document.title = 'Edit Position';
    }, []);

    useEffect(() => {
        const controller = new AbortController();
        async function loadAll() {
            if (!id) {
                setLoading(false);
                return;
            }
            try {
                const [positionRes, departmentsRes] = await Promise.all([
                    fetch(`/api/positions/${id}`, { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } }),
                    fetch('/api/departments?limit=5000', { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } }),
                ]);

                if (!positionRes.ok) throw new Error(`Position load failed (${positionRes.status})`);
                const row = await positionRes.json();
                setForm({
                    name: row?.name || '',
                    description: row?.description || '',
                    department_id: row?.department_id != null ? String(row.department_id) : '',
                    salary_grade: row?.salary_grade || '',
                    status: row?.status || 'Active',
                });

                if (departmentsRes.ok) {
                    const depPayload = await departmentsRes.json();
                    setDepartments(Array.isArray(depPayload?.data) ? depPayload.data : []);
                }
            } catch (err) {
                if (err.name !== 'AbortError') {
                    console.error(err);
                    window.alert('Unable to load position.');
                }
            } finally {
                setLoading(false);
            }
        }
        loadAll();
        return () => controller.abort();
    }, [id]);

    const onSubmit = async (e) => {
        e.preventDefault();
        if (!id || saving) return;
        setSaving(true);

        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('_method', 'PUT');
        Object.entries(form).forEach(([k, v]) => payload.append(k, v || ''));

        try {
            const res = await fetch(`/positions/${id}`, { method: 'POST', body: payload, credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            if (!res.ok) throw new Error(`Update failed (${res.status})`);
            window.location.href = '/positions';
        } catch (err) {
            console.error(err);
            window.alert('Unable to update position.');
            setSaving(false);
        }
    };

    return (
        <div className="page-content">
            <h1>Edit Position</h1>
            <div className="form-card card">
                <div className="card-body">
                    {loading ? <p className="text-muted mb-0">Loading position...</p> : (
                        <form onSubmit={onSubmit}>
                            <div className="mb-3"><label className="form-label">Position Name <span className="text-danger">*</span></label><input type="text" className="form-control" required value={form.name} onChange={(e) => setForm((p) => ({ ...p, name: e.target.value }))} /></div>
                            <div className="mb-3"><label className="form-label">Description</label><textarea className="form-control" rows="3" value={form.description} onChange={(e) => setForm((p) => ({ ...p, description: e.target.value }))}></textarea></div>
                            <div className="row g-3">
                                <div className="col-md-6"><label className="form-label">Department <span className="text-danger">*</span></label><select className="form-select" required value={form.department_id} onChange={(e) => setForm((p) => ({ ...p, department_id: e.target.value }))}><option value="">- Select -</option>{departments.map((d) => <option key={d.id} value={d.id}>{d.name}</option>)}</select></div>
                                <div className="col-md-3"><label className="form-label">Salary Grade</label><input type="text" className="form-control" value={form.salary_grade} onChange={(e) => setForm((p) => ({ ...p, salary_grade: e.target.value }))} /></div>
                                <div className="col-md-3"><label className="form-label">Status</label><select className="form-select" value={form.status} onChange={(e) => setForm((p) => ({ ...p, status: e.target.value }))}><option value="Active">Active</option><option value="Inactive">Inactive</option></select></div>
                            </div>
                            <div className="mt-3"><button type="submit" className="btn btn-primary" disabled={saving}>{saving ? 'Saving...' : 'Update Position'}</button><a href="/positions" className="btn btn-outline-secondary ms-2">Cancel</a></div>
                        </form>
                    )}
                </div>
            </div>
        </div>
    );
}
