import React, { useEffect, useMemo, useState } from 'react';

export default function RootUsersCreate() {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [roles, setRoles] = useState([]);
    const [employees, setEmployees] = useState([]);
    const [saving, setSaving] = useState(false);
    const [form, setForm] = useState({ username: '', email: '', name: '', full_name: '', password: '', password_confirmation: '', employee_id: '', status: true });
    const [selectedRoles, setSelectedRoles] = useState([]);

    useEffect(() => { document.title = 'Add User'; }, []);

    useEffect(() => {
        const controller = new AbortController();
        async function loadOptions() {
            try {
                const [rolesRes, empRes] = await Promise.all([
                    fetch('/api/roles?limit=1000', { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } }),
                    fetch('/api/employees?limit=5000', { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } }),
                ]);
                if (rolesRes.ok) {
                    const rp = await rolesRes.json();
                    setRoles(Array.isArray(rp?.data) ? rp.data : []);
                }
                if (empRes.ok) {
                    const ep = await empRes.json();
                    const rows = Array.isArray(ep?.data) ? ep.data : [];
                    setEmployees(rows.filter((e) => !e.user_id));
                }
            } catch (err) {
                if (err.name !== 'AbortError') console.error(err);
            }
        }
        loadOptions();
        return () => controller.abort();
    }, []);

    const employeeLabel = (emp) => `${emp.employee_id || emp.id} - ${emp.full_name || [emp.first_name, emp.middle_name, emp.last_name].filter(Boolean).join(' ')}`;

    const sortedRoles = useMemo(() => [...roles].sort((a, b) => String(a.name).localeCompare(String(b.name))), [roles]);

    const onSubmit = async (e) => {
        e.preventDefault();
        setSaving(true);
        const payload = new FormData();
        payload.append('_token', csrfToken);
        Object.entries(form).forEach(([k, v]) => {
            if (k === 'status') payload.append(k, v ? '1' : '');
            else payload.append(k, v || '');
        });
        selectedRoles.forEach((r) => payload.append('roles[]', r));

        try {
            const res = await fetch('/api/users', { method: 'POST', body: payload, credentials: 'same-origin', headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
            if (!res.ok) throw new Error(`Save failed (${res.status})`);
            window.location.href = '/users';
        } catch (err) {
            console.error(err);
            window.alert('Unable to save user.');
            setSaving(false);
        }
    };

    return (
        <div className="page-content"><h1>Add User</h1><div className="form-card card"><div className="card-body">
            <form onSubmit={onSubmit}>
                <div className="row g-3">
                    <div className="col-md-6"><label className="form-label">Username <span className="text-danger">*</span></label><input type="text" required className="form-control" value={form.username} onChange={(e) => setForm((p) => ({ ...p, username: e.target.value }))} /></div>
                    <div className="col-md-6"><label className="form-label">Email</label><input type="email" className="form-control" value={form.email} onChange={(e) => setForm((p) => ({ ...p, email: e.target.value }))} /></div>
                    <div className="col-md-6"><label className="form-label">Name <span className="text-danger">*</span></label><input type="text" required className="form-control" value={form.name} onChange={(e) => setForm((p) => ({ ...p, name: e.target.value }))} /></div>
                    <div className="col-md-6"><label className="form-label">Full Name</label><input type="text" className="form-control" value={form.full_name} onChange={(e) => setForm((p) => ({ ...p, full_name: e.target.value }))} /></div>
                    <div className="col-md-6"><label className="form-label">Password <span className="text-danger">*</span></label><input type="password" minLength="6" required className="form-control" value={form.password} onChange={(e) => setForm((p) => ({ ...p, password: e.target.value }))} /></div>
                    <div className="col-md-6"><label className="form-label">Confirm Password</label><input type="password" minLength="6" required className="form-control" value={form.password_confirmation} onChange={(e) => setForm((p) => ({ ...p, password_confirmation: e.target.value }))} /></div>
                    <div className="col-md-6"><label className="form-label">Roles</label><select multiple size="4" className="form-select" value={selectedRoles} onChange={(e) => setSelectedRoles(Array.from(e.target.selectedOptions).map((o) => o.value))}>{sortedRoles.map((role) => <option key={role.id || role.name} value={role.name}>{role.name.charAt(0).toUpperCase() + role.name.slice(1)}</option>)}</select><small className="text-muted">Hold Ctrl/Cmd to select multiple.</small></div>
                    <div className="col-md-6"><label className="form-label">Link to Employee</label><select className="form-select" value={form.employee_id} onChange={(e) => setForm((p) => ({ ...p, employee_id: e.target.value }))}><option value="">- None -</option>{employees.map((emp) => <option key={emp.id} value={emp.id}>{employeeLabel(emp)}</option>)}</select></div>
                    <div className="col-12"><div className="form-check"><input id="status" type="checkbox" className="form-check-input" checked={form.status} onChange={(e) => setForm((p) => ({ ...p, status: e.target.checked }))} /><label htmlFor="status" className="form-check-label">Active</label></div></div>
                </div>
                <div className="mt-3"><button type="submit" className="btn btn-primary" disabled={saving}>{saving ? 'Saving...' : 'Save User'}</button><a href="/users" className="btn btn-outline-secondary ms-2">Cancel</a></div>
            </form>
        </div></div></div>
    );
}
