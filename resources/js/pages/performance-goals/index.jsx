import React, { useEffect, useMemo, useState } from 'react';
import SearchInputPartial from '../../components/search-input';
import SortableThPartial from '../../components/sortable-th';

function getFilters() {
    const params = new URLSearchParams(window.location.search);
    return {
        search: params.get('search') || '',
        employeeId: params.get('employee_id') || '',
        sortBy: params.get('sort_by') || 'title',
        sortOrder: params.get('sort_order') || 'asc',
    };
}

function formatDate(value) {
    if (!value) return '-';
    const d = new Date(value);
    if (Number.isNaN(d.getTime())) return '-';
    return d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
}

export default function RootPerformanceGoalsIndex() {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [rows, setRows] = useState([]);
    const [employees, setEmployees] = useState([]);
    const [loading, setLoading] = useState(false);
    const [error, setError] = useState('');
    const [filters, setFilters] = useState(getFilters);

    useEffect(() => {
        document.title = 'Performance Goals';
    }, []);

    useEffect(() => {
        const controller = new AbortController();
        async function loadRows() {
            setLoading(true);
            setError('');
            try {
                const [goalsRes, employeesRes] = await Promise.all([
                    fetch('/api/performance-goals?limit=2000', {
                        method: 'GET',
                        credentials: 'same-origin',
                        signal: controller.signal,
                        headers: { Accept: 'application/json' },
                    }),
                    fetch('/api/employees?limit=5000', {
                        method: 'GET',
                        credentials: 'same-origin',
                        signal: controller.signal,
                        headers: { Accept: 'application/json' },
                    }),
                ]);

                if (!goalsRes.ok) throw new Error(`Load failed (${goalsRes.status})`);
                const goalsPayload = await goalsRes.json();
                setRows(Array.isArray(goalsPayload?.data) ? goalsPayload.data : []);

                if (employeesRes.ok) {
                    const employeesPayload = await employeesRes.json();
                    setEmployees(Array.isArray(employeesPayload?.data) ? employeesPayload.data : []);
                }
            } catch (err) {
                if (err.name !== 'AbortError') {
                    console.error(err);
                    setError('Unable to load performance goals.');
                }
            } finally {
                setLoading(false);
            }
        }
        loadRows();
        return () => controller.abort();
    }, []);

    const employeeMap = useMemo(() => {
        const map = new Map();
        employees.forEach((employee) => {
            const fullName = employee.full_name || [employee.first_name, employee.middle_name, employee.last_name].filter(Boolean).join(' ');
            map.set(String(employee.id), fullName || `Employee #${employee.id}`);
        });
        return map;
    }, [employees]);

    const employeeOptions = useMemo(() => {
        return [...employees].sort((a, b) => String(a?.full_name || '').localeCompare(String(b?.full_name || '')));
    }, [employees]);

    const filtered = useMemo(() => {
        const query = filters.search.trim().toLowerCase();
        const sortBy = ['title', 'target_date', 'status', 'weight'].includes(filters.sortBy) ? filters.sortBy : 'title';
        const sortOrder = filters.sortOrder === 'desc' ? 'desc' : 'asc';

        const data = rows.filter((item) => {
            if (filters.employeeId && String(item.employee_id) !== String(filters.employeeId)) return false;
            if (!query) return true;
            const employeeLabel = employeeMap.get(String(item.employee_id)) || '';
            const haystack = [item.title, item.description, item.status, item.target_date, employeeLabel].filter(Boolean).join(' ').toLowerCase();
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
    }, [rows, filters, employeeMap]);

    const applyFilter = (e) => {
        e.preventDefault();
        applyUrl(filters);
    };

    const applyUrl = (next) => {
        const merged = { ...filters, ...next };
        const params = new URLSearchParams();
        if (merged.search) params.set('search', merged.search);
        if (merged.employeeId) params.set('employee_id', merged.employeeId);
        params.set('sort_by', merged.sortBy);
        params.set('sort_order', merged.sortOrder);
        window.history.replaceState({}, '', `/performance-goals?${params.toString()}`);
        setFilters(merged);
    };

    const onSortChange = (column, order) => {
        applyUrl({ sortBy: column, sortOrder: order });
    };

    const removeRow = async (row) => {
        if (!row?.id) return;
        if (!window.confirm('Delete this performance goal?')) return;

        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('_method', 'DELETE');

        try {
            const res = await fetch(`/performance-goals/${row.id}`, {
                method: 'POST',
                body: payload,
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!res.ok) throw new Error(`Delete failed (${res.status})`);
            setRows((prev) => prev.filter((r) => r.id !== row.id));
        } catch (err) {
            console.error(err);
            window.alert('Unable to delete performance goal.');
        }
    };

    return (
        <div className="page-content">
            <h1>Performance Goals</h1>
            <div className="page-toolbar">
                <form action="/performance-goals" method="GET" onSubmit={applyFilter} className="toolbar-filters d-flex gap-2 align-items-center flex-wrap">
                    <SearchInputPartial value={filters.search} onChange={(search) => setFilters((p) => ({ ...p, search }))} placeholder="Search goals..." />
                    <select className="form-select" style={{ maxWidth: '220px' }} value={filters.employeeId} onChange={(e) => setFilters((p) => ({ ...p, employeeId: e.target.value }))}>
                        <option value="">All Employees</option>
                        {employeeOptions.map((emp) => (
                            <option value={emp.id} key={emp.id}>{emp.full_name || [emp.first_name, emp.middle_name, emp.last_name].filter(Boolean).join(' ')}</option>
                        ))}
                    </select>
                    <select className="form-select" value={filters.sortBy} onChange={(e) => setFilters((p) => ({ ...p, sortBy: e.target.value }))}>
                        <option value="title">Title</option>
                        <option value="target_date">Target Date</option>
                        <option value="status">Status</option>
                        <option value="weight">Weight</option>
                    </select>
                    <select className="form-select" value={filters.sortOrder} onChange={(e) => setFilters((p) => ({ ...p, sortOrder: e.target.value }))}>
                        <option value="asc">Ascending</option>
                        <option value="desc">Descending</option>
                    </select>
                </form>
                <a href="/performance-goals/create" className="btn btn-primary"><i className="bi bi-plus-lg me-1"></i>Add Goal</a>
            </div>

            <div className="page-card">
                <div className="table-responsive">
                    <table className="table">
                        <thead>
                            <tr>
                                <th>Employee</th>
                                <SortableThPartial column="title" label="Title" currentSort={filters.sortBy} currentOrder={filters.sortOrder} onSortChange={onSortChange} />
                                <SortableThPartial column="target_date" label="Target Date" currentSort={filters.sortBy} currentOrder={filters.sortOrder} onSortChange={onSortChange} />
                                <SortableThPartial column="status" label="Status" currentSort={filters.sortBy} currentOrder={filters.sortOrder} onSortChange={onSortChange} />
                                <SortableThPartial column="weight" label="Weight" currentSort={filters.sortBy} currentOrder={filters.sortOrder} onSortChange={onSortChange} />
                                <th className="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            {loading ? <tr><td colSpan="6" className="text-center py-4 text-muted">Loading goals...</td></tr> : null}
                            {!loading && error ? <tr><td colSpan="6" className="text-center py-4 text-danger">{error}</td></tr> : null}
                            {!loading && !error && filtered.length === 0 ? <tr><td colSpan="6" className="text-center py-4 text-muted">No performance goals found.</td></tr> : null}
                            {!loading && !error ? filtered.map((goal) => (
                                <tr key={goal.id}>
                                    <td>{employeeMap.get(String(goal.employee_id)) || goal.employee?.full_name || '-'}</td>
                                    <td>{goal.title || '-'}</td>
                                    <td>{formatDate(goal.target_date)}</td>
                                    <td>{goal.status || '-'}</td>
                                    <td>{goal.weight != null ? `${goal.weight}%` : '-'}</td>
                                    <td className="text-end">
                                        <a href={`/performance-goals/${goal.id}`} className="btn btn-sm btn-outline-primary btn-action"><i className="bi bi-eye"></i></a>
                                        <a href={`/performance-goals/${goal.id}/edit`} className="btn btn-sm btn-outline-secondary btn-action"><i className="bi bi-pencil"></i></a>
                                        <button type="button" className="btn btn-sm btn-outline-danger btn-action" onClick={() => removeRow(goal)}><i className="bi bi-trash"></i></button>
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
