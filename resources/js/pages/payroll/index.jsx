import React, { useEffect, useMemo, useState } from 'react';

function getPayrollPeriodIdFromPathOrSearch() {
    const pathMatch = window.location.pathname.match(/\/payroll-periods\/([^/]+)\/payroll\/?$/);
    if (pathMatch?.[1]) return pathMatch[1];
    const params = new URLSearchParams(window.location.search);
    return params.get('payroll_period_id') || '';
}

function money(value) {
    const n = Number(value || 0);
    return `PHP ${n.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
}

export default function RootPayrollIndex() {
    const pageTitle = 'Payroll';
    const payrollPeriodId = getPayrollPeriodIdFromPathOrSearch();
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    const [period, setPeriod] = useState(null);
    const [periods, setPeriods] = useState([]);
    const [selectedPeriodId, setSelectedPeriodId] = useState('');
    const [payrolls, setPayrolls] = useState([]);
    const [employees, setEmployees] = useState([]);
    const [loading, setLoading] = useState(false);

    useEffect(() => {
        document.title = pageTitle;
    }, []);

    useEffect(() => {
        const controller = new AbortController();

        async function loadAll() {
            if (!payrollPeriodId) return;
            setLoading(true);
            try {
                const [periodRes, payrollRes, employeeRes] = await Promise.all([
                    fetch(`/api/payroll-periods/${payrollPeriodId}`, { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } }),
                    fetch('/api/payroll?limit=10000', { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } }),
                    fetch('/api/employees?limit=5000', { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } }),
                ]);

                if (periodRes.ok) {
                    const p = await periodRes.json();
                    setPeriod(p || null);
                }

                if (payrollRes.ok) {
                    const p = await payrollRes.json();
                    const rows = Array.isArray(p?.data) ? p.data : [];
                    setPayrolls(rows.filter((row) => String(row.payroll_period_id) === String(payrollPeriodId)));
                }

                if (employeeRes.ok) {
                    const e = await employeeRes.json();
                    setEmployees(Array.isArray(e?.data) ? e.data : []);
                }
            } catch (err) {
                if (err.name !== 'AbortError') console.error(err);
            } finally {
                setLoading(false);
            }
        }

        loadAll();
        return () => controller.abort();
    }, [payrollPeriodId]);

    useEffect(() => {
        const controller = new AbortController();

        async function loadPeriods() {
            if (payrollPeriodId) return;
            try {
                const res = await fetch('/api/payroll-periods?limit=200', {
                    method: 'GET',
                    credentials: 'same-origin',
                    signal: controller.signal,
                    headers: { Accept: 'application/json' },
                });
                if (!res.ok) return;
                const payload = await res.json();
                const rows = Array.isArray(payload?.data) ? payload.data : [];
                setPeriods(rows);
                if (rows.length > 0) {
                    setSelectedPeriodId(String(rows[0].id));
                }
            } catch (err) {
                if (err.name !== 'AbortError') console.error(err);
            }
        }

        loadPeriods();
        return () => controller.abort();
    }, [payrollPeriodId]);

    const employeeMap = useMemo(() => {
        const map = new Map();
        employees.forEach((employee) => {
            const fullName = employee.full_name || [employee.first_name, employee.middle_name, employee.last_name].filter(Boolean).join(' ');
            map.set(String(employee.id), {
                name: fullName || `Employee #${employee.id}`,
                employee_id: employee.employee_id || employee.id,
            });
        });
        return map;
    }, [employees]);

    const onGenerate = async () => {
        if (!payrollPeriodId) return;
        if (!window.confirm('Generate payroll for this period?')) return;

        const payload = new FormData();
        payload.append('_token', csrfToken);

        try {
            const res = await fetch(`/payroll-periods/${payrollPeriodId}/generate`, {
                method: 'POST',
                body: payload,
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!res.ok) throw new Error(`Generate failed (${res.status})`);
            window.location.reload();
        } catch (err) {
            console.error(err);
            window.alert('Unable to generate payroll.');
        }
    };

    if (!payrollPeriodId) {
        return (
            <div className="page-content">
                <h1>{pageTitle}</h1>
                <div className="page-card" style={{ maxWidth: 700 }}>
                    <div className="card-header">Select Payroll Period</div>
                    <div className="card-body">
                        <p className="text-muted">Choose a payroll period to manage and generate payroll records.</p>
                        <div className="d-flex gap-2 align-items-end flex-wrap">
                            <div className="flex-grow-1" style={{ minWidth: 280 }}>
                                <label htmlFor="payroll_period_picker" className="form-label">Payroll Period</label>
                                <select
                                    id="payroll_period_picker"
                                    className="form-select"
                                    value={selectedPeriodId}
                                    onChange={(e) => setSelectedPeriodId(e.target.value)}
                                >
                                    {periods.length === 0 ? <option value="">No payroll periods found</option> : null}
                                    {periods.map((row) => (
                                        <option key={row.id} value={String(row.id)}>{row.name || `Period #${row.id}`}</option>
                                    ))}
                                </select>
                            </div>
                            <a
                                href={selectedPeriodId ? `/payroll?payroll_period_id=${selectedPeriodId}` : '/payroll-periods'}
                                className={`btn btn-primary ${selectedPeriodId ? '' : 'disabled'}`}
                            >
                                Open Payroll
                            </a>
                            <a href="/payroll-periods" className="btn btn-outline-secondary">Back to Payroll Periods</a>
                        </div>
                    </div>
                </div>
            </div>
        );
    }

    return (
        <div className="page-content">
            <h1>{`${pageTitle}${period?.name ? ` - ${period.name}` : ''}`}</h1>

            <div className="d-flex justify-content-between align-items-center mb-3">
                <nav aria-label="breadcrumb">
                    <ol className="breadcrumb mb-0">
                        <li className="breadcrumb-item"><a href="/payroll-periods">Payroll Periods</a></li>
                        <li className="breadcrumb-item"><a href={`/payroll-periods/${payrollPeriodId}`}>{period?.name || `Period #${payrollPeriodId}`}</a></li>
                        <li className="breadcrumb-item active">Payroll List</li>
                    </ol>
                </nav>
                <div className="d-flex gap-2">
                    <button type="button" className="btn btn-success btn-sm" onClick={onGenerate}><i className="bi bi-gear me-1"></i>Generate Payroll</button>
                    <a href={`/payroll-periods/${payrollPeriodId}`} className="btn btn-outline-secondary btn-sm">Back to Period</a>
                </div>
            </div>

            <div className="page-card">
                <div className="table-responsive">
                    <table className="table">
                        <thead>
                            <tr>
                                <th>Employee</th>
                                <th>Employee ID</th>
                                <th>Gross Salary</th>
                                <th>Allowances</th>
                                <th>Deductions</th>
                                <th>Net Salary</th>
                                <th className="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            {loading ? <tr><td colSpan="7" className="text-center py-4 text-muted">Loading payroll records...</td></tr> : null}
                            {!loading && payrolls.length === 0 ? <tr><td colSpan="7" className="text-center py-4 text-muted">No payroll records. Click Generate Payroll to create records.</td></tr> : null}
                            {!loading ? payrolls.map((p) => {
                                const emp = employeeMap.get(String(p.employee_id));
                                const deductions = Number(p.sss || 0) + Number(p.philhealth || 0) + Number(p.pagibig || 0) + Number(p.tax || 0) + Number(p.total_deductions || 0);
                                return (
                                    <tr key={p.id}>
                                        <td>{emp?.name || '-'}</td>
                                        <td>{emp?.employee_id || '-'}</td>
                                        <td>{money(p.gross_salary)}</td>
                                        <td>{money(p.total_allowances)}</td>
                                        <td>{money(deductions)}</td>
                                        <td>{money(p.net_salary)}</td>
                                        <td className="text-end">
                                            <a href={`/payroll/${p.id}?payroll_period_id=${encodeURIComponent(payrollPeriodId)}`} className="btn btn-sm btn-outline-primary btn-action"><i className="bi bi-receipt"></i> Payslip</a>
                                            <a href={`/payroll-periods/${payrollPeriodId}/payroll/${p.id}/pdf`} className="btn btn-sm btn-outline-secondary btn-action" target="_blank" rel="noreferrer"><i className="bi bi-file-earmark-pdf"></i> PDF</a>
                                        </td>
                                    </tr>
                                );
                            }) : null}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    );
}
