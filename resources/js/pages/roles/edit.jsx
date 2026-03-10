import React, { useEffect, useState } from 'react';

function getIdFromPath() {
    const m = window.location.pathname.match(/\/roles\/([^/]+)\/edit\/?$/);
    return m ? m[1] : '';
}

function groupPermissions(perms) {
    const groups = {};
    perms.forEach((perm) => {
        const [module] = String(perm.name || '').split('.');
        const key = module || 'other';
        if (!groups[key]) groups[key] = [];
        groups[key].push(perm);
    });
    return Object.entries(groups).sort(([a], [b]) => a.localeCompare(b));
}

export default function RootRolesEdit() {
    const id = getIdFromPath();
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [permissions, setPermissions] = useState([]);
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [form, setForm] = useState({ name: '', guard_name: 'web' });
    const [selected, setSelected] = useState({});

    useEffect(() => {
        document.title = 'Edit Role';
    }, []);

    useEffect(() => {
        const controller = new AbortController();
        async function loadAll() {
            if (!id) {
                setLoading(false);
                return;
            }
            try {
                const [roleRes, permRes] = await Promise.all([
                    fetch(`/api/roles/${id}`, { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } }),
                    fetch('/api/permissions?limit=5000', { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } }),
                ]);

                if (!roleRes.ok || !permRes.ok) throw new Error('Unable to load role/permissions');
                const role = await roleRes.json();
                const permPayload = await permRes.json();
                const permRows = Array.isArray(permPayload?.data) ? permPayload.data : [];

                setForm({ name: role?.name || '', guard_name: role?.guard_name || 'web' });
                setPermissions(permRows);

                const active = {};
                (role?.permissions || []).forEach((p) => { active[p.id] = true; });
                setSelected(active);
            } catch (err) {
                if (err.name !== 'AbortError') {
                    console.error(err);
                    window.alert('Unable to load role.');
                }
            } finally {
                setLoading(false);
            }
        }
        loadAll();
        return () => controller.abort();
    }, [id]);

    const grouped = groupPermissions(permissions);

    const onSubmit = async (e) => {
        e.preventDefault();
        if (!id || saving) return;
        setSaving(true);

        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('_method', 'PUT');
        payload.append('name', form.name || '');
        payload.append('guard_name', form.guard_name || 'web');
        permissions.forEach((p) => {
            if (selected[p.id]) payload.append('permissions[]', String(p.id));
        });

        try {
            const res = await fetch(`/roles/${id}`, { method: 'POST', body: payload, credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            if (!res.ok) throw new Error(`Update failed (${res.status})`);
            window.location.href = '/roles';
        } catch (err) {
            console.error(err);
            window.alert('Unable to update role.');
            setSaving(false);
        }
    };

    return (
        <div className="page-content">
            <h1>Edit Role</h1>
            <div className="form-card card">
                <div className="card-body">
                    {loading ? <p className="text-muted mb-0">Loading role...</p> : (
                        <form onSubmit={onSubmit}>
                            <div className="row g-3 mb-3">
                                <div className="col-md-6"><label className="form-label">Role Name <span className="text-danger">*</span></label><input type="text" required className="form-control" value={form.name} onChange={(e) => setForm((p) => ({ ...p, name: e.target.value }))} /></div>
                                <div className="col-md-6"><label className="form-label">Guard</label><input type="text" className="form-control" value={form.guard_name} onChange={(e) => setForm((p) => ({ ...p, guard_name: e.target.value }))} /></div>
                            </div>
                            <div className="permission-groups mb-3">
                                {grouped.map(([module, perms]) => (
                                    <div className="mb-3" key={module}>
                                        <h6 className="mb-2 text-uppercase">{module}</h6>
                                        <div className="row">
                                            {perms.map((perm) => (
                                                <div className="col-md-4 mb-2" key={perm.id}>
                                                    <div className="form-check">
                                                        <input id={`perm-${perm.id}`} type="checkbox" className="form-check-input" checked={Boolean(selected[perm.id])} onChange={(e) => setSelected((p) => ({ ...p, [perm.id]: e.target.checked }))} />
                                                        <label htmlFor={`perm-${perm.id}`} className="form-check-label">{perm.name}</label>
                                                    </div>
                                                </div>
                                            ))}
                                        </div>
                                    </div>
                                ))}
                            </div>
                            <div><button type="submit" className="btn btn-primary" disabled={saving}>{saving ? 'Saving...' : 'Update Role'}</button><a href="/roles" className="btn btn-outline-secondary ms-2">Cancel</a></div>
                        </form>
                    )}
                </div>
            </div>
        </div>
    );
}
