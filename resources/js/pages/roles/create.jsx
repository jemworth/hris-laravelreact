import React, { useEffect, useState } from 'react';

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

export default function RootRolesCreate() {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [permissions, setPermissions] = useState([]);
    const [saving, setSaving] = useState(false);
    const [form, setForm] = useState({ name: '', guard_name: 'web' });
    const [selected, setSelected] = useState({});

    useEffect(() => {
        document.title = 'Add Role';
    }, []);

    useEffect(() => {
        const controller = new AbortController();
        async function loadPermissions() {
            try {
                const res = await fetch('/api/permissions?limit=5000', { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } });
                if (!res.ok) throw new Error(`Permission load failed (${res.status})`);
                const payload = await res.json();
                setPermissions(Array.isArray(payload?.data) ? payload.data : []);
            } catch (err) {
                if (err.name !== 'AbortError') console.error(err);
            }
        }
        loadPermissions();
        return () => controller.abort();
    }, []);

    const grouped = groupPermissions(permissions);

    const onSubmit = async (e) => {
        e.preventDefault();
        setSaving(true);

        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('name', form.name || '');
        payload.append('guard_name', form.guard_name || 'web');
        permissions.forEach((p) => {
            if (selected[p.id]) payload.append('permissions[]', String(p.id));
        });

        try {
            const res = await fetch('/roles', { method: 'POST', body: payload, credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            if (!res.ok) throw new Error(`Create failed (${res.status})`);
            window.location.href = '/roles';
        } catch (err) {
            console.error(err);
            window.alert('Unable to create role.');
            setSaving(false);
        }
    };

    return (
        <div className="page-content">
            <h1>Add Role</h1>
            <div className="form-card card">
                <div className="card-body">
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
                        <div><button type="submit" className="btn btn-primary" disabled={saving}>{saving ? 'Saving...' : 'Save Role'}</button><a href="/roles" className="btn btn-outline-secondary ms-2">Cancel</a></div>
                    </form>
                </div>
            </div>
        </div>
    );
}
