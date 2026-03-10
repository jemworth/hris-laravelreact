import React, { useEffect, useMemo, useState } from 'react';

function getIdFromPath() {
    const m = window.location.pathname.match(/\/users\/([^/]+)\/edit\/?$/);
    return m ? m[1] : '';
}

export default function RootUsersEdit() {
    const id = getIdFromPath();
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [roles, setRoles] = useState([]);
    const [employees, setEmployees] = useState([]);
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [form, setForm] = useState({ username: '', email: '', name: '', full_name: '', password: '', password_confirmation: '', employee_id: '', status: true });
    const [selectedRoles, setSelectedRoles] = useState([]);

    useEffect(() => { document.title = 'Edit User'; }, []);

    useEffect(() => {
        const controller = new AbortController();
        async function loadAll() {
            if (!id) { setLoading(false); return; }
            try {
                const [userRes, rolesRes, empRes] = await Promise.all([
                    fetch(`/api/users/${id}`, { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } }),
                    fetch('/api/roles?limit=1000', { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } }),
                    fetch('/api/employees?limit=5000', { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } }),
                ]);

                if (!userRes.ok) throw new Error(`User load failed (${userRes.status})`);
                const user = await userRes.json();
                setForm({
                    username: user?.username || '',
                    email: user?.email || '',
                    name: user?.name || '',
                    full_name: user?.full_name || '',
                    password: '',
                    password_confirmation: '',
                    employee_id: user?.employee?.id ? String(user.employee.id) : '',
                    status: Boolean(user?.status),
                });
                setSelectedRoles(Array.isArray(user?.roles) ? user.roles.map((r) => r.name) : []);

                if (rolesRes.ok) {
                    const rp = await rolesRes.json();
                    setRoles(Array.isArray(rp?.data) ? rp.data : []);
                }
                if (empRes.ok) {
                    const ep = await empRes.json();
                    setEmployees(Array.isArray(ep?.data) ? ep.data : []);
                }
            } catch (err) {
                if (err.name !== 'AbortError') { console.error(err); window.alert('Unable to load user.'); }
            } finally { setLoading(false); }
        }
        loadAll();
        return () => controller.abort();
    }, [id]);

    const employeeLabel = (emp) => `${emp.employee_id || emp.id} - ${emp.full_name || [emp.first_name, emp.middle_name, emp.last_name].filter(Boolean).join(' ')}`;
    const sortedRoles = useMemo(() => [...roles].sort((a, b) => String(a.name).localeCompare(String(b.name))), [roles]);

    const onSubmit = async (e) => {
        e.preventDefault();
        if (!id) return;
        setSaving(true);
        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('_method', 'PUT');
        Object.entries(form).forEach(([k, v]) => {
            if (k === 'status') payload.append(k, v ? '1' : '');
            else if (k === 'password' || k === 'password_confirmation') payload.append(k, v || '');
            else payload.append(k, v || '');
        });
        selectedRoles.forEach((r) => payload.append('roles[]', r));

        try {
            const res = await fetch(`/api/users/${id}`, { method: 'POST', body: payload, credentials: 'same-origin', headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
            if (!res.ok) throw new Error(`Update failed (${res.status})`);
            window.location.href = '/users';
        } catch (err) {
            console.error(err);
            window.alert('Unable to update user.');
            setSaving(false);
        }
    };

    return (
        <div className="page-content"><h1>Edit User</h1><div className="form-card card"><div className="card-body">
            {loading ? <p className="text-muted mb-0">Loading user...</p> : (
                <form onSubmit={onSubmit}>
                    <div className="row g-3">
                        <div className="col-md-6"><label className="form-label">Username <span className="text-danger">*</span></label><input type="text" required className="form-control" value={form.username} onChange={(e) => setForm((p) => ({ ...p, username: e.target.value }))} /></div>
                        <div className="col-md-6"><label className="form-label">Email</label><input type="email" className="form-control" value={form.email} onChange={(e) => setForm((p) => ({ ...p, email: e.target.value }))} /></div>
                        <div className="col-md-6"><label className="form-label">Name <span className="text-danger">*</span></label><input type="text" required className="form-control" value={form.name} onChange={(e) => setForm((p) => ({ ...p, name: e.target.value }))} /></div>
                        <div className="col-md-6"><label className="form-label">Full Name</label><input type="text" className="form-control" value={form.full_name} onChange={(e) => setForm((p) => ({ ...p, full_name: e.target.value }))} /></div>
                        <div className="col-md-6"><label className="form-label">New Password</label><input type="password" minLength="6" className="form-control" value={form.password} onChange={(e) => setForm((p) => ({ ...p, password: e.target.value }))} /><small className="text-muted">Leave blank to keep current password.</small></div>
                        <div className="col-md-6"><label className="form-label">Confirm New Password</label><input type="password" minLength="6" className="form-control" value={form.password_confirmation} onChange={(e) => setForm((p) => ({ ...p, password_confirmation: e.target.value }))} /></div>
                        <div className="col-md-6"><label className="form-label">Roles</label><select multiple size="4" className="form-select" value={selectedRoles} onChange={(e) => setSelectedRoles(Array.from(e.target.selectedOptions).map((o) => o.value))}>{sortedRoles.map((role) => <option key={role.id || role.name} value={role.name}>{role.name.charAt(0).toUpperCase() + role.name.slice(1)}</option>)}</select><small className="text-muted">Hold Ctrl/Cmd to select multiple.</small></div>
                        <div className="col-md-6"><label className="form-label">Link to Employee</label><select className="form-select" value={form.employee_id} onChange={(e) => setForm((p) => ({ ...p, employee_id: e.target.value }))}><option value="">- None -</option>{employees.map((emp) => <option key={emp.id} value={emp.id}>{employeeLabel(emp)}{emp.user_id && String(emp.user_id) !== String(id) ? ' (linked)' : ''}</option>)}</select></div>
                        <div className="col-12"><div className="form-check"><input id="status" type="checkbox" className="form-check-input" checked={form.status} onChange={(e) => setForm((p) => ({ ...p, status: e.target.checked }))} /><label htmlFor="status" className="form-check-label">Active</label></div></div>
                    </div>
                    <div className="mt-3"><button type="submit" className="btn btn-primary" disabled={saving}>{saving ? 'Saving...' : 'Update User'}</button><a href="/users" className="btn btn-outline-secondary ms-2">Cancel</a></div>
                </form>
            )}
        </div></div></div>
    );
}
