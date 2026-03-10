import React, { useEffect, useMemo, useState } from 'react';

function initialFilters() {
    const params = new URLSearchParams(window.location.search);
    return {
        search: params.get('search') || '',
        sortBy: params.get('sort_by') || 'date',
        sortOrder: params.get('sort_order') || 'desc',
    };
}

function formatDate(value) {
    if (!value) return '-';
    const d = new Date(value);
    if (Number.isNaN(d.getTime())) return '-';
    return d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
}

export default function RootJournalEntriesIndex() {
    const pageTitle = 'Journal Entries';
    const [rows, setRows] = useState([]);
    const [loading, setLoading] = useState(false);
    const [error, setError] = useState('');
    const [filters, setFilters] = useState(initialFilters);

    useEffect(() => {
        document.title = pageTitle;
    }, []);

    useEffect(() => {
        const controller = new AbortController();
        async function loadRows() {
            setLoading(true);
            setError('');
            try {
                const res = await fetch('/api/journal-entries?limit=2000', {
                    method: 'GET',
                    credentials: 'same-origin',
                    signal: controller.signal,
                    headers: { Accept: 'application/json' },
                });
                if (!res.ok) throw new Error(`Load failed (${res.status})`);
                const payload = await res.json();
                setRows(Array.isArray(payload?.data) ? payload.data : []);
            } catch (err) {
                if (err.name !== 'AbortError') {
                    console.error(err);
                    setError('Unable to load journal entries.');
                }
            } finally {
                setLoading(false);
            }
        }

        loadRows();
        return () => controller.abort();
    }, []);

    const filtered = useMemo(() => {
        const query = filters.search.trim().toLowerCase();
        const allowedSort = ['date', 'reference', 'description', 'status'];
        const sortBy = allowedSort.includes(filters.sortBy) ? filters.sortBy : 'date';
        const sortOrder = filters.sortOrder === 'asc' ? 'asc' : 'desc';

        const data = rows.filter((item) => {
            if (!query) return true;
            const haystack = [item.reference, item.description, item.status].filter(Boolean).join(' ').toLowerCase();
            return haystack.includes(query);
        });

        data.sort((a, b) => {
            const aValue = String(a?.[sortBy] ?? '').toLowerCase();
            const bValue = String(b?.[sortBy] ?? '').toLowerCase();
            if (aValue < bValue) return sortOrder === 'asc' ? -1 : 1;
            if (aValue > bValue) return sortOrder === 'asc' ? 1 : -1;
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
        window.history.replaceState({}, '', `/journal-entries?${params.toString()}`);
    };

    return (
        <div className="page-content">
            <h1>{pageTitle}</h1>

            <div className="page-toolbar">
                <form action="/journal-entries" method="GET" onSubmit={onApply} className="toolbar-filters d-flex gap-2 align-items-center flex-wrap">
                    <input type="text" className="form-control" placeholder="Search reference/description..." value={filters.search} onChange={(e) => setFilters((p) => ({ ...p, search: e.target.value }))} />
                    <select className="form-select" value={filters.sortBy} onChange={(e) => setFilters((p) => ({ ...p, sortBy: e.target.value }))}>
                        <option value="date">Date</option>
                        <option value="reference">Reference</option>
                        <option value="description">Description</option>
                        <option value="status">Status</option>
                    </select>
                    <select className="form-select" value={filters.sortOrder} onChange={(e) => setFilters((p) => ({ ...p, sortOrder: e.target.value }))}>
                        <option value="desc">Descending</option>
                        <option value="asc">Ascending</option>
                    </select>
                    <button type="submit" className="btn btn-outline-secondary">Apply</button>
                </form>
            </div>

            <div className="page-card">
                <div className="table-responsive">
                    <table className="table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Reference</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th className="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            {loading ? <tr><td colSpan="5" className="text-center py-4 text-muted">Loading journal entries...</td></tr> : null}
                            {!loading && error ? <tr><td colSpan="5" className="text-center py-4 text-danger">{error}</td></tr> : null}
                            {!loading && !error && filtered.length === 0 ? <tr><td colSpan="5" className="text-center py-4 text-muted">No journal entries. Payroll generation creates entries automatically.</td></tr> : null}
                            {!loading && !error ? filtered.map((je) => (
                                <tr key={je.id}>
                                    <td>{formatDate(je.date)}</td>
                                    <td>{je.reference || '-'}</td>
                                    <td>{je.description || '-'}</td>
                                    <td><span className={`badge bg-${String(je.status || '').toLowerCase() === 'posted' ? 'success' : 'secondary'}`}>{je.status ? `${je.status.charAt(0).toUpperCase()}${je.status.slice(1)}` : 'Draft'}</span></td>
                                    <td className="text-end">
                                        <a href={`/journal-entries/${je.id}`} className="btn btn-sm btn-outline-info btn-action"><i className="bi bi-eye"></i></a>
                                    </td>
                                </tr>
                            )) : null}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    );
}
