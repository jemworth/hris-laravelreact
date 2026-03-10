import React, { useEffect, useMemo, useState } from 'react';
import SearchInputPartial from '../../components/search-input';
import SortableThPartial from '../../components/sortable-th';

function getInitialFilters() {
    const params = new URLSearchParams(window.location.search);
    return {
        search: params.get('search') || '',
        dateFrom: params.get('date_from') || '',
        dateTo: params.get('date_to') || '',
        sortBy: params.get('sort_by') || 'date',
        sortOrder: params.get('sort_order') || 'desc',
    };
}

function toIsoDate(value) {
    if (!value) return '';
    const date = new Date(value);
    if (Number.isNaN(date.getTime())) return '';
    return date.toISOString().slice(0, 10);
}

function formatDate(value) {
    if (!value) return '-';
    const date = new Date(value);
    if (Number.isNaN(date.getTime())) return '-';
    return date.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
}

export default function RootAttendanceIndex() {
    const pageTitle = 'Attendance';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [records, setRecords] = useState([]);
    const [employees, setEmployees] = useState([]);
    const [loading, setLoading] = useState(false);
    const [error, setError] = useState('');
    const [filters, setFilters] = useState(getInitialFilters);

    useEffect(() => {
        document.title = pageTitle;
    }, []);

    useEffect(() => {
        const controller = new AbortController();

        async function loadData() {
            setLoading(true);
            setError('');
            try {
                const [attendanceRes, employeesRes] = await Promise.all([
                    fetch('/api/attendance?limit=5000', {
                        method: 'GET',
                        credentials: 'same-origin',
                        signal: controller.signal,
                        headers: { Accept: 'application/json' },
                    }),
                    fetch('/api/employees?limit=500', {
                        method: 'GET',
                        credentials: 'same-origin',
                        signal: controller.signal,
                        headers: { Accept: 'application/json' },
                    }),
                ]);

                if (!attendanceRes.ok) throw new Error(`Attendance load failed (${attendanceRes.status})`);
                if (!employeesRes.ok) throw new Error(`Employees load failed (${employeesRes.status})`);

                const attendancePayload = await attendanceRes.json();
                const employeesPayload = await employeesRes.json();
                setRecords(Array.isArray(attendancePayload?.data) ? attendancePayload.data : []);
                setEmployees(Array.isArray(employeesPayload?.data) ? employeesPayload.data : []);
            } catch (err) {
                if (err.name !== 'AbortError') {
                    console.error(err);
                    setError('Unable to load attendance records.');
                }
            } finally {
                setLoading(false);
            }
        }

        loadData();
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

    const filteredRecords = useMemo(() => {
        const search = filters.search.trim().toLowerCase();
        const from = filters.dateFrom || '';
        const to = filters.dateTo || '';
        const sortBy = ['date', 'time_in', 'time_out', 'status'].includes(filters.sortBy) ? filters.sortBy : 'date';
        const sortOrder = filters.sortOrder === 'asc' ? 'asc' : 'desc';

        const rows = records.filter((record) => {
            const rowDate = toIsoDate(record?.date);
            if (from && rowDate && rowDate < from) return false;
            if (to && rowDate && rowDate > to) return false;

            if (search) {
                const name = employeeMap.get(String(record.employee_id)) || '';
                const haystack = [name, record.status, record.time_in, record.time_out].filter(Boolean).join(' ').toLowerCase();
                if (!haystack.includes(search)) return false;
            }

            return true;
        });

        rows.sort((a, b) => {
            const aValue = (a?.[sortBy] || '').toString().toLowerCase();
            const bValue = (b?.[sortBy] || '').toString().toLowerCase();
            if (aValue < bValue) return sortOrder === 'asc' ? -1 : 1;
            if (aValue > bValue) return sortOrder === 'asc' ? 1 : -1;
            return 0;
        });

        return rows;
    }, [records, employeeMap, filters]);

    const handleFilterChange = (e) => {
        const { name, value } = e.target;
        setFilters((prev) => ({ ...prev, [name]: value }));
    };

    const applyFiltersToUrl = (e) => {
        e.preventDefault();
        applyUrl(filters);
    };

    const applyUrl = (next) => {
        const merged = { ...filters, ...next };
        const params = new URLSearchParams();
        if (merged.search) params.set('search', merged.search);
        if (merged.dateFrom) params.set('date_from', merged.dateFrom);
        if (merged.dateTo) params.set('date_to', merged.dateTo);
        if (merged.sortBy) params.set('sort_by', merged.sortBy);
        if (merged.sortOrder) params.set('sort_order', merged.sortOrder);
        const query = params.toString();
        const nextUrl = query ? `/attendance?${query}` : '/attendance';
        window.history.replaceState({}, '', nextUrl);
        setFilters(merged);
    };

    const onSortChange = (column, order) => {
        applyUrl({ sortBy: column, sortOrder: order });
    };

    const handleDelete = async (record) => {
        if (!record?.id) return;
        if (!window.confirm('Delete this attendance record?')) return;

        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('_method', 'DELETE');

        try {
            const res = await fetch(`/attendance/${record.id}`, {
                method: 'POST',
                body: payload,
                credentials: 'same-origin',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (!res.ok) throw new Error(`Delete failed (${res.status})`);
            setRecords((prev) => prev.filter((item) => item.id !== record.id));
        } catch (err) {
            console.error(err);
            window.alert('Unable to delete attendance record.');
        }
    };

    return (
        <div className="page-content">
            <h1>{pageTitle}</h1>

            <div className="page-toolbar">
                <form action="/attendance" method="GET" onSubmit={applyFiltersToUrl} className="toolbar-filters d-flex gap-2 flex-wrap align-items-center">
                    <SearchInputPartial value={filters.search} onChange={(search) => setFilters((prev) => ({ ...prev, search }))} placeholder="Search employee..." />
                    <input type="date" name="dateFrom" value={filters.dateFrom} onChange={handleFilterChange} className="form-control input-w-150" placeholder="From" />
                    <input type="date" name="dateTo" value={filters.dateTo} onChange={handleFilterChange} className="form-control input-w-150" placeholder="To" />
                    <select name="sortBy" className="form-select" value={filters.sortBy} onChange={handleFilterChange}>
                        <option value="date">Sort by Date</option>
                        <option value="time_in">Sort by Time In</option>
                        <option value="time_out">Sort by Time Out</option>
                        <option value="status">Sort by Status</option>
                    </select>
                    <select name="sortOrder" className="form-select" value={filters.sortOrder} onChange={handleFilterChange}>
                        <option value="desc">Descending</option>
                        <option value="asc">Ascending</option>
                    </select>
                </form>
                <a href="/attendance/monthly" className="btn btn-outline-primary"><i className="bi bi-calendar3 me-1"></i>Monthly View</a>
                <a href="/attendance/create" className="btn btn-primary"><i className="bi bi-plus-lg me-1"></i>Add Attendance</a>
            </div>

            <div className="page-card">
                <div className="table-responsive">
                    <table className="table">
                        <thead>
                            <tr>
                                <th>Employee</th>
                                <SortableThPartial column="date" label="Date" currentSort={filters.sortBy} currentOrder={filters.sortOrder} onSortChange={onSortChange} />
                                <SortableThPartial column="time_in" label="Time In" currentSort={filters.sortBy} currentOrder={filters.sortOrder} onSortChange={onSortChange} />
                                <SortableThPartial column="time_out" label="Time Out" currentSort={filters.sortBy} currentOrder={filters.sortOrder} onSortChange={onSortChange} />
                                <th>Total Hours</th>
                                <SortableThPartial column="status" label="Status" currentSort={filters.sortBy} currentOrder={filters.sortOrder} onSortChange={onSortChange} />
                                <th className="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            {loading ? (
                                <tr>
                                    <td colSpan="7" className="text-center py-4 text-muted">Loading attendance records...</td>
                                </tr>
                            ) : error ? (
                                <tr>
                                    <td colSpan="7" className="text-center py-4 text-danger">{error}</td>
                                </tr>
                            ) : filteredRecords.length === 0 ? (
                                <tr>
                                    <td colSpan="7" className="text-center py-4 text-muted">No attendance records found.</td>
                                </tr>
                            ) : (
                                filteredRecords.map((record) => (
                                    <tr key={record.id}>
                                        <td>{employeeMap.get(String(record.employee_id)) || '-'}</td>
                                        <td>{formatDate(record.date)}</td>
                                        <td>{record.time_in || '-'}</td>
                                        <td>{record.time_out || '-'}</td>
                                        <td>{record.total_hours ?? '-'}</td>
                                        <td>{record.status || '-'}</td>
                                        <td className="text-end">
                                            <a href={`/attendance/${record.id}/edit`} className="btn btn-sm btn-outline-primary btn-action"><i className="bi bi-pencil"></i></a>
                                            <form action={`/attendance/${record.id}`} method="POST" className="d-inline" onSubmit={(e) => e.preventDefault()}>
                                                <input type="hidden" name="_token" value={csrfToken} />
                                                <input type="hidden" name="_method" value="DELETE" />
                                                <button type="button" className="btn btn-sm btn-outline-danger btn-action" onClick={() => handleDelete(record)}><i className="bi bi-trash"></i></button>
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
