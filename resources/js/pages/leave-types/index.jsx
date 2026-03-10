import React, { useEffect, useMemo, useState } from 'react';
import SearchInputPartial from '../../components/search-input';
import SortableThPartial from '../../components/sortable-th';

function getInitialFilters() {
    const params = new URLSearchParams(window.location.search);
    return {
        search: params.get('search') || '',
        sortBy: params.get('sort_by') || 'name',
        sortOrder: params.get('sort_order') || 'asc',
    };
}

export default function RootLeaveTypesIndex() {
    const pageTitle = 'Leave Types';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [rows, setRows] = useState([]);
    const [loading, setLoading] = useState(false);
    const [error, setError] = useState('');
    const [filters, setFilters] = useState(getInitialFilters);

    useEffect(() => {
        document.title = pageTitle;
    }, []);

    useEffect(() => {
        const controller = new AbortController();
        async function loadRows() {
            setLoading(true);
            setError('');
            try {
                const res = await fetch('/api/leave-types?limit=1000', {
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
                    setError('Unable to load leave types.');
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
        const sortBy = ['code', 'name', 'default_days_per_year'].includes(filters.sortBy) ? filters.sortBy : 'name';
        const sortOrder = filters.sortOrder === 'desc' ? 'desc' : 'asc';

        const data = rows.filter((item) => {
            if (!query) return true;
            const haystack = [item.code, item.name, item.description].filter(Boolean).join(' ').toLowerCase();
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
        applyUrl(filters);
    };

    const applyUrl = (next) => {
        const merged = { ...filters, ...next };
        const params = new URLSearchParams();
        if (merged.search) params.set('search', merged.search);
        params.set('sort_by', merged.sortBy);
        params.set('sort_order', merged.sortOrder);
        window.history.replaceState({}, '', `/leave-types?${params.toString()}`);
        setFilters(merged);
    };

    const onSortChange = (column, order) => {
        applyUrl({ sortBy: column, sortOrder: order });
    };

    const onDelete = async (item) => {
        if (!item?.id) return;
        if (!window.confirm('Delete this leave type?')) return;

        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('_method', 'DELETE');

        try {
            const res = await fetch(`/leave-types/${item.id}`, {
                method: 'POST',
                body: payload,
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!res.ok) throw new Error(`Delete failed (${res.status})`);
            setRows((prev) => prev.filter((row) => row.id !== item.id));
        } catch (err) {
            console.error(err);
            window.alert('Unable to delete leave type.');
        }
    };

    return (
        <div className="page-content">
            <h1>{pageTitle}</h1>
            <div className="page-toolbar">
                <form action="/leave-types" method="GET" onSubmit={onApply} className="toolbar-filters d-flex gap-2 align-items-center flex-wrap">
                    <SearchInputPartial value={filters.search} onChange={(search) => setFilters((p) => ({ ...p, search }))} placeholder="Search..." />
                    <select className="form-select" value={filters.sortBy} onChange={(e) => setFilters((p) => ({ ...p, sortBy: e.target.value }))}>
                        <option value="code">Code</option>
                        <option value="name">Name</option>
                        <option value="default_days_per_year">Days/Year</option>
                    </select>
                    <select className="form-select" value={filters.sortOrder} onChange={(e) => setFilters((p) => ({ ...p, sortOrder: e.target.value }))}>
                        <option value="asc">Ascending</option>
                        <option value="desc">Descending</option>
                    </select>
                    <button type="submit" className="btn btn-outline-secondary">Apply</button>
                </form>
                <a href="/leave-types/create" className="btn btn-primary"><i className="bi bi-plus-lg me-1"></i>Add Leave Type</a>
            </div>

            <div className="page-card">
                <div className="table-responsive">
                    <table className="table">
                        <thead>
                            <tr>
                                <SortableThPartial column="code" label="Code" currentSort={filters.sortBy} currentOrder={filters.sortOrder} onSortChange={onSortChange} />
                                <SortableThPartial column="name" label="Name" currentSort={filters.sortBy} currentOrder={filters.sortOrder} onSortChange={onSortChange} />
                                <SortableThPartial column="default_days_per_year" label="Days/Year" currentSort={filters.sortBy} currentOrder={filters.sortOrder} onSortChange={onSortChange} />
                                <th>Paid</th>
                                <th>Status</th>
                                <th className="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            {loading ? <tr><td colSpan="6" className="text-center py-4 text-muted">Loading leave types...</td></tr> : null}
                            {!loading && error ? <tr><td colSpan="6" className="text-center py-4 text-danger">{error}</td></tr> : null}
                            {!loading && !error && filtered.length === 0 ? <tr><td colSpan="6" className="text-center py-4 text-muted">No leave types found.</td></tr> : null}
                            {!loading && !error ? filtered.map((leaveType) => (
                                <tr key={leaveType.id}>
                                    <td>{leaveType.code || '-'}</td>
                                    <td>{leaveType.name || '-'}</td>
                                    <td>{leaveType.default_days_per_year ?? '-'}</td>
                                    <td><span className={`badge bg-${leaveType.is_paid ? 'success' : 'secondary'}`}>{leaveType.is_paid ? 'Yes' : 'No'}</span></td>
                                    <td><span className={`badge bg-${leaveType.is_active ? 'success' : 'secondary'}`}>{leaveType.is_active ? 'Active' : 'Inactive'}</span></td>
                                    <td className="text-end">
                                        <a href={`/leave-types/${leaveType.id}/edit`} className="btn btn-sm btn-outline-secondary btn-action"><i className="bi bi-pencil"></i></a>
                                        <button type="button" className="btn btn-sm btn-outline-danger btn-action" onClick={() => onDelete(leaveType)}><i className="bi bi-trash"></i></button>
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
