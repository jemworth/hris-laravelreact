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

function formatDate(value) {
    if (!value) return '-';
    const d = new Date(value);
    if (Number.isNaN(d.getTime())) return '-';
    return d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
}

function statusBadge(status) {
    const s = String(status || 'draft').toLowerCase();
    if (s === 'processed') return 'success';
    if (s === 'draft') return 'secondary';
    return 'warning';
}

export default function RootPayrollPeriodsIndex() {
    const pageTitle = 'Payroll Periods';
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
                const res = await fetch('/api/payroll-periods?limit=2000', {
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
                    setError('Unable to load payroll periods.');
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
        const sortBy = ['name', 'period_start', 'period_end', 'pay_date', 'status'].includes(filters.sortBy) ? filters.sortBy : 'name';
        const sortOrder = filters.sortOrder === 'desc' ? 'desc' : 'asc';

        const data = rows.filter((item) => {
            if (!query) return true;
            const haystack = [item.name, item.status, item.period_start, item.period_end, item.pay_date].filter(Boolean).join(' ').toLowerCase();
            return haystack.includes(query);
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
        window.history.replaceState({}, '', `/payroll-periods?${params.toString()}`);
        setFilters(merged);
    };

    const onSortChange = (column, order) => {
        applyUrl({ sortBy: column, sortOrder: order });
    };

    const onDelete = async (item) => {
        if (!item?.id) return;
        if (!window.confirm('Delete this payroll period?')) return;
        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('_method', 'DELETE');

        try {
            const res = await fetch(`/payroll-periods/${item.id}`, {
                method: 'POST',
                body: payload,
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!res.ok) throw new Error(`Delete failed (${res.status})`);
            setRows((prev) => prev.filter((row) => row.id !== item.id));
        } catch (err) {
            console.error(err);
            window.alert('Unable to delete payroll period.');
        }
    };

    return (
        <div className="page-content">
            <h1>{pageTitle}</h1>
            <div className="page-toolbar">
                <form action="/payroll-periods" method="GET" onSubmit={onApply} className="toolbar-filters d-flex gap-2 align-items-center flex-wrap">
                    <SearchInputPartial value={filters.search} onChange={(search) => setFilters((p) => ({ ...p, search }))} placeholder="Search..." />
                    <select className="form-select" value={filters.sortBy} onChange={(e) => setFilters((p) => ({ ...p, sortBy: e.target.value }))}>
                        <option value="name">Name</option>
                        <option value="period_start">Period Start</option>
                        <option value="period_end">Period End</option>
                        <option value="pay_date">Pay Date</option>
                        <option value="status">Status</option>
                    </select>
                    <select className="form-select" value={filters.sortOrder} onChange={(e) => setFilters((p) => ({ ...p, sortOrder: e.target.value }))}>
                        <option value="asc">Ascending</option>
                        <option value="desc">Descending</option>
                    </select>
                </form>
                <a href="/payroll-periods/create" className="btn btn-primary"><i className="bi bi-plus-lg me-1"></i>Add Payroll Period</a>
            </div>

            <div className="page-card">
                <div className="table-responsive">
                    <table className="table">
                        <thead>
                            <tr>
                                <SortableThPartial column="name" label="Name" currentSort={filters.sortBy} currentOrder={filters.sortOrder} onSortChange={onSortChange} />
                                <SortableThPartial column="period_start" label="Period Start" currentSort={filters.sortBy} currentOrder={filters.sortOrder} onSortChange={onSortChange} />
                                <SortableThPartial column="period_end" label="Period End" currentSort={filters.sortBy} currentOrder={filters.sortOrder} onSortChange={onSortChange} />
                                <SortableThPartial column="pay_date" label="Pay Date" currentSort={filters.sortBy} currentOrder={filters.sortOrder} onSortChange={onSortChange} />
                                <SortableThPartial column="status" label="Status" currentSort={filters.sortBy} currentOrder={filters.sortOrder} onSortChange={onSortChange} />
                                <th className="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            {loading ? <tr><td colSpan="6" className="text-center py-4 text-muted">Loading payroll periods...</td></tr> : null}
                            {!loading && error ? <tr><td colSpan="6" className="text-center py-4 text-danger">{error}</td></tr> : null}
                            {!loading && !error && filtered.length === 0 ? <tr><td colSpan="6" className="text-center py-4 text-muted">No payroll periods found.</td></tr> : null}
                            {!loading && !error ? filtered.map((period) => (
                                <tr key={period.id}>
                                    <td>{period.name || '-'}</td>
                                    <td>{formatDate(period.period_start || period.start_date)}</td>
                                    <td>{formatDate(period.period_end || period.end_date)}</td>
                                    <td>{formatDate(period.pay_date)}</td>
                                    <td><span className={`badge bg-${statusBadge(period.status)}`}>{period.status ? `${period.status.charAt(0).toUpperCase()}${period.status.slice(1)}` : 'Draft'}</span></td>
                                    <td className="text-end">
                                        <a href={`/payroll-periods/${period.id}`} className="btn btn-sm btn-outline-primary btn-action"><i className="bi bi-eye"></i></a>
                                        <a href={`/payroll-periods/${period.id}/payroll`} className="btn btn-sm btn-outline-info btn-action" title="View Payroll"><i className="bi bi-cash-stack"></i></a>
                                        <a href={`/payroll-periods/${period.id}/edit`} className="btn btn-sm btn-outline-secondary btn-action"><i className="bi bi-pencil"></i></a>
                                        <button type="button" className="btn btn-sm btn-outline-danger btn-action" onClick={() => onDelete(period)}><i className="bi bi-trash"></i></button>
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
