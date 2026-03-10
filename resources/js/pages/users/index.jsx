import React, { useEffect, useMemo, useState } from 'react';
import SearchInputPartial from '../../components/search-input';
import SortableThPartial from '../../components/sortable-th';

function getFilters() {
    const params = new URLSearchParams(window.location.search);
    return { search: params.get('search') || '', sortBy: params.get('sort_by') || 'username', sortOrder: params.get('sort_order') || 'asc' };
}

export default function RootUsersIndex() {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [rows, setRows] = useState([]);
    const [loading, setLoading] = useState(false);
    const [error, setError] = useState('');
    const [filters, setFilters] = useState(getFilters);

    useEffect(() => { document.title = 'Users'; }, []);

    useEffect(() => {
        const controller = new AbortController();
        async function loadRows() {
            setLoading(true);
            setError('');
            try {
                const res = await fetch('/api/users?limit=2000', { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } });
                if (!res.ok) throw new Error(`Load failed (${res.status})`);
                const payload = await res.json();
                setRows(Array.isArray(payload?.data) ? payload.data : []);
            } catch (err) {
                if (err.name !== 'AbortError') { console.error(err); setError('Unable to load users.'); }
            } finally { setLoading(false); }
        }
        loadRows();
        return () => controller.abort();
    }, []);

    const filtered = useMemo(() => {
        const q = filters.search.trim().toLowerCase();
        const sortBy = ['username', 'full_name', 'email'].includes(filters.sortBy) ? filters.sortBy : 'username';
        const sortOrder = filters.sortOrder === 'desc' ? 'desc' : 'asc';

        const data = rows.filter((u) => {
            if (!q) return true;
            const roleText = Array.isArray(u.roles) ? u.roles.map((r) => r.name).join(' ') : '';
            const haystack = [u.username, u.full_name, u.name, u.email, roleText].filter(Boolean).join(' ').toLowerCase();
            return haystack.includes(q);
        });

        data.sort((a, b) => {
            const av = String(a?.[sortBy] ?? '').toLowerCase();
            const bv = String(b?.[sortBy] ?? '').toLowerCase();
            if (av < bv) return sortOrder === 'asc' ? -1 : 1;
            if (av > bv) return sortOrder === 'asc' ? 1 : -1;
            return 0;
        });

        return data;
    }, [rows, filters]);

    const onApply = (e) => {
        e.preventDefault();
        applyUrl(filters);
    };

    const applyUrl = (next) => {
        const merged = { ...filters, ...next };
        const params = new URLSearchParams();
        if (merged.search) params.set('search', merged.search);
        params.set('sort_by', merged.sortBy);
        params.set('sort_order', merged.sortOrder);
        window.history.replaceState({}, '', `/users?${params.toString()}`);
        setFilters(merged);
    };

    const onSortChange = (column, order) => {
        applyUrl({ sortBy: column, sortOrder: order });
    };

    const onDelete = async (item) => {
        if (!item?.id) return;
        if (!window.confirm('Delete this user?')) return;
        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('_method', 'DELETE');
        try {
            const res = await fetch(`/api/users/${item.id}`, { method: 'POST', body: payload, credentials: 'same-origin', headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
            if (!res.ok) throw new Error(`Delete failed (${res.status})`);
            setRows((prev) => prev.filter((x) => x.id !== item.id));
        } catch (err) {
            console.error(err);
            window.alert('Unable to delete user.');
        }
    };

    return (
        <div className="page-content"><h1>Users</h1>
            <div className="page-toolbar">
                <form action="/users" method="GET" onSubmit={onApply} className="toolbar-filters d-flex gap-2 align-items-center flex-wrap">
                    <SearchInputPartial value={filters.search} onChange={(search) => setFilters((p) => ({ ...p, search }))} placeholder="Search users..." />
                    <select className="form-select" value={filters.sortBy} onChange={(e) => setFilters((p) => ({ ...p, sortBy: e.target.value }))}><option value="username">Username</option><option value="full_name">Full Name</option><option value="email">Email</option></select>
                    <select className="form-select" value={filters.sortOrder} onChange={(e) => setFilters((p) => ({ ...p, sortOrder: e.target.value }))}><option value="asc">Ascending</option><option value="desc">Descending</option></select>
                </form>
                <a href="/users/create" className="btn btn-primary"><i className="bi bi-plus-lg me-1"></i>Add User</a>
            </div>

            <div className="page-card"><div className="table-responsive"><table className="table">
                <thead><tr><SortableThPartial column="username" label="Username" currentSort={filters.sortBy} currentOrder={filters.sortOrder} onSortChange={onSortChange} /><SortableThPartial column="full_name" label="Full Name" currentSort={filters.sortBy} currentOrder={filters.sortOrder} onSortChange={onSortChange} /><SortableThPartial column="email" label="Email" currentSort={filters.sortBy} currentOrder={filters.sortOrder} onSortChange={onSortChange} /><th>Roles</th><th>Employee</th><th>Status</th><th className="text-end">Actions</th></tr></thead>
                <tbody>
                    {loading ? <tr><td colSpan="7" className="text-center py-4 text-muted">Loading users...</td></tr> : null}
                    {!loading && error ? <tr><td colSpan="7" className="text-center py-4 text-danger">{error}</td></tr> : null}
                    {!loading && !error && filtered.length === 0 ? <tr><td colSpan="7" className="text-center py-4 text-muted">No users found.</td></tr> : null}
                    {!loading && !error ? filtered.map((user) => (
                        <tr key={user.id}>
                            <td>{user.username || '-'}</td>
                            <td>{user.full_name || user.name || '-'}</td>
                            <td>{user.email || '-'}</td>
                            <td>{Array.isArray(user.roles) && user.roles.length > 0 ? user.roles.map((role) => <span key={`${user.id}-${role.name}`} className="badge bg-secondary me-1">{role.name}</span>) : <span className="text-muted">-</span>}</td>
                            <td>{user.employee ? <a href={`/employees/${user.employee.id}`}>{(user.employee.full_name || [user.employee.first_name, user.employee.middle_name, user.employee.last_name].filter(Boolean).join(' ')) || '-'} ({user.employee.employee_id || user.employee.id})</a> : <span className="text-muted">-</span>}</td>
                            <td><span className={`badge bg-${user.status ? 'success' : 'secondary'}`}>{user.status ? 'Active' : 'Inactive'}</span></td>
                            <td className="text-end"><a href={`/users/${user.id}/edit`} className="btn btn-sm btn-outline-secondary btn-action"><i className="bi bi-pencil"></i></a><button type="button" className="btn btn-sm btn-outline-danger btn-action" onClick={() => onDelete(user)}><i className="bi bi-trash"></i></button></td>
                        </tr>
                    )) : null}
                </tbody>
            </table></div></div>
        </div>
    );
}
