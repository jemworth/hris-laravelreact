import React, { useEffect, useMemo, useState } from 'react';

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

export default function RootRolesIndex() {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [roles, setRoles] = useState([]);
    const [permissions, setPermissions] = useState([]);
    const [matrix, setMatrix] = useState({});
    const [savingMatrix, setSavingMatrix] = useState(false);
    const [loading, setLoading] = useState(false);

    useEffect(() => {
        document.title = 'Roles & Permissions';
    }, []);

    useEffect(() => {
        const controller = new AbortController();
        async function loadAll() {
            setLoading(true);
            try {
                const [rolesRes, permsRes] = await Promise.all([
                    fetch('/api/roles?limit=1000', { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } }),
                    fetch('/api/permissions?limit=5000', { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } }),
                ]);

                if (!rolesRes.ok || !permsRes.ok) throw new Error('Unable to load roles/permissions');

                const rolesPayload = await rolesRes.json();
                const permsPayload = await permsRes.json();
                const roleRows = Array.isArray(rolesPayload?.data) ? rolesPayload.data : [];
                const permRows = Array.isArray(permsPayload?.data) ? permsPayload.data : [];

                setRoles(roleRows);
                setPermissions(permRows);

                const startMatrix = {};
                roleRows.forEach((role) => {
                    const has = new Set((role?.permissions || []).map((p) => p.id));
                    startMatrix[role.id] = {};
                    permRows.forEach((perm) => {
                        startMatrix[role.id][perm.id] = has.has(perm.id);
                    });
                });
                setMatrix(startMatrix);
            } catch (err) {
                if (err.name !== 'AbortError') console.error(err);
            } finally {
                setLoading(false);
            }
        }
        loadAll();
        return () => controller.abort();
    }, []);

    const groupedPermissions = useMemo(() => groupPermissions(permissions), [permissions]);

    const togglePermission = (roleId, permissionId, checked) => {
        setMatrix((prev) => ({
            ...prev,
            [roleId]: { ...(prev[roleId] || {}), [permissionId]: checked },
        }));
    };

    const onSaveMatrix = async () => {
        if (savingMatrix) return;
        setSavingMatrix(true);

        const payload = new FormData();
        payload.append('_token', csrfToken);

        roles.forEach((role) => {
            permissions.forEach((perm) => {
                if (matrix?.[role.id]?.[perm.id]) payload.append(`roles[${role.id}][]`, String(perm.id));
            });
        });

        try {
            const res = await fetch('/roles/sync-permissions', { method: 'POST', body: payload, credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            if (!res.ok) throw new Error(`Sync failed (${res.status})`);
            window.alert('Permissions matrix saved.');
        } catch (err) {
            console.error(err);
            window.alert('Unable to save role permissions.');
        } finally {
            setSavingMatrix(false);
        }
    };

    const onDeleteRole = async (role) => {
        if (!role?.id) return;
        if (!window.confirm(`Delete role "${role.name}"?`)) return;

        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('_method', 'DELETE');

        try {
            const res = await fetch(`/roles/${role.id}`, { method: 'POST', body: payload, credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            if (!res.ok) throw new Error(`Delete failed (${res.status})`);
            setRoles((prev) => prev.filter((r) => r.id !== role.id));
        } catch (err) {
            console.error(err);
            window.alert('Unable to delete role. Protected roles cannot be removed.');
        }
    };

    return (
        <div className="page-content">
            <h1>Roles & Permissions</h1>
            <div className="page-toolbar d-flex justify-content-end">
                <a href="/roles/create" className="btn btn-primary"><i className="bi bi-plus-lg me-1"></i>Add Role</a>
            </div>

            <div className="page-card mb-3">
                <h5 className="mb-3">Roles</h5>
                <div className="table-responsive">
                    <table className="table">
                        <thead><tr><th>Name</th><th>Guard</th><th className="text-end">Actions</th></tr></thead>
                        <tbody>
                            {loading ? <tr><td colSpan="3" className="text-center py-4 text-muted">Loading roles...</td></tr> : null}
                            {!loading && roles.length === 0 ? <tr><td colSpan="3" className="text-center py-4 text-muted">No roles found.</td></tr> : null}
                            {!loading ? roles.map((role) => (
                                <tr key={role.id}>
                                    <td>{role.name}</td>
                                    <td>{role.guard_name || 'web'}</td>
                                    <td className="text-end">
                                        <a href={`/roles/${role.id}/edit`} className="btn btn-sm btn-outline-secondary btn-action"><i className="bi bi-pencil"></i></a>
                                        <button type="button" className="btn btn-sm btn-outline-danger btn-action" onClick={() => onDeleteRole(role)}><i className="bi bi-trash"></i></button>
                                    </td>
                                </tr>
                            )) : null}
                        </tbody>
                    </table>
                </div>
            </div>

            <div className="page-card">
                <div className="d-flex justify-content-between align-items-center mb-3">
                    <h5 className="mb-0">Permission Matrix</h5>
                    <button type="button" className="btn btn-primary" onClick={onSaveMatrix} disabled={savingMatrix || roles.length === 0}>{savingMatrix ? 'Saving...' : 'Save Matrix'}</button>
                </div>
                <div className="table-responsive">
                    <table className="table table-bordered align-middle">
                        <thead>
                            <tr>
                                <th style={{ minWidth: '220px' }}>Permission</th>
                                {roles.map((role) => <th key={role.id} className="text-center">{role.name}</th>)}
                            </tr>
                        </thead>
                        <tbody>
                            {groupedPermissions.map(([module, perms]) => (
                                <React.Fragment key={module}>
                                    <tr className="table-light"><td colSpan={roles.length + 1}><strong>{module.toUpperCase()}</strong></td></tr>
                                    {perms.map((perm) => (
                                        <tr key={perm.id}>
                                            <td>{perm.name}</td>
                                            {roles.map((role) => (
                                                <td key={`${role.id}-${perm.id}`} className="text-center">
                                                    <input type="checkbox" checked={Boolean(matrix?.[role.id]?.[perm.id])} onChange={(e) => togglePermission(role.id, perm.id, e.target.checked)} />
                                                </td>
                                            ))}
                                        </tr>
                                    ))}
                                </React.Fragment>
                            ))}
                            {!loading && permissions.length === 0 ? <tr><td colSpan={roles.length + 1} className="text-center py-4 text-muted">No permissions found.</td></tr> : null}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    );
}
