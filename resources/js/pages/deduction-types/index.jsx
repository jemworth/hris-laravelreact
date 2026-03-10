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

function money(amount) {
    const value = Number(amount);
    if (Number.isNaN(value)) return '-';
    return `PHP ${value.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
}

export default function RootDeductionTypesIndex() {
    const pageTitle = 'Deduction Types';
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
                const res = await fetch('/api/deduction-types?limit=1000', {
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
                    setError('Unable to load deduction types.');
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
        const sortBy = ['code', 'name', 'amount'].includes(filters.sortBy) ? filters.sortBy : 'name';
        const sortOrder = filters.sortOrder === 'desc' ? 'desc' : 'asc';

        const data = rows.filter((item) => {
            if (!query) return true;
            const haystack = [item.code, item.name, item.type].filter(Boolean).join(' ').toLowerCase();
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
        window.history.replaceState({}, '', `/deduction-types?${params.toString()}`);
        setFilters(merged);
    };

    const onSortChange = (column, order) => {
        applyUrl({ sortBy: column, sortOrder: order });
    };

    const onDelete = async (row) => {
        if (!row?.id) return;
        if (!window.confirm('Delete this deduction type?')) return;

        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('_method', 'DELETE');

        try {
            const res = await fetch(`/deduction-types/${row.id}`, {
                method: 'POST',
                body: payload,
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!res.ok) throw new Error(`Delete failed (${res.status})`);
            setRows((prev) => prev.filter((item) => item.id !== row.id));
        } catch (err) {
            console.error(err);
            window.alert('Unable to delete deduction type.');
        }
    };

    return (
        <div className="page-content">
            <h1>{pageTitle}</h1>
            <div className="page-toolbar">
                <form action="/deduction-types" method="GET" onSubmit={onApply} className="toolbar-filters d-flex gap-2 align-items-center flex-wrap">
                    <SearchInputPartial value={filters.search} onChange={(search) => setFilters((prev) => ({ ...prev, search }))} placeholder="Search..." />
                    <select name="sortBy" className="form-select" value={filters.sortBy} onChange={onFilterChange}>
                        <option value="code">Sort by Code</option>
                        <option value="name">Sort by Name</option>
                        <option value="amount">Sort by Amount</option>
                    </select>
                    <select name="sortOrder" className="form-select" value={filters.sortOrder} onChange={onFilterChange}>
                        <option value="asc">Ascending</option>
                        <option value="desc">Descending</option>
                    </select>
                    <button type="submit" className="btn btn-outline-secondary">Apply</button>
                </form>
                <a href="/deduction-types/create" className="btn btn-primary"><i className="bi bi-plus-lg me-1"></i>Add Deduction Type</a>
            </div>

            <div className="page-card">
                <div className="table-responsive">
                    <table className="table">
                        <thead>
                            <tr>
                                <SortableThPartial column="code" label="Code" currentSort={filters.sortBy} currentOrder={filters.sortOrder} onSortChange={onSortChange} />
                                <SortableThPartial column="name" label="Name" currentSort={filters.sortBy} currentOrder={filters.sortOrder} onSortChange={onSortChange} />
                                <th>Type</th>
                                <SortableThPartial column="amount" label="Amount" currentSort={filters.sortBy} currentOrder={filters.sortOrder} onSortChange={onSortChange} />
                                <th>Government</th>
                                <th>Status</th>
                                <th className="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            {loading ? <tr><td colSpan="7" className="text-center py-4 text-muted">Loading deduction types...</td></tr> : null}
                            {!loading && error ? <tr><td colSpan="7" className="text-center py-4 text-danger">{error}</td></tr> : null}
                            {!loading && !error && filtered.length === 0 ? <tr><td colSpan="7" className="text-center py-4 text-muted">No deduction types found.</td></tr> : null}
                            {!loading && !error ? filtered.map((item) => (
                                <tr key={item.id}>
                                    <td>{item.code || '-'}</td>
                                    <td>{item.name || '-'}</td>
                                    <td>{item.type || '-'}</td>
                                    <td>{item.amount != null ? money(item.amount) : '-'}</td>
                                    <td><span className={`badge bg-${item.is_government ? 'info' : 'secondary'}`}>{item.is_government ? 'Yes' : 'No'}</span></td>
                                    <td><span className={`badge bg-${item.is_active ? 'success' : 'secondary'}`}>{item.is_active ? 'Active' : 'Inactive'}</span></td>
                                    <td className="text-end">
                                        <a href={`/deduction-types/${item.id}/edit`} className="btn btn-sm btn-outline-secondary btn-action"><i className="bi bi-pencil"></i></a>
                                        <form action={`/deduction-types/${item.id}`} method="POST" className="d-inline" onSubmit={(e) => e.preventDefault()}>
                                            <input type="hidden" name="_token" value={csrfToken} />
                                            <input type="hidden" name="_method" value="DELETE" />
                                            <button type="button" className="btn btn-sm btn-outline-danger btn-action" onClick={() => onDelete(item)}><i className="bi bi-trash"></i></button>
                                        </form>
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
