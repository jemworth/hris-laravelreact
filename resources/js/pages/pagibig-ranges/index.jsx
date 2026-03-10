import React, { useEffect, useMemo, useState } from 'react';

function getInitialFilters() {
    const params = new URLSearchParams(window.location.search);
    return {
        search: params.get('search') || '',
        sortBy: params.get('sort_by') || 'salary_min',
        sortOrder: params.get('sort_order') || 'asc',
    };
}

function money(value) {
    const n = Number(value);
    if (Number.isNaN(n)) return '-';
    return `PHP ${n.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
}

export default function RootPagibigRangesIndex() {
    const pageTitle = 'Pag-IBIG Contribution Ranges';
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
                const res = await fetch('/api/pagibig-ranges?limit=2000', {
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
                    setError('Unable to load Pag-IBIG ranges.');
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
        const sortBy = ['salary_min', 'salary_max', 'employee_contribution', 'total_contribution'].includes(filters.sortBy)
            ? filters.sortBy
            : 'salary_min';
        const sortOrder = filters.sortOrder === 'desc' ? 'desc' : 'asc';

        const data = rows.filter((item) => {
            if (!query) return true;
            const haystack = [
                item.salary_min,
                item.salary_max,
                item.employee_contribution,
                item.employer_contribution,
                item.total_contribution,
            ].join(' ').toLowerCase();
            return haystack.includes(query);
        });

        data.sort((a, b) => {
            const av = Number(a?.[sortBy] ?? 0);
            const bv = Number(b?.[sortBy] ?? 0);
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
        window.history.replaceState({}, '', `/pagibig-ranges?${params.toString()}`);
    };

    const onDelete = async (item) => {
        if (!item?.id) return;
        if (!window.confirm('Delete this range?')) return;

        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('_method', 'DELETE');

        try {
            const res = await fetch(`/pagibig-ranges/${item.id}`, {
                method: 'POST',
                body: payload,
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!res.ok) throw new Error(`Delete failed (${res.status})`);
            setRows((prev) => prev.filter((row) => row.id !== item.id));
        } catch (err) {
            console.error(err);
            window.alert('Unable to delete range.');
        }
    };

    return (
        <div className="page-content">
            <h1>{pageTitle}</h1>

            <div className="page-toolbar">
                <form action="/pagibig-ranges" method="GET" onSubmit={onApply} className="toolbar-filters d-flex gap-2 align-items-center flex-wrap">
                    <input type="text" className="form-control" placeholder="Search salary/contribution..." value={filters.search} onChange={(e) => setFilters((p) => ({ ...p, search: e.target.value }))} />
                    <select className="form-select" value={filters.sortBy} onChange={(e) => setFilters((p) => ({ ...p, sortBy: e.target.value }))}>
                        <option value="salary_min">Salary Min</option>
                        <option value="salary_max">Salary Max</option>
                        <option value="employee_contribution">Employee Contribution</option>
                        <option value="total_contribution">Total Contribution</option>
                    </select>
                    <select className="form-select" value={filters.sortOrder} onChange={(e) => setFilters((p) => ({ ...p, sortOrder: e.target.value }))}>
                        <option value="asc">Ascending</option>
                        <option value="desc">Descending</option>
                    </select>
                    <button type="submit" className="btn btn-outline-secondary"><i className="bi bi-search"></i></button>
                </form>
                <a href="/pagibig-ranges/create" className="btn btn-primary"><i className="bi bi-plus-lg me-1"></i>Add Range</a>
            </div>

            <div className="page-card">
                <div className="table-responsive">
                    <table className="table">
                        <thead>
                            <tr>
                                <th>Salary Min</th>
                                <th>Salary Max</th>
                                <th>Employee Contribution</th>
                                <th>Employer Contribution</th>
                                <th className="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            {loading ? <tr><td colSpan="5" className="text-center py-4 text-muted">Loading Pag-IBIG ranges...</td></tr> : null}
                            {!loading && error ? <tr><td colSpan="5" className="text-center py-4 text-danger">{error}</td></tr> : null}
                            {!loading && !error && filtered.length === 0 ? <tr><td colSpan="5" className="text-center py-4 text-muted">No Pag-IBIG ranges found.</td></tr> : null}
                            {!loading && !error ? filtered.map((range) => (
                                <tr key={range.id}>
                                    <td>{money(range.salary_min)}</td>
                                    <td>{money(range.salary_max)}</td>
                                    <td>{money(range.employee_contribution)}</td>
                                    <td>{money(range.employer_contribution)}</td>
                                    <td className="text-end">
                                        <a href={`/pagibig-ranges/${range.id}/edit`} className="btn btn-sm btn-outline-secondary btn-action"><i className="bi bi-pencil"></i></a>
                                        <button type="button" className="btn btn-sm btn-outline-danger btn-action" onClick={() => onDelete(range)}><i className="bi bi-trash"></i></button>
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
