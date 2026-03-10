import React, { useEffect, useMemo, useState } from 'react';
import SearchInputPartial from '../../components/search-input';
import SortableThPartial from '../../components/sortable-th';

function getInitialFilters() {
    const params = new URLSearchParams(window.location.search);
    return {
        search: params.get('search') || '',
        departmentId: params.get('department_id') || '',
        sortBy: params.get('sort_by') || 'name',
        sortOrder: params.get('sort_order') || 'asc',
    };
}

export default function RootPositionsIndex() {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [rows, setRows] = useState([]);
    const [departments, setDepartments] = useState([]);
    const [filters, setFilters] = useState(getInitialFilters);
    const [loading, setLoading] = useState(false);

    useEffect(() => {
        document.title = 'Positions';
    }, []);

    useEffect(() => {
        const controller = new AbortController();
        async function loadAll() {
            setLoading(true);
            try {
                const [positionsRes, departmentsRes] = await Promise.all([
                    fetch('/api/positions?limit=2000', { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } }),
                    fetch('/api/departments?limit=5000', { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } }),
                ]);
                if (!positionsRes.ok) throw new Error(`Positions load failed (${positionsRes.status})`);
                const positionsPayload = await positionsRes.json();
                setRows(Array.isArray(positionsPayload?.data) ? positionsPayload.data : []);
                if (departmentsRes.ok) {
                    const deptPayload = await departmentsRes.json();
                    setDepartments(Array.isArray(deptPayload?.data) ? deptPayload.data : []);
                }
            } catch (err) {
                if (err.name !== 'AbortError') console.error(err);
            } finally {
                setLoading(false);
            }
        }
        loadAll();
        return () => controller.abort();
    }, []);

    const departmentMap = useMemo(() => {
        const map = new Map();
        departments.forEach((d) => map.set(String(d.id), d.name));
        return map;
    }, [departments]);

    const filtered = useMemo(() => {
        const query = filters.search.trim().toLowerCase();
        const sortBy = ['name', 'department_id', 'salary_grade', 'status'].includes(filters.sortBy) ? filters.sortBy : 'name';
        const sortOrder = filters.sortOrder === 'desc' ? 'desc' : 'asc';

        const data = rows.filter((pos) => {
            if (filters.departmentId && String(pos.department_id) !== String(filters.departmentId)) return false;
            if (!query) return true;
            const department = departmentMap.get(String(pos.department_id)) || '';
            const haystack = [pos.name, pos.description, pos.salary_grade, pos.status, department].filter(Boolean).join(' ').toLowerCase();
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
    }, [rows, filters, departmentMap]);

    const onApply = (e) => {
        e.preventDefault();
        applyUrl(filters);
    };

    const applyUrl = (next) => {
        const merged = { ...filters, ...next };
        const params = new URLSearchParams();
        if (merged.search) params.set('search', merged.search);
        if (merged.departmentId) params.set('department_id', merged.departmentId);
        params.set('sort_by', merged.sortBy);
        params.set('sort_order', merged.sortOrder);
        window.history.replaceState({}, '', `/positions?${params.toString()}`);
        setFilters(merged);
    };

    const onSortChange = (column, order) => {
        applyUrl({ sortBy: column, sortOrder: order });
    };

    const onDelete = async (row) => {
        if (!row?.id) return;
        if (!window.confirm('Delete this position?')) return;

        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('_method', 'DELETE');

        try {
            const res = await fetch(`/positions/${row.id}`, { method: 'POST', body: payload, credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            if (!res.ok) throw new Error(`Delete failed (${res.status})`);
            setRows((prev) => prev.filter((x) => x.id !== row.id));
        } catch (err) {
            console.error(err);
            window.alert('Unable to delete position.');
        }
    };

    return (
        <div className="page-content">
            <h1>Positions</h1>
            <div className="page-toolbar">
                <form action="/positions" method="GET" onSubmit={onApply} className="toolbar-filters d-flex gap-2 align-items-center flex-wrap">
                    <SearchInputPartial value={filters.search} onChange={(search) => setFilters((p) => ({ ...p, search }))} placeholder="Search positions..." />
                    <select className="form-select" style={{ maxWidth: '220px' }} value={filters.departmentId} onChange={(e) => setFilters((p) => ({ ...p, departmentId: e.target.value }))}>
                        <option value="">All Departments</option>
                        {departments.map((dept) => <option key={dept.id} value={dept.id}>{dept.name}</option>)}
                    </select>
                    <select className="form-select" value={filters.sortBy} onChange={(e) => setFilters((p) => ({ ...p, sortBy: e.target.value }))}>
                        <option value="name">Name</option>
                        <option value="department_id">Department</option>
                        <option value="salary_grade">Salary Grade</option>
                        <option value="status">Status</option>
                    </select>
                    <select className="form-select" value={filters.sortOrder} onChange={(e) => setFilters((p) => ({ ...p, sortOrder: e.target.value }))}>
                        <option value="asc">Ascending</option>
                        <option value="desc">Descending</option>
                    </select>
                </form>
                <a href="/positions/create" className="btn btn-primary"><i className="bi bi-plus-lg me-1"></i>Add Position</a>
            </div>

            <div className="page-card">
                <div className="table-responsive">
                    <table className="table">
                        <thead>
                            <tr>
                                <SortableThPartial column="name" label="Name" currentSort={filters.sortBy} currentOrder={filters.sortOrder} onSortChange={onSortChange} />
                                <SortableThPartial column="department_id" label="Department" currentSort={filters.sortBy} currentOrder={filters.sortOrder} onSortChange={onSortChange} />
                                <SortableThPartial column="salary_grade" label="Salary Grade" currentSort={filters.sortBy} currentOrder={filters.sortOrder} onSortChange={onSortChange} />
                                <SortableThPartial column="status" label="Status" currentSort={filters.sortBy} currentOrder={filters.sortOrder} onSortChange={onSortChange} />
                                <th className="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            {loading ? <tr><td colSpan="5" className="text-center py-4 text-muted">Loading positions...</td></tr> : null}
                            {!loading && filtered.length === 0 ? <tr><td colSpan="5" className="text-center py-4 text-muted">No positions found.</td></tr> : null}
                            {!loading ? filtered.map((row) => (
                                <tr key={row.id}>
                                    <td>{row.name}</td>
                                    <td>{departmentMap.get(String(row.department_id)) || row.department?.name || '-'}</td>
                                    <td>{row.salary_grade || '-'}</td>
                                    <td><span className={`badge bg-${String(row.status || '').toLowerCase() === 'active' ? 'success' : 'secondary'}`}>{row.status || 'Inactive'}</span></td>
                                    <td className="text-end">
                                        <a href={`/positions/${row.id}/edit`} className="btn btn-sm btn-outline-secondary btn-action"><i className="bi bi-pencil"></i></a>
                                        <button type="button" className="btn btn-sm btn-outline-danger btn-action" onClick={() => onDelete(row)}><i className="bi bi-trash"></i></button>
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
