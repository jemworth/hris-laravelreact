import React, { useEffect, useState } from 'react';

function getIdFromPath() {
    const match = window.location.pathname.match(/\/ess\/payslips\/([^/]+)\/?$/);
    return match ? match[1] : '';
}

function formatDate(value) {
    if (!value) return '-';
    const d = new Date(value);
    if (Number.isNaN(d.getTime())) return '-';
    return d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
}

function money(v) {
    return Number(v || 0).toLocaleString('en-US', { style: 'currency', currency: 'PHP' });
}

export default function RootEssPayslipShow() {
    const id = getIdFromPath();
    const [payroll, setPayroll] = useState(null);

    useEffect(() => { document.title = 'Payslip'; }, []);
    useEffect(() => {
        const controller = new AbortController();
        async function loadPayslip() {
            if (!id) return;
            try {
                const res = await fetch(`/api/payroll/${id}`, { method: 'GET', credentials: 'same-origin', headers: { Accept: 'application/json' }, signal: controller.signal });
                if (!res.ok) throw new Error(`Load failed (${res.status})`);
                setPayroll(await res.json());
            } catch (err) {
                if (err.name !== 'AbortError') console.error(err);
            }
        }
        loadPayslip();
        return () => controller.abort();
    }, [id]);

    if (!id) return <div className="page-content"><h1>Payslip</h1><div className="alert alert-info">Missing payslip id in URL.</div></div>;

    return <div className="page-content"><h1>Payslip</h1><div className="d-flex justify-content-between align-items-center mb-3"><nav aria-label="breadcrumb"><ol className="breadcrumb mb-0"><li className="breadcrumb-item"><a href="/ess/payslips">My Payslips</a></li><li className="breadcrumb-item active">{payroll?.payroll_period?.name || 'Payslip'}</li></ol></nav><div><a href={`/ess/payslips/${id}/pdf`} className="btn btn-outline-primary btn-sm" target="_blank" rel="noreferrer"><i className="bi bi-file-earmark-pdf me-1"></i>View PDF</a><button type="button" className="btn btn-outline-secondary btn-sm ms-2" onClick={() => window.print()}><i className="bi bi-printer me-1"></i>Print</button><a href="/ess/payslips" className="btn btn-outline-secondary btn-sm ms-2">Back</a></div></div><div className="form-card card payslip-card"><div className="card-body"><div className="text-center border-bottom pb-3 mb-3"><h5 className="mb-1">PAYSLIP</h5><p className="text-muted mb-0 small">{payroll?.payroll_period?.name || '-'} | {formatDate(payroll?.payroll_period?.period_start)} - {formatDate(payroll?.payroll_period?.period_end)}</p></div><div className="row mb-3"><div className="col-md-6"><strong>Employee:</strong> {payroll?.employee?.full_name || '-'}<br /><strong>ID:</strong> {payroll?.employee?.employee_id || '-'}<br /><strong>Department:</strong> {payroll?.employee?.department?.name || '-'}<br /><strong>Position:</strong> {payroll?.employee?.position?.name || '-'}</div><div className="col-md-6 text-md-end"><strong>Pay Date:</strong> {formatDate(payroll?.payroll_period?.pay_date)}</div></div><table className="table table-sm mb-0"><thead><tr><th>Earnings</th><th className="text-end">Amount</th></tr></thead><tbody><tr><td>Gross Salary</td><td className="text-end">{money(payroll?.gross_salary)}</td></tr>{Number(payroll?.total_allowances || 0) > 0 ? <tr><td>Allowances</td><td className="text-end">{money(payroll.total_allowances)}</td></tr> : null}</tbody></table><table className="table table-sm mb-0 mt-2"><thead><tr><th>Deductions</th><th className="text-end">Amount</th></tr></thead><tbody>{Number(payroll?.sss || 0) > 0 ? <tr><td>SSS</td><td className="text-end">{money(payroll.sss)}</td></tr> : null}{Number(payroll?.philhealth || 0) > 0 ? <tr><td>PhilHealth</td><td className="text-end">{money(payroll.philhealth)}</td></tr> : null}{Number(payroll?.pagibig || 0) > 0 ? <tr><td>Pag-IBIG</td><td className="text-end">{money(payroll.pagibig)}</td></tr> : null}{Number(payroll?.tax || 0) > 0 ? <tr><td>Tax</td><td className="text-end">{money(payroll.tax)}</td></tr> : null}{Number(payroll?.total_deductions || 0) > 0 ? <tr><td>Other Deductions</td><td className="text-end">{money(payroll.total_deductions)}</td></tr> : null}</tbody></table><div className="border-top pt-3 mt-3"><div className="d-flex justify-content-between align-items-center"><strong>NET SALARY</strong><strong className="fs-5">{money(payroll?.net_salary)}</strong></div></div></div></div></div>;
}
