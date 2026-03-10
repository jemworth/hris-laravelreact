import React, { useEffect, useMemo, useState } from 'react';
import SearchInputPartial from '../../components/search-input';
import SortableThPartial from '../../components/sortable-th';

function getInitialFilters() {
    const params = new URLSearchParams(window.location.search);
    return {
        search: params.get('search') || '',
        sortBy: params.get('sort_by') || 'code',
        sortOrder: params.get('sort_order') || 'asc',
    };
}

function typeBadge(type) {
    const value = String(type || '').toLowerCase();
    if (value === 'asset') return 'primary';
    if (value === 'liability') return 'warning';
    if (value === 'equity') return 'info';
    if (value === 'revenue') return 'success';
    if (value === 'expense') return 'danger';
    return 'secondary';
}

export default function RootChartOfAccountsIndex() {
    const pageTitle = 'Chart of Accounts';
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
                const res = await fetch('/api/chart-of-accounts?limit=2000', {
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
                    setError('Unable to load chart of accounts.');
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
        const sortBy = ['code', 'name', 'type'].includes(filters.sortBy) ? filters.sortBy : 'code';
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
        window.history.replaceState({}, '', `/chart-of-accounts?${params.toString()}`);
        setFilters(merged);
    };

    const onSortChange = (column, order) => {
        applyUrl({ sortBy: column, sortOrder: order });
    };

    return (
        <div className="page-content">
            <h1>{pageTitle}</h1>

            <div className="page-toolbar">
                <form action="/chart-of-accounts" method="GET" onSubmit={onApply} className="toolbar-filters d-flex gap-2 align-items-center flex-wrap">
                    <SearchInputPartial value={filters.search} onChange={(search) => setFilters((prev) => ({ ...prev, search }))} placeholder="Search..." />
                    <select name="sortBy" className="form-select" value={filters.sortBy} onChange={onFilterChange}>
                        <option value="code">Sort by Code</option>
                        <option value="name">Sort by Name</option>
                        <option value="type">Sort by Type</option>
                    </select>
                    <select name="sortOrder" className="form-select" value={filters.sortOrder} onChange={onFilterChange}>
                        <option value="asc">Ascending</option>
                        <option value="desc">Descending</option>
                    </select>
                </form>
            </div>

            <div className="page-card">
                <div className="table-responsive">
                    <table className="table">
                        <thead>
                            <tr>
                                <SortableThPartial column="code" label="Code" currentSort={filters.sortBy} currentOrder={filters.sortOrder} onSortChange={onSortChange} />
                                <SortableThPartial column="name" label="Name" currentSort={filters.sortBy} currentOrder={filters.sortOrder} onSortChange={onSortChange} />
                                <SortableThPartial column="type" label="Type" currentSort={filters.sortBy} currentOrder={filters.sortOrder} onSortChange={onSortChange} />
                            </tr>
                        </thead>
                        <tbody>
                            {loading ? (
                                <tr><td colSpan="3" className="text-center py-4 text-muted">Loading chart of accounts...</td></tr>
                            ) : error ? (
                                <tr><td colSpan="3" className="text-center py-4 text-danger">{error}</td></tr>
                            ) : filtered.length === 0 ? (
                                <tr><td colSpan="3" className="text-center py-4 text-muted">No accounts. Run: php artisan db:seed --class=ChartOfAccountSeeder</td></tr>
                            ) : (
                                filtered.map((item) => (
                                    <tr key={item.id}>
                                        <td>{item.code || '-'}</td>
                                        <td>{item.name || '-'}</td>
                                        <td><span className={`badge bg-${typeBadge(item.type)}`}>{item.type ? `${item.type.charAt(0).toUpperCase()}${item.type.slice(1)}` : 'Unknown'}</span></td>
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
