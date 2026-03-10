import React, { useEffect, useMemo, useState } from 'react';

function normalizeName(name) {
    return String(name || '').replaceAll('-', ' ').replaceAll('_', ' ').replace(/\b\w/g, (c) => c.toUpperCase());
}

export default function RootPermissionsIndex() {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [permissions, setPermissions] = useState([]);
    const [search, setSearch] = useState('');
    const [loading, setLoading] = useState(false);
    const [saving, setSaving] = useState(false);

    // This state mirrors the Blade modal script that toggles add/edit with one form.
    const [editor, setEditor] = useState({ mode: 'create', id: null, name: '' });

    useEffect(() => {
        document.title = 'Permissions';
    }, []);

    useEffect(() => {
        const controller = new AbortController();
        async function loadPermissions() {
            setLoading(true);
            try {
                const res = await fetch('/api/permissions?limit=3000', { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } });
                if (!res.ok) throw new Error(`Permission load failed (${res.status})`);
                const payload = await res.json();
                setPermissions(Array.isArray(payload?.data) ? payload.data : []);
            } catch (err) {
                if (err.name !== 'AbortError') console.error(err);
            } finally {
                setLoading(false);
            }
        }
        loadPermissions();
        return () => controller.abort();
    }, []);

    const filtered = useMemo(() => {
        const query = search.trim().toLowerCase();
        if (!query) return permissions;
        return permissions.filter((perm) => {
            const haystack = [perm.name, normalizeName(perm.name), perm.guard_name].filter(Boolean).join(' ').toLowerCase();
            return haystack.includes(query);
        });
    }, [permissions, search]);

    const openCreate = () => setEditor({ mode: 'create', id: null, name: '' });
    const openEdit = (perm) => setEditor({ mode: 'edit', id: perm.id, name: perm.name || '' });

    const onSubmit = async (e) => {
        e.preventDefault();
        if (saving) return;
        setSaving(true);

        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('name', editor.name || '');

        let url = '/permissions';
        if (editor.mode === 'edit' && editor.id) {
            url = `/permissions/${editor.id}`;
            payload.append('_method', 'PUT');
        }

        try {
            const res = await fetch(url, { method: 'POST', body: payload, credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            if (!res.ok) throw new Error(`Save failed (${res.status})`);
            window.location.href = '/permissions';
        } catch (err) {
            console.error(err);
            window.alert('Unable to save permission.');
            setSaving(false);
        }
    };

    const onDelete = async (perm) => {
        if (!perm?.id) return;
        if (!window.confirm(`Delete permission "${perm.name}"?`)) return;

        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('_method', 'DELETE');

        try {
            const res = await fetch(`/permissions/${perm.id}`, { method: 'POST', body: payload, credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            if (!res.ok) throw new Error(`Delete failed (${res.status})`);
            setPermissions((prev) => prev.filter((p) => p.id !== perm.id));
        } catch (err) {
            console.error(err);
            window.alert('Unable to delete permission.');
        }
    };

    return (
        <div className="page-content">
            <h1>Permissions</h1>
            <div className="page-toolbar d-flex justify-content-between gap-2 align-items-center flex-wrap">
                <div className="d-flex gap-2 align-items-center">
                    <input type="text" className="form-control" style={{ maxWidth: '280px' }} placeholder="Search permissions..." value={search} onChange={(e) => setSearch(e.target.value)} />
                </div>
                <button type="button" className="btn btn-primary" onClick={openCreate}><i className="bi bi-plus-lg me-1"></i>Add Permission</button>
            </div>

            <div className="row g-3">
                <div className="col-lg-7">
                    <div className="page-card">
                        <div className="table-responsive">
                            <table className="table">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Display Name</th>
                                        <th>Guard</th>
                                        <th className="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {loading ? <tr><td colSpan="4" className="text-center py-4 text-muted">Loading permissions...</td></tr> : null}
                                    {!loading && filtered.length === 0 ? <tr><td colSpan="4" className="text-center py-4 text-muted">No permissions found.</td></tr> : null}
                                    {!loading ? filtered.map((perm) => (
                                        <tr key={perm.id}>
                                            <td>{perm.name}</td>
                                            <td>{normalizeName(perm.name)}</td>
                                            <td>{perm.guard_name || 'web'}</td>
                                            <td className="text-end">
                                                <button type="button" className="btn btn-sm btn-outline-secondary btn-action" onClick={() => openEdit(perm)}><i className="bi bi-pencil"></i></button>
                                                <button type="button" className="btn btn-sm btn-outline-danger btn-action" onClick={() => onDelete(perm)}><i className="bi bi-trash"></i></button>
                                            </td>
                                        </tr>
                                    )) : null}
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div className="col-lg-5">
                    <div className="page-card">
                        <h5 className="mb-3">{editor.mode === 'edit' ? 'Edit Permission' : 'Add Permission'}</h5>
                        <form onSubmit={onSubmit}>
                            <div className="mb-3">
                                <label className="form-label">Permission Name <span className="text-danger">*</span></label>
                                <input type="text" className="form-control" required value={editor.name} onChange={(e) => setEditor((p) => ({ ...p, name: e.target.value }))} placeholder="e.g. employees.create" />
                            </div>
                            <div>
                                <button type="submit" className="btn btn-primary" disabled={saving}>{saving ? 'Saving...' : (editor.mode === 'edit' ? 'Update' : 'Save')}</button>
                                {editor.mode === 'edit' ? <button type="button" className="btn btn-outline-secondary ms-2" onClick={openCreate}>Cancel</button> : null}
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    );
}
