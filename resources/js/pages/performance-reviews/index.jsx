import React, { useEffect, useMemo, useState } from 'react';

function getFilters() {
    const params = new URLSearchParams(window.location.search);
    return {
        search: params.get('search') || '',
        employeeId: params.get('employee_id') || '',
        sortBy: params.get('sort_by') || 'review_date',
        sortOrder: params.get('sort_order') || 'desc',
    };
}

function formatDate(value) {
    if (!value) return '-';
    const d = new Date(value);
    if (Number.isNaN(d.getTime())) return '-';
    return d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
}

export default function RootPerformanceReviewsIndex() {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [rows, setRows] = useState([]);
    const [employees, setEmployees] = useState([]);
    const [loading, setLoading] = useState(false);
    const [error, setError] = useState('');
    const [filters, setFilters] = useState(getFilters);

    useEffect(() => {
        document.title = 'Performance Reviews';
    }, []);

    useEffect(() => {
        const controller = new AbortController();
        async function loadAll() {
            setLoading(true);
            setError('');
            try {
                const [reviewsRes, empRes] = await Promise.all([
                    fetch('/api/performance-reviews?limit=2000', { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } }),
                    fetch('/api/employees?limit=5000', { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } }),
                ]);
                if (!reviewsRes.ok) throw new Error(`Reviews load failed (${reviewsRes.status})`);
                const reviewsPayload = await reviewsRes.json();
                setRows(Array.isArray(reviewsPayload?.data) ? reviewsPayload.data : []);

                if (empRes.ok) {
                    const empPayload = await empRes.json();
                    setEmployees(Array.isArray(empPayload?.data) ? empPayload.data : []);
                }
            } catch (err) {
                if (err.name !== 'AbortError') {
                    console.error(err);
                    setError('Unable to load performance reviews.');
                }
            } finally {
                setLoading(false);
            }
        }
        loadAll();
        return () => controller.abort();
    }, []);

    const employeeMap = useMemo(() => {
        const map = new Map();
        employees.forEach((emp) => {
            const fullName = emp.full_name || [emp.first_name, emp.middle_name, emp.last_name].filter(Boolean).join(' ');
            map.set(String(emp.id), fullName || `Employee #${emp.id}`);
        });
        return map;
    }, [employees]);

    const sortedFiltered = useMemo(() => {
        const query = filters.search.trim().toLowerCase();
        const sortBy = ['review_date', 'review_period', 'overall_rating', 'status'].includes(filters.sortBy) ? filters.sortBy : 'review_date';
        const sortOrder = filters.sortOrder === 'asc' ? 'asc' : 'desc';

        const data = rows.filter((r) => {
            if (filters.employeeId && String(r.employee_id) !== String(filters.employeeId)) return false;
            if (!query) return true;
            const employeeName = employeeMap.get(String(r.employee_id)) || '';
            const haystack = [employeeName, r.review_period, r.status, r.overall_rating, r.review_date].filter(Boolean).join(' ').toLowerCase();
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

    const onApply = (e) => {
        e.preventDefault();
        const params = new URLSearchParams();
        if (filters.search) params.set('search', filters.search);
        if (filters.employeeId) params.set('employee_id', filters.employeeId);
        params.set('sort_by', filters.sortBy);
        params.set('sort_order', filters.sortOrder);
        window.history.replaceState({}, '', `/performance-reviews?${params.toString()}`);
    };

    const onDelete = async (item) => {
        if (!item?.id) return;
        if (!window.confirm('Delete this review?')) return;
        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('_method', 'DELETE');

        try {
            const res = await fetch(`/performance-reviews/${item.id}`, {
                method: 'POST',
                body: payload,
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!res.ok) throw new Error(`Delete failed (${res.status})`);
            setRows((prev) => prev.filter((r) => r.id !== item.id));
        } catch (err) {
            console.error(err);
            window.alert('Unable to delete review.');
        }
    };

    return (
        <div className="page-content">
            <h1>Performance Reviews</h1>
            <div className="page-toolbar">
                <form action="/performance-reviews" method="GET" onSubmit={onApply} className="toolbar-filters d-flex gap-2 align-items-center flex-wrap">
                    <input type="text" className="form-control" placeholder="Search..." value={filters.search} onChange={(e) => setFilters((p) => ({ ...p, search: e.target.value }))} />
                    <select className="form-select" style={{ maxWidth: '220px' }} value={filters.employeeId} onChange={(e) => setFilters((p) => ({ ...p, employeeId: e.target.value }))}>
                        <option value="">All Employees</option>
                        {employees.map((emp) => <option key={emp.id} value={emp.id}>{employeeMap.get(String(emp.id))}</option>)}
                    </select>
                    <select className="form-select" value={filters.sortBy} onChange={(e) => setFilters((p) => ({ ...p, sortBy: e.target.value }))}>
                        <option value="review_date">Review Date</option>
                        <option value="review_period">Review Period</option>
                        <option value="overall_rating">Rating</option>
                        <option value="status">Status</option>
                    </select>
                    <select className="form-select" value={filters.sortOrder} onChange={(e) => setFilters((p) => ({ ...p, sortOrder: e.target.value }))}>
                        <option value="desc">Descending</option>
                        <option value="asc">Ascending</option>
                    </select>
                    <button type="submit" className="btn btn-outline-secondary"><i className="bi bi-filter"></i></button>
                </form>
                <a href="/performance-reviews/create" className="btn btn-primary"><i className="bi bi-plus-lg me-1"></i>Add Review</a>
            </div>

            <div className="page-card">
                <div className="table-responsive">
                    <table className="table">
                        <thead>
                            <tr>
                                <th>Employee</th>
                                <th>Review Period</th>
                                <th>Review Date</th>
                                <th>Rating</th>
                                <th>Status</th>
                                <th className="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            {loading ? <tr><td colSpan="6" className="text-center py-4 text-muted">Loading reviews...</td></tr> : null}
                            {!loading && error ? <tr><td colSpan="6" className="text-center py-4 text-danger">{error}</td></tr> : null}
                            {!loading && !error && sortedFiltered.length === 0 ? <tr><td colSpan="6" className="text-center py-4 text-muted">No performance reviews found.</td></tr> : null}
                            {!loading && !error ? sortedFiltered.map((review) => (
                                <tr key={review.id}>
                                    <td>{employeeMap.get(String(review.employee_id)) || review.employee?.full_name || '-'}</td>
                                    <td>{review.review_period || '-'}</td>
                                    <td>{formatDate(review.review_date)}</td>
                                    <td>{review.overall_rating != null ? `${Number(review.overall_rating).toFixed(1)}/5` : '-'}</td>
                                    <td><span className={`badge bg-${String(review.status || '').toLowerCase() === 'completed' ? 'success' : 'secondary'}`}>{review.status || 'Draft'}</span></td>
                                    <td className="text-end">
                                        <a href={`/performance-reviews/${review.id}`} className="btn btn-sm btn-outline-primary btn-action"><i className="bi bi-eye"></i></a>
                                        <a href={`/performance-reviews/${review.id}/edit`} className="btn btn-sm btn-outline-secondary btn-action"><i className="bi bi-pencil"></i></a>
                                        <button type="button" className="btn btn-sm btn-outline-danger btn-action" onClick={() => onDelete(review)}><i className="bi bi-trash"></i></button>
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
