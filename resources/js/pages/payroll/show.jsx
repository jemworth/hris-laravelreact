import React, { useEffect, useMemo, useState } from 'react';

function getIdsFromPath() {
    const nestedMatch = window.location.pathname.match(/\/payroll-periods\/([^/]+)\/payroll\/([^/]+)\/?$/);
    if (nestedMatch) return { payrollPeriodId: nestedMatch[1], payrollId: nestedMatch[2] };

    const plainMatch = window.location.pathname.match(/\/payroll\/([^/]+)\/?$/);
    if (plainMatch) {
        const params = new URLSearchParams(window.location.search);
        return { payrollPeriodId: params.get('payroll_period_id') || '', payrollId: plainMatch[1] };
    }

    return { payrollPeriodId: '', payrollId: '' };
}

function formatDate(value) {
    if (!value) return '-';
    const d = new Date(value);
    if (Number.isNaN(d.getTime())) return '-';
    return d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
}

function money(value) {
    const n = Number(value || 0);
    return `PHP ${n.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
}

export default function RootPayrollShow() {
    const { payrollPeriodId, payrollId } = getIdsFromPath();

    const [payroll, setPayroll] = useState(null);
    const [period, setPeriod] = useState(null);
    const [employee, setEmployee] = useState(null);

    useEffect(() => {
        document.title = 'Payslip';
    }, []);

    useEffect(() => {
        const controller = new AbortController();

        async function loadAll() {
            if (!payrollId) return;
            try {
                const requests = [
                    fetch(`/api/payroll/${payrollId}`, { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } }),
                ];

                if (payrollPeriodId) {
                    requests.push(fetch(`/api/payroll-periods/${payrollPeriodId}`, { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } }));
                }

                const [payrollRes, periodRes] = await Promise.all(requests);

                if (payrollRes.ok) {
                    const p = await payrollRes.json();
                    setPayroll(p || null);

                    if (p?.employee_id) {
                        const empRes = await fetch(`/api/employees/${p.employee_id}`, {
                            method: 'GET',
                            credentials: 'same-origin',
                            signal: controller.signal,
                            headers: { Accept: 'application/json' },
                        });
                        if (empRes.ok) {
                            const emp = await empRes.json();
                            setEmployee(emp || null);
                        }
                    }
                }

                if (periodRes?.ok) {
                    const periodPayload = await periodRes.json();
                    setPeriod(periodPayload || null);
                }
            } catch (err) {
                if (err.name !== 'AbortError') console.error(err);
            }
        }

        loadAll();
        return () => controller.abort();
    }, [payrollPeriodId, payrollId]);

    const employeeName = useMemo(() => {
        if (!employee) return payroll?.employee_id ? `Employee #${payroll.employee_id}` : '-';
        return employee.full_name || [employee.first_name, employee.middle_name, employee.last_name].filter(Boolean).join(' ') || `Employee #${employee.id}`;
    }, [employee, payroll]);

    const deductionTotal = Number(payroll?.sss || 0) + Number(payroll?.philhealth || 0) + Number(payroll?.pagibig || 0) + Number(payroll?.tax || 0) + Number(payroll?.total_deductions || 0);
    const resolvedPayrollPeriodId = payrollPeriodId || String(payroll?.payroll_period_id || '');

    return (
        <div className="page-content">
            <h1>Payslip</h1>

            <div className="d-flex justify-content-between align-items-center mb-3">
                <nav aria-label="breadcrumb">
                    <ol className="breadcrumb mb-0">
                        <li className="breadcrumb-item"><a href="/payroll-periods">Payroll Periods</a></li>
                        <li className="breadcrumb-item"><a href={`/payroll?payroll_period_id=${encodeURIComponent(resolvedPayrollPeriodId)}`}>{period?.name || `Period #${resolvedPayrollPeriodId}`}</a></li>
                        <li className="breadcrumb-item active">Payslip - {employeeName}</li>
                    </ol>
                </nav>
                <div>
                    <a href={`/payroll-periods/${resolvedPayrollPeriodId}/payroll/${payrollId}/pdf`} className="btn btn-outline-primary btn-sm" target="_blank" rel="noreferrer"><i className="bi bi-file-earmark-pdf me-1"></i>View PDF</a>
                    <button type="button" className="btn btn-outline-secondary btn-sm ms-2" onClick={() => window.print()}><i className="bi bi-printer me-1"></i>Print</button>
                    <a href={`/payroll?payroll_period_id=${encodeURIComponent(resolvedPayrollPeriodId)}`} className="btn btn-outline-secondary btn-sm ms-2">Back to List</a>
                </div>
            </div>

            <div className="form-card card payslip-card">
                <div className="card-body">
                    <div className="text-center border-bottom pb-3 mb-3">
                        <h5 className="mb-1">PAYSLIP</h5>
                        <p className="text-muted mb-0 small">
                            {period?.name || '-'} | {formatDate(period?.period_start || period?.start_date)} - {formatDate(period?.period_end || period?.end_date)}
                        </p>
                    </div>
                    <div className="row mb-3">
                        <div className="col-md-6">
                            <strong>Employee:</strong> {employeeName}<br />
                            <strong>ID:</strong> {employee?.employee_id || '-'}<br />
                            <strong>Department:</strong> {employee?.department?.name || '-'}<br />
                            <strong>Position:</strong> {employee?.position?.name || '-'}
                        </div>
                        <div className="col-md-6 text-md-end">
                            <strong>Pay Date:</strong> {formatDate(period?.pay_date)}
                        </div>
                    </div>

                    <table className="table table-sm mb-0">
                        <thead>
                            <tr><th>Earnings</th><th className="text-end">Amount</th></tr>
                        </thead>
                        <tbody>
                            <tr><td>Gross Salary</td><td className="text-end">{money(payroll?.gross_salary)}</td></tr>
                            {Number(payroll?.total_allowances || 0) > 0 ? <tr><td>Allowances</td><td className="text-end">{money(payroll?.total_allowances)}</td></tr> : null}
                        </tbody>
                    </table>

                    <table className="table table-sm mb-0 mt-2">
                        <thead>
                            <tr><th>Deductions</th><th className="text-end">Amount</th></tr>
                        </thead>
                        <tbody>
                            {Number(payroll?.sss || 0) > 0 ? <tr><td>SSS</td><td className="text-end">{money(payroll?.sss)}</td></tr> : null}
                            {Number(payroll?.philhealth || 0) > 0 ? <tr><td>PhilHealth</td><td className="text-end">{money(payroll?.philhealth)}</td></tr> : null}
                            {Number(payroll?.pagibig || 0) > 0 ? <tr><td>Pag-IBIG</td><td className="text-end">{money(payroll?.pagibig)}</td></tr> : null}
                            {Number(payroll?.tax || 0) > 0 ? <tr><td>Tax</td><td className="text-end">{money(payroll?.tax)}</td></tr> : null}
                            {Number(payroll?.total_deductions || 0) > 0 ? <tr><td>Other Deductions</td><td className="text-end">{money(payroll?.total_deductions)}</td></tr> : null}
                            {deductionTotal === 0 ? <tr><td colSpan="2" className="text-muted">No deductions.</td></tr> : null}
                        </tbody>
                    </table>

                    <div className="border-top pt-3 mt-3">
                        <div className="d-flex justify-content-between align-items-center">
                            <strong>NET SALARY</strong>
                            <strong className="fs-5">{money(payroll?.net_salary)}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    );
}
