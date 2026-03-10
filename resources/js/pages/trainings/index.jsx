import React, { useEffect, useMemo, useState } from 'react';

function formatDate(value) {
    if (!value) return '-';
    const d = new Date(value);
    if (Number.isNaN(d.getTime())) return '-';
    return d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
}

function statusBadge(status) {
    const s = String(status || '').toLowerCase();
    if (s === 'completed') return 'success';
    if (s === 'cancelled') return 'secondary';
    return 'primary';
}

function getFilters() {
    const params = new URLSearchParams(window.location.search);
    return {
        search: params.get('search') || '',
        sortBy: params.get('sort_by') || 'title',
        sortOrder: params.get('sort_order') || 'asc',
    };
}

export default function RootTrainingsIndex() {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [rows, setRows] = useState([]);
    const [loading, setLoading] = useState(false);
    const [error, setError] = useState('');
    const [filters, setFilters] = useState(getFilters);

    useEffect(() => { document.title = 'Trainings'; }, []);

    useEffect(() => {
        const controller = new AbortController();
        async function loadRows() {
            setLoading(true);
            setError('');
            try {
                const res = await fetch('/api/trainings?limit=2000', { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } });
                if (!res.ok) throw new Error(`Load failed (${res.status})`);
                const payload = await res.json();
                setRows(Array.isArray(payload?.data) ? payload.data : []);
            } catch (err) {
                if (err.name !== 'AbortError') {
                    console.error(err);
                    setError('Unable to load trainings.');
                }
            } finally { setLoading(false); }
        }
        loadRows();
        return () => controller.abort();
    }, []);

    const filtered = useMemo(() => {
        const q = filters.search.trim().toLowerCase();
        const sortBy = ['title', 'provider', 'type', 'start_date', 'end_date', 'status'].includes(filters.sortBy) ? filters.sortBy : 'title';
        const sortOrder = filters.sortOrder === 'desc' ? 'desc' : 'asc';

        const data = rows.filter((item) => {
            if (!q) return true;
            const haystack = [item.title, item.provider, item.type, item.status].filter(Boolean).join(' ').toLowerCase();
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
        const params = new URLSearchParams();
        if (filters.search) params.set('search', filters.search);
        params.set('sort_by', filters.sortBy);
        params.set('sort_order', filters.sortOrder);
        window.history.replaceState({}, '', `/trainings?${params.toString()}`);
    };

    const onDelete = async (item) => {
        if (!item?.id) return;
        if (!window.confirm('Delete this training?')) return;
        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('_method', 'DELETE');
        try {
            const res = await fetch(`/api/trainings/${item.id}`, { method: 'POST', body: payload, credentials: 'same-origin', headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
            if (!res.ok) throw new Error(`Delete failed (${res.status})`);
            setRows((prev) => prev.filter((x) => x.id !== item.id));
        } catch (err) {
            console.error(err);
            window.alert('Unable to delete training.');
        }
    };

    return (
        <div className="page-content">
            <h1>Trainings</h1>
            <div className="page-toolbar">
                <form action="/trainings" method="GET" onSubmit={onApply} className="toolbar-filters d-flex gap-2 align-items-center flex-wrap">
                    <input type="text" className="form-control" placeholder="Search..." value={filters.search} onChange={(e) => setFilters((p) => ({ ...p, search: e.target.value }))} />
                    <select className="form-select" value={filters.sortBy} onChange={(e) => setFilters((p) => ({ ...p, sortBy: e.target.value }))}>
                        <option value="title">Title</option><option value="provider">Provider</option><option value="type">Type</option><option value="start_date">Start Date</option><option value="end_date">End Date</option><option value="status">Status</option>
                    </select>
                    <select className="form-select" value={filters.sortOrder} onChange={(e) => setFilters((p) => ({ ...p, sortOrder: e.target.value }))}><option value="asc">Ascending</option><option value="desc">Descending</option></select>
                    <button type="submit" className="btn btn-outline-secondary"><i className="bi bi-search"></i></button>
                </form>
                <a href="/trainings/create" className="btn btn-primary"><i className="bi bi-plus-lg me-1"></i>Add Training</a>
            </div>
            <div className="page-card"><div className="table-responsive"><table className="table">
                <thead><tr><th>Title</th><th>Provider</th><th>Type</th><th>Start Date</th><th>End Date</th><th>Status</th><th className="text-end">Actions</th></tr></thead>
                <tbody>
                    {loading ? <tr><td colSpan="7" className="text-center py-4 text-muted">Loading trainings...</td></tr> : null}
                    {!loading && error ? <tr><td colSpan="7" className="text-center py-4 text-danger">{error}</td></tr> : null}
                    {!loading && !error && filtered.length === 0 ? <tr><td colSpan="7" className="text-center py-4 text-muted">No trainings found.</td></tr> : null}
                    {!loading && !error ? filtered.map((training) => (
                        <tr key={training.id}>
                            <td>{training.title}</td>
                            <td>{training.provider || '-'}</td>
                            <td>{training.type || '-'}</td>
                            <td>{formatDate(training.start_date)}</td>
                            <td>{formatDate(training.end_date)}</td>
                            <td><span className={`badge bg-${statusBadge(training.status)}`}>{training.status ? `${training.status.charAt(0).toUpperCase()}${training.status.slice(1)}` : '-'}</span></td>
                            <td className="text-end">
                                <a href={`/trainings/${training.id}`} className="btn btn-sm btn-outline-info btn-action"><i className="bi bi-eye"></i></a>
                                <a href={`/trainings/${training.id}/edit`} className="btn btn-sm btn-outline-secondary btn-action"><i className="bi bi-pencil"></i></a>
                                <button type="button" className="btn btn-sm btn-outline-danger btn-action" onClick={() => onDelete(training)}><i className="bi bi-trash"></i></button>
                            </td>
                        </tr>
                    )) : null}
                </tbody>
            </table></div></div>
        </div>
    );
}
