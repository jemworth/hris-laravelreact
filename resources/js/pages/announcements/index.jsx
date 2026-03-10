import React, { useEffect, useMemo, useState } from 'react';
import SearchInputPartial from '../../components/search-input';
import SortableThPartial from '../../components/sortable-th';

function getInitialFilters() {
    const params = new URLSearchParams(window.location.search);
    return {
        search: params.get('search') || '',
        sortBy: params.get('sort_by') || 'created_at',
        sortOrder: params.get('sort_order') || 'desc',
    };
}

function formatDate(value) {
    if (!value) return '-';
    const date = new Date(value);
    if (Number.isNaN(date.getTime())) return '-';
    return date.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
}

function priorityBadge(priority) {
    if (priority === 'urgent') return 'danger';
    if (priority === 'high') return 'warning';
    return 'secondary';
}

export default function RootAnnouncementsIndex() {
    const pageTitle = 'Announcements';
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
                const res = await fetch('/api/announcements?limit=1000', {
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
                    setError('Unable to load announcements.');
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
        const sortBy = ['title', 'publish_date', 'expiry_date', 'created_at', 'priority'].includes(filters.sortBy) ? filters.sortBy : 'created_at';
        const sortOrder = filters.sortOrder === 'asc' ? 'asc' : 'desc';

        const data = rows.filter((item) => {
            if (!query) return true;
            const haystack = [item.title, item.content, item.priority].filter(Boolean).join(' ').toLowerCase();
            return haystack.includes(query);
        });

        data.sort((a, b) => {
            const aValue = (a?.[sortBy] ?? '').toString().toLowerCase();
            const bValue = (b?.[sortBy] ?? '').toString().toLowerCase();
            if (aValue < bValue) return sortOrder === 'asc' ? -1 : 1;
            if (aValue > bValue) return sortOrder === 'asc' ? 1 : -1;
            return 0;
        });

        return data;
    }, [rows, filters]);

    const onFilterChange = (e) => {
        const { name, value } = e.target;
        setFilters((prev) => ({ ...prev, [name]: value }));
    };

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
        window.history.replaceState({}, '', `/announcements?${params.toString()}`);
        setFilters(merged);
    };

    const onSortChange = (column, order) => {
        applyUrl({ sortBy: column, sortOrder: order });
    };

    const onDelete = async (row) => {
        if (!row?.id) return;
        if (!window.confirm('Delete this announcement?')) return;

        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('_method', 'DELETE');

        try {
            const res = await fetch(`/announcements/${row.id}`, {
                method: 'POST',
                body: payload,
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!res.ok) throw new Error(`Delete failed (${res.status})`);
            setRows((prev) => prev.filter((item) => item.id !== row.id));
        } catch (err) {
            console.error(err);
            window.alert('Unable to delete announcement.');
        }
    };

    return (
        <div className="page-content">
            <h1>{pageTitle}</h1>

            <div className="page-toolbar">
                <form action="/announcements" method="GET" onSubmit={onApply} className="toolbar-filters d-flex gap-2 align-items-center flex-wrap">
                    <SearchInputPartial value={filters.search} onChange={(search) => setFilters((prev) => ({ ...prev, search }))} placeholder="Search..." />
                    <select name="sortBy" className="form-select" value={filters.sortBy} onChange={onFilterChange}>
                        <option value="title">Sort by Title</option>
                        <option value="priority">Sort by Priority</option>
                        <option value="publish_date">Sort by Publish Date</option>
                        <option value="expiry_date">Sort by Expiry Date</option>
                        <option value="created_at">Sort by Created Date</option>
                    </select>
                    <select name="sortOrder" className="form-select" value={filters.sortOrder} onChange={onFilterChange}>
                        <option value="desc">Descending</option>
                        <option value="asc">Ascending</option>
                    </select>
                </form>
                <a href="/announcements/create" className="btn btn-primary"><i className="bi bi-plus-lg me-1"></i>Add Announcement</a>
            </div>

            <div className="page-card">
                <div className="table-responsive">
                    <table className="table">
                        <thead>
                            <tr>
                                <SortableThPartial column="title" label="Title" currentSort={filters.sortBy} currentOrder={filters.sortOrder} onSortChange={onSortChange} />
                                <SortableThPartial column="priority" label="Priority" currentSort={filters.sortBy} currentOrder={filters.sortOrder} onSortChange={onSortChange} />
                                <SortableThPartial column="publish_date" label="Publish Date" currentSort={filters.sortBy} currentOrder={filters.sortOrder} onSortChange={onSortChange} />
                                <SortableThPartial column="expiry_date" label="Expiry Date" currentSort={filters.sortBy} currentOrder={filters.sortOrder} onSortChange={onSortChange} />
                                <th>Published</th>
                                <th className="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            {loading ? (
                                <tr><td colSpan="6" className="text-center py-4 text-muted">Loading announcements...</td></tr>
                            ) : error ? (
                                <tr><td colSpan="6" className="text-center py-4 text-danger">{error}</td></tr>
                            ) : filtered.length === 0 ? (
                                <tr><td colSpan="6" className="text-center py-4 text-muted">No announcements found.</td></tr>
                            ) : (
                                filtered.map((item) => (
                                    <tr key={item.id}>
                                        <td>{item.title || '-'}</td>
                                        <td><span className={`badge bg-${priorityBadge(item.priority)}`}>{item.priority ? `${item.priority.charAt(0).toUpperCase()}${item.priority.slice(1)}` : 'Normal'}</span></td>
                                        <td>{formatDate(item.publish_date)}</td>
                                        <td>{formatDate(item.expiry_date)}</td>
                                        <td><span className={`badge bg-${item.is_published ? 'success' : 'secondary'}`}>{item.is_published ? 'Yes' : 'No'}</span></td>
                                        <td className="text-end">
                                            <a href={`/announcements/${item.id}/edit`} className="btn btn-sm btn-outline-secondary btn-action"><i className="bi bi-pencil"></i></a>
                                            <form action={`/announcements/${item.id}`} method="POST" className="d-inline" onSubmit={(e) => e.preventDefault()}>
                                                <input type="hidden" name="_token" value={csrfToken} />
                                                <input type="hidden" name="_method" value="DELETE" />
                                                <button type="button" className="btn btn-sm btn-outline-danger btn-action" onClick={() => onDelete(item)}><i className="bi bi-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                ))
                            )}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    );
}
