import React, { useEffect, useMemo, useState } from 'react';

function getInitialFilters() {
    const params = new URLSearchParams(window.location.search);
    const currentYear = new Date().getFullYear();
    return {
        search: params.get('search') || '',
        sortBy: params.get('sort_by') || 'year',
        sortOrder: params.get('sort_order') || 'desc',
        employeeId: params.get('employee_id') || '',
        year: params.get('year') || '',
        initializeYear: String(currentYear),
    };
}

export default function RootLeaveBalancesIndex() {
    const pageTitle = 'Leave Balances';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    const [rows, setRows] = useState([]);
    const [employees, setEmployees] = useState([]);
    const [leaveTypes, setLeaveTypes] = useState([]);
    const [loading, setLoading] = useState(false);
    const [error, setError] = useState('');
    const [filters, setFilters] = useState(getInitialFilters);

    useEffect(() => {
        document.title = pageTitle;
    }, []);

    useEffect(() => {
        const controller = new AbortController();
        async function loadAll() {
            setLoading(true);
            setError('');
            try {
                const [balanceRes, employeeRes, typeRes] = await Promise.all([
                    fetch('/api/leave-balances?limit=5000', { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } }),
                    fetch('/api/employees?limit=5000', { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } }),
                    fetch('/api/leave-types?limit=1000', { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } }),
                ]);

                if (!balanceRes.ok) throw new Error(`Balance load failed (${balanceRes.status})`);
                if (!employeeRes.ok) throw new Error(`Employee load failed (${employeeRes.status})`);
                if (!typeRes.ok) throw new Error(`Leave type load failed (${typeRes.status})`);

                const balancesPayload = await balanceRes.json();
                const employeesPayload = await employeeRes.json();
                const typesPayload = await typeRes.json();

                setRows(Array.isArray(balancesPayload?.data) ? balancesPayload.data : []);
                setEmployees(Array.isArray(employeesPayload?.data) ? employeesPayload.data : []);
                setLeaveTypes(Array.isArray(typesPayload?.data) ? typesPayload.data : []);
            } catch (err) {
                if (err.name !== 'AbortError') {
                    console.error(err);
                    setError('Unable to load leave balances.');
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

    const leaveTypeMap = useMemo(() => {
        const map = new Map();
        leaveTypes.forEach((type) => map.set(String(type.id), type.name || `Leave Type #${type.id}`));
        return map;
    }, [leaveTypes]);

    const filtered = useMemo(() => {
        const query = filters.search.trim().toLowerCase();
        const allowedSort = ['year', 'entitled', 'used', 'balance'];
        const sortBy = allowedSort.includes(filters.sortBy) ? filters.sortBy : 'year';
        const sortOrder = filters.sortOrder === 'asc' ? 'asc' : 'desc';

        const data = rows.filter((item) => {
            if (filters.employeeId && String(item.employee_id) !== String(filters.employeeId)) return false;
            if (filters.year && String(item.year) !== String(filters.year)) return false;
            if (!query) return true;
            const employeeName = employeeMap.get(String(item.employee_id)) || '';
            const leaveTypeName = leaveTypeMap.get(String(item.leave_type_id)) || '';
            const haystack = [employeeName, leaveTypeName, item.year].filter(Boolean).join(' ').toLowerCase();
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
    }, [rows, employeeMap, leaveTypeMap, filters]);

    const onApply = (e) => {
        e.preventDefault();
        const params = new URLSearchParams();
        if (filters.search) params.set('search', filters.search);
        if (filters.employeeId) params.set('employee_id', filters.employeeId);
        if (filters.year) params.set('year', filters.year);
        params.set('sort_by', filters.sortBy);
        params.set('sort_order', filters.sortOrder);
        window.history.replaceState({}, '', `/leave-balances?${params.toString()}`);
    };

    const onInitialize = async () => {
        if (!window.confirm(`Initialize leave balances for all employees for ${filters.initializeYear}?`)) return;
        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('year', filters.initializeYear || String(new Date().getFullYear()));

        try {
            const res = await fetch('/leave-balances/initialize', {
                method: 'POST',
                body: payload,
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!res.ok) throw new Error(`Initialize failed (${res.status})`);
            window.location.reload();
        } catch (err) {
            console.error(err);
            window.alert('Unable to initialize leave balances.');
        }
    };

    const years = [];
    const nowYear = new Date().getFullYear();
    for (let y = nowYear; y >= nowYear - 3; y -= 1) years.push(String(y));

    return (
        <div className="page-content">
            <h1>{pageTitle}</h1>

            <div className="page-toolbar">
                <form action="/leave-balances" method="GET" onSubmit={onApply} className="toolbar-filters d-flex gap-2 flex-wrap align-items-center">
                    <input type="text" className="form-control" placeholder="Search employee/year/leave type..." value={filters.search} onChange={(e) => setFilters((p) => ({ ...p, search: e.target.value }))} />
                    <select className="form-select" style={{ maxWidth: 220 }} value={filters.employeeId} onChange={(e) => setFilters((p) => ({ ...p, employeeId: e.target.value }))}>
                        <option value="">All Employees</option>
                        {employees.map((emp) => <option key={emp.id} value={emp.id}>{employeeMap.get(String(emp.id))}</option>)}
                    </select>
                    <select className="form-select" style={{ maxWidth: 120 }} value={filters.year} onChange={(e) => setFilters((p) => ({ ...p, year: e.target.value }))}>
                        <option value="">All Years</option>
                        {years.map((year) => <option key={year} value={year}>{year}</option>)}
                    </select>
                    <select className="form-select" value={filters.sortBy} onChange={(e) => setFilters((p) => ({ ...p, sortBy: e.target.value }))}>
                        <option value="year">Year</option>
                        <option value="entitled">Entitled</option>
                        <option value="used">Used</option>
                        <option value="balance">Balance</option>
                    </select>
                    <select className="form-select" value={filters.sortOrder} onChange={(e) => setFilters((p) => ({ ...p, sortOrder: e.target.value }))}>
                        <option value="desc">Descending</option>
                        <option value="asc">Ascending</option>
                    </select>
                    <button type="submit" className="btn btn-outline-secondary"><i className="bi bi-filter"></i></button>
                </form>
                <button type="button" className="btn btn-outline-primary" onClick={onInitialize}>Initialize {filters.initializeYear}</button>
            </div>

            <div className="page-card">
                <div className="table-responsive">
                    <table className="table">
                        <thead>
                            <tr>
                                <th>Employee</th>
                                <th>Leave Type</th>
                                <th>Year</th>
                                <th>Entitled</th>
                                <th>Used</th>
                                <th>Balance</th>
                                <th>Carried Over</th>
                                <th className="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            {loading ? <tr><td colSpan="8" className="text-center py-4 text-muted">Loading leave balances...</td></tr> : null}
                            {!loading && error ? <tr><td colSpan="8" className="text-center py-4 text-danger">{error}</td></tr> : null}
                            {!loading && !error && filtered.length === 0 ? <tr><td colSpan="8" className="text-center py-4 text-muted">No leave balances found. Use Initialize to create balances for all employees.</td></tr> : null}
                            {!loading && !error ? filtered.map((lb) => (
                                <tr key={lb.id}>
                                    <td>{employeeMap.get(String(lb.employee_id)) || '-'}</td>
                                    <td>{leaveTypeMap.get(String(lb.leave_type_id)) || '-'}</td>
                                    <td>{lb.year || '-'}</td>
                                    <td>{Number(lb.entitled || 0).toFixed(1)}</td>
                                    <td>{Number(lb.used || 0).toFixed(1)}</td>
                                    <td>{Number(lb.balance || 0).toFixed(1)}</td>
                                    <td>{Number(lb.carried_over || 0).toFixed(1)}</td>
                                    <td className="text-end"><a href={`/leave-balances/${lb.id}/edit`} className="btn btn-sm btn-outline-secondary btn-action"><i className="bi bi-pencil"></i></a></td>
                                </tr>
                            )) : null}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    );
}
