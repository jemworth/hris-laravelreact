import React, { useEffect, useMemo, useState } from 'react';

function initialFilters() {
    const params = new URLSearchParams(window.location.search);
    return { search: params.get('search') || '', sortBy: params.get('sort_by') || 'name', sortOrder: params.get('sort_order') || 'asc' };
}

export default function RootDepartmentsIndex() {
    const pageTitle = 'Departments';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [rows, setRows] = useState([]);
    const [loading, setLoading] = useState(false);
    const [error, setError] = useState('');
    const [filters, setFilters] = useState(initialFilters);

    useEffect(() => { document.title = pageTitle; }, []);

    useEffect(() => {
        const controller = new AbortController();
        async function loadRows() {
            setLoading(true);
            setError('');
            try {
                const res = await fetch('/api/departments?limit=1000', { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } });
                if (!res.ok) throw new Error(`Load failed (${res.status})`);
                const payload = await res.json();
                setRows(Array.isArray(payload?.data) ? payload.data : []);
            } catch (err) {
                if (err.name !== 'AbortError') { console.error(err); setError('Unable to load departments.'); }
            } finally { setLoading(false); }
        }
        loadRows();
        return () => controller.abort();
    }, []);

    const filtered = useMemo(() => {
        const query = filters.search.trim().toLowerCase();
        const sortBy = ['code', 'name'].includes(filters.sortBy) ? filters.sortBy : 'name';
        const sortOrder = filters.sortOrder === 'desc' ? 'desc' : 'asc';
        const data = rows.filter((item) => {
            if (!query) return true;
            const haystack = [item.code, item.name, item.description].filter(Boolean).join(' ').toLowerCase();
            return haystack.includes(query);
        });
        data.sort((a, b) => {
            const av = (a?.[sortBy] ?? '').toString().toLowerCase();
            const bv = (b?.[sortBy] ?? '').toString().toLowerCase();
            if (av < bv) return sortOrder === 'asc' ? -1 : 1;
            if (av > bv) return sortOrder === 'asc' ? 1 : -1;
            return 0;
        });
        return data;
    }, [rows, filters]);

    const onFilterChange = (e) => setFilters((prev) => ({ ...prev, [e.target.name]: e.target.value }));

    const onApply = (e) => {
        e.preventDefault();
        const params = new URLSearchParams();
        if (filters.search) params.set('search', filters.search);
        params.set('sort_by', filters.sortBy);
        params.set('sort_order', filters.sortOrder);
        window.history.replaceState({}, '', `/departments?${params.toString()}`);
    };

    const onDelete = async (row) => {
        if (!row?.id) return;
        if (!window.confirm('Delete this department?')) return;
        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('_method', 'DELETE');
        try {
            const res = await fetch(`/departments/${row.id}`, { method: 'POST', body: payload, credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            if (!res.ok) throw new Error(`Delete failed (${res.status})`);
            setRows((prev) => prev.filter((item) => item.id !== row.id));
        } catch (err) {
            console.error(err);
            window.alert('Unable to delete department.');
        }
    };

    return (
        <div className="page-content">
            <h1>{pageTitle}</h1>
            <div className="page-toolbar">
                <form action="/departments" method="GET" onSubmit={onApply} className="toolbar-filters d-flex gap-2 align-items-center flex-wrap">
                    <input type="text" name="search" className="form-control" placeholder="Search..." value={filters.search} onChange={onFilterChange} />
                    <select name="sortBy" className="form-select" value={filters.sortBy} onChange={onFilterChange}><option value="code">Sort by Code</option><option value="name">Sort by Name</option></select>
                    <select name="sortOrder" className="form-select" value={filters.sortOrder} onChange={onFilterChange}><option value="asc">Ascending</option><option value="desc">Descending</option></select>
                    <button type="submit" className="btn btn-outline-secondary">Apply</button>
                </form>
                <a href="/departments/create" className="btn btn-primary"><i className="bi bi-plus-lg me-1"></i>Add Department</a>
            </div>
            <div className="page-card"><div className="table-responsive"><table className="table"><thead><tr><th>Code</th><th>Name</th><th>Status</th><th className="text-end">Actions</th></tr></thead><tbody>
                {loading ? <tr><td colSpan="4" className="text-center py-4 text-muted">Loading departments...</td></tr> : null}
                {!loading && error ? <tr><td colSpan="4" className="text-center py-4 text-danger">{error}</td></tr> : null}
                {!loading && !error && filtered.length === 0 ? <tr><td colSpan="4" className="text-center py-4 text-muted">No departments found.</td></tr> : null}
                {!loading && !error ? filtered.map((item) => <tr key={item.id}><td>{item.code || '-'}</td><td>{item.name || '-'}</td><td><span className={`badge bg-${item.is_active ? 'success' : 'secondary'}`}>{item.is_active ? 'Active' : 'Inactive'}</span></td><td className="text-end"><a href={`/departments/${item.id}/edit`} className="btn btn-sm btn-outline-secondary btn-action"><i className="bi bi-pencil"></i></a><form action={`/departments/${item.id}`} method="POST" className="d-inline" onSubmit={(e) => e.preventDefault()}><input type="hidden" name="_token" value={csrfToken} /><input type="hidden" name="_method" value="DELETE" /><button type="button" className="btn btn-sm btn-outline-danger btn-action" onClick={() => onDelete(item)}><i className="bi bi-trash"></i></button></form></td></tr>) : null}
            </tbody></table></div></div>
        </div>
    );
}
