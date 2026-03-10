import React, { useEffect, useMemo, useState } from 'react';

function readParams() {
    const params = new URLSearchParams(window.location.search);
    return {
        search: params.get('search') || '',
        sortBy: params.get('sort_by') || 'start_date',
        sortOrder: (params.get('sort_order') || 'desc').toLowerCase() === 'asc' ? 'asc' : 'desc',
        perPage: params.get('per_page') || '10',
    };
}

function formatDate(value) {
    if (!value) return '-';
    const d = new Date(value);
    if (Number.isNaN(d.getTime())) return '-';
    return d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
}

function statusClass(status) {
    const s = String(status || 'pending').toLowerCase();
    if (s === 'approved') return 'success';
    if (s === 'rejected') return 'danger';
    return 'info';
}

export default function RootEmployeeLeavesIndex() {
    const pageTitle = 'Leave Requests';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [filters, setFilters] = useState(readParams);
    const [rows, setRows] = useState([]);
    const [loading, setLoading] = useState(false);

    useEffect(() => {
        document.title = pageTitle;
    }, []);

    useEffect(() => {
        const controller = new AbortController();
        async function loadRows() {
            setLoading(true);
            try {
                const query = new URLSearchParams({
                    limit: '5000',
                    search: filters.search,
                    sort_by: filters.sortBy,
                    sort_order: filters.sortOrder,
                });
                const res = await fetch(`/api/employee-leaves?${query.toString()}`, {
                    method: 'GET',
                    credentials: 'same-origin',
                    headers: { Accept: 'application/json' },
                    signal: controller.signal,
                });
                if (!res.ok) throw new Error(`Load failed (${res.status})`);
                const payload = await res.json();
                setRows(Array.isArray(payload?.data) ? payload.data : []);
            } catch (err) {
                if (err.name !== 'AbortError') console.error(err);
            } finally {
                setLoading(false);
            }
        }
        loadRows();
        return () => controller.abort();
    }, [filters.search, filters.sortBy, filters.sortOrder]);

    const filteredRows = useMemo(() => {
        const q = filters.search.trim().toLowerCase();
        if (!q) return rows;
        return rows.filter((row) => {
            const values = [
                row?.employee?.full_name,
                row?.leave_type?.name,
                row?.status,
                row?.reason,
            ];
            return values.some((v) => String(v || '').toLowerCase().includes(q));
        });
    }, [rows, filters.search]);

    const submitAction = async (url, confirmText) => {
        if (!window.confirm(confirmText)) return;
        const body = new FormData();
        body.append('_token', csrfToken);
        try {
            const res = await fetch(url, {
                method: 'POST',
                body,
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!res.ok) throw new Error(`Request failed (${res.status})`);
            window.location.reload();
        } catch (err) {
            console.error(err);
            window.alert('Unable to process request.');
        }
    };

    const onDelete = async (id) => {
        if (!window.confirm('Delete this leave request?')) return;
        const body = new FormData();
        body.append('_token', csrfToken);
        body.append('_method', 'DELETE');
        try {
            const res = await fetch(`/employee-leaves/${id}`, {
                method: 'POST',
                body,
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!res.ok) throw new Error(`Delete failed (${res.status})`);
            setRows((prev) => prev.filter((item) => String(item.id) !== String(id)));
        } catch (err) {
            console.error(err);
            window.alert('Unable to delete leave request.');
        }
    };

    return (
        <div className="page-content">
            <h1>{pageTitle}</h1>
            <div className="page-toolbar">
                <form
                    action="/employee-leaves"
                    method="GET"
                    className="toolbar-filters d-flex gap-2 align-items-center flex-wrap"
                    onSubmit={(e) => {
                        e.preventDefault();
                        const params = new URLSearchParams();
                        if (filters.search) params.set('search', filters.search);
                        params.set('sort_by', filters.sortBy);
                        params.set('sort_order', filters.sortOrder);
                        window.history.replaceState({}, '', `/employee-leaves?${params.toString()}`);
                    }}
                >
                    <input type="text" className="form-control" placeholder="Search employee..." value={filters.search} onChange={(e) => setFilters((p) => ({ ...p, search: e.target.value }))} />
                    <select className="form-select" value={filters.sortBy} onChange={(e) => setFilters((p) => ({ ...p, sortBy: e.target.value }))}>
                        <option value="start_date">Start Date</option>
                        <option value="end_date">End Date</option>
                        <option value="days">Days</option>
                        <option value="status">Status</option>
                    </select>
                    <select className="form-select" value={filters.sortOrder} onChange={(e) => setFilters((p) => ({ ...p, sortOrder: e.target.value }))}>
                        <option value="desc">Desc</option>
                        <option value="asc">Asc</option>
                    </select>
                </form>
                <a href="/employee-leaves/create" className="btn btn-primary"><i className="bi bi-plus-lg me-1"></i>Add Leave Request</a>
            </div>

            <div className="page-card">
                <div className="table-responsive">
                    <table className="table">
                        <thead>
                            <tr>
                                <th>Employee</th>
                                <th>Leave Type</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Days</th>
                                <th>Status</th>
                                <th className="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            {loading ? <tr><td colSpan="7" className="text-center py-4 text-muted">Loading leave requests...</td></tr> : null}
                            {!loading && filteredRows.length === 0 ? <tr><td colSpan="7" className="text-center py-4 text-muted">No leave requests found.</td></tr> : null}
                            {!loading ? filteredRows.map((leave) => (
                                <tr key={leave.id}>
                                    <td>{leave?.employee?.full_name || '-'}</td>
                                    <td>{leave?.leave_type?.name || '-'}</td>
                                    <td>{formatDate(leave.start_date)}</td>
                                    <td>{formatDate(leave.end_date)}</td>
                                    <td>{leave.days ?? '-'}</td>
                                    <td><span className={`badge bg-${statusClass(leave.status)}`}>{String(leave.status || 'pending')}</span></td>
                                    <td className="text-end">
                                        {String(leave.status || '').toLowerCase() === 'pending' ? (
                                            <>
                                                <button type="button" className="btn btn-sm btn-outline-success btn-action" title="Approve" onClick={() => submitAction(`/employee-leaves/${leave.id}/approve`, 'Approve this leave request?')}><i className="bi bi-check-lg"></i></button>
                                                <button type="button" className="btn btn-sm btn-outline-danger btn-action" title="Reject" onClick={() => submitAction(`/employee-leaves/${leave.id}/reject`, 'Reject this leave request?')}><i className="bi bi-x-lg"></i></button>
                                            </>
                                        ) : null}
                                        <a href={`/employee-leaves/${leave.id}`} className="btn btn-sm btn-outline-primary btn-action"><i className="bi bi-eye"></i></a>
                                        <a href={`/employee-leaves/${leave.id}/edit`} className="btn btn-sm btn-outline-secondary btn-action"><i className="bi bi-pencil"></i></a>
                                        <button type="button" className="btn btn-sm btn-outline-danger btn-action" onClick={() => onDelete(leave.id)}><i className="bi bi-trash"></i></button>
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
