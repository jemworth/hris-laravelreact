import React, { useEffect, useMemo, useState } from 'react';

export default function RootDtrIndex() {
    const pageTitle = 'Daily Time Record (DTR)';
    const params = new URLSearchParams(window.location.search);
    const initialPeriod = params.get('period_id') || '';
    const initialSearch = params.get('search') || '';

    const [periods, setPeriods] = useState([]);
    const [selectedPeriodId, setSelectedPeriodId] = useState(initialPeriod);
    const [employees, setEmployees] = useState([]);
    const [search, setSearch] = useState(initialSearch);
    const [loading, setLoading] = useState(false);

    useEffect(() => {
        document.title = pageTitle;
    }, []);

    useEffect(() => {
        const controller = new AbortController();
        async function loadBase() {
            setLoading(true);
            try {
                const [periodsRes, employeesRes] = await Promise.all([
                    fetch('/api/payroll-periods?limit=50', { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } }),
                    fetch('/api/employees?limit=2000', { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } }),
                ]);

                if (periodsRes.ok) {
                    const p = await periodsRes.json();
                    const periodRows = Array.isArray(p?.data) ? p.data : [];
                    setPeriods(periodRows);
                    if (!selectedPeriodId && periodRows[0]?.id) {
                        setSelectedPeriodId(String(periodRows[0].id));
                    }
                }

                if (employeesRes.ok) {
                    const e = await employeesRes.json();
                    const employeeRows = Array.isArray(e?.data) ? e.data : [];
                    setEmployees(employeeRows);
                }
            } catch (err) {
                if (err.name !== 'AbortError') console.error(err);
            } finally {
                setLoading(false);
            }
        }
        loadBase();
        return () => controller.abort();
    }, []);

    const visibleEmployees = useMemo(() => {
        const q = search.trim().toLowerCase();
        if (!q) return employees;
        return employees.filter((emp) => {
            const fullName = emp.full_name || [emp.first_name, emp.middle_name, emp.last_name].filter(Boolean).join(' ');
            const haystack = [fullName, emp.first_name, emp.last_name, emp.employee_id].filter(Boolean).join(' ').toLowerCase();
            return haystack.includes(q);
        });
    }, [employees, search]);

    const selectedPeriod = useMemo(() => periods.find((p) => String(p.id) === String(selectedPeriodId)) || null, [periods, selectedPeriodId]);

    const onPeriodChange = (value) => {
        setSelectedPeriodId(value);
        const q = new URLSearchParams(window.location.search);
        q.set('period_id', value || '');
        if (search) q.set('search', search);
        window.history.replaceState({}, '', `/dtr?${q.toString()}`);
    };

    const onSearchSubmit = (e) => {
        e.preventDefault();
        const q = new URLSearchParams(window.location.search);
        if (selectedPeriodId) q.set('period_id', selectedPeriodId);
        if (search) q.set('search', search);
        else q.delete('search');
        window.history.replaceState({}, '', `/dtr?${q.toString()}`);
    };

    return (
        <div className="page-content">
            <h1>{pageTitle}</h1>

            <div className="page-toolbar mb-3">
                <a href="/payroll-periods" className="btn btn-outline-secondary"><i className="bi bi-arrow-left me-1"></i> Payroll Periods</a>
            </div>

            <div className="card page-card mb-3">
                <div className="card-header">Select Payroll Period</div>
                <div className="card-body">
                    <form method="GET" action="/dtr" className="row g-3 align-items-end" onSubmit={onSearchSubmit}>
                        <div className="col-md-4">
                            <label className="form-label">Payroll Period</label>
                            <select name="period_id" className="form-select" value={selectedPeriodId} onChange={(e) => onPeriodChange(e.target.value)}>
                                {periods.map((p) => {
                                    const label = [p.start_date || p.period_start, p.end_date || p.period_end].filter(Boolean).join(' - ') || `Period #${p.id}`;
                                    return <option key={p.id} value={p.id}>{label}{p.name ? ` (${p.name})` : ''}</option>;
                                })}
                            </select>
                        </div>
                        <div className="col-md-4">
                            <label className="form-label">Search Employee</label>
                            <input type="text" name="search" className="form-control" placeholder="Name or last name..." value={search} onChange={(e) => setSearch(e.target.value)} />
                        </div>
                        <div className="col-md-4">
                            <button type="submit" className="btn btn-primary"><i className="bi bi-search me-1"></i> Search</button>
                        </div>
                    </form>
                </div>
            </div>

            {selectedPeriod ? (
                <div className="card page-card">
                    <div className="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <span>DTR for selected period</span>
                        <a href={`/dtr/pdf-all/${selectedPeriod.id}`} className="btn btn-primary" target="_blank" rel="noreferrer">
                            <i className="bi bi-printer me-1"></i> Print All DTR
                        </a>
                    </div>
                    <div className="table-responsive">
                        <table className="table table-hover mb-0">
                            <thead className="table-light"><tr><th>#</th><th>Employee</th><th>Position</th><th>Actions</th></tr></thead>
                            <tbody>
                                {loading ? <tr><td colSpan="4" className="text-center text-muted py-4">Loading...</td></tr> : null}
                                {!loading && visibleEmployees.length === 0 ? <tr><td colSpan="4" className="text-center text-muted py-4">No employees found.</td></tr> : null}
                                {!loading ? visibleEmployees.map((emp) => {
                                    const fullName = emp.full_name || [emp.first_name, emp.middle_name, emp.last_name].filter(Boolean).join(' ') || `Employee #${emp.id}`;
                                    return (
                                        <tr key={emp.id}>
                                            <td>{emp.id}</td>
                                            <td>{fullName}</td>
                                            <td>{emp.position?.name || '-'}</td>
                                            <td>
                                                <a href={`/dtr/${emp.id}/pdf/${selectedPeriod.id}`} className="btn btn-sm btn-outline-primary" target="_blank" rel="noreferrer">
                                                    <i className="bi bi-file-earmark-pdf me-1"></i> View PDF
                                                </a>
                                            </td>
                                        </tr>
                                    );
                                }) : null}
                            </tbody>
                        </table>
                    </div>
                </div>
            ) : (
                <div className="alert alert-info">No payroll periods available. Create a payroll period first.</div>
            )}
        </div>
    );
}
