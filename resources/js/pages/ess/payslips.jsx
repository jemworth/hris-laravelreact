import React, { useEffect, useMemo, useState } from 'react';

function formatDate(value) {
    if (!value) return '-';
    const d = new Date(value);
    if (Number.isNaN(d.getTime())) return '-';
    return d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
}

export default function RootEssPayslips() {
    const [rows, setRows] = useState([]);
    const [search, setSearch] = useState('');

    useEffect(() => { document.title = 'My Payslips'; }, []);
    useEffect(() => {
        const controller = new AbortController();
        async function loadRows() {
            try {
                const res = await fetch('/api/payroll?limit=5000', { method: 'GET', credentials: 'same-origin', headers: { Accept: 'application/json' }, signal: controller.signal });
                if (!res.ok) throw new Error(`Load failed (${res.status})`);
                const payload = await res.json();
                setRows(Array.isArray(payload?.data) ? payload.data : []);
            } catch (err) {
                if (err.name !== 'AbortError') console.error(err);
            }
        }
        loadRows();
        return () => controller.abort();
    }, []);

    const filtered = useMemo(() => {
        const q = search.trim().toLowerCase();
        if (!q) return rows;
        return rows.filter((p) => [p?.payroll_period?.name, p.gross_salary, p.net_salary].some((v) => String(v || '').toLowerCase().includes(q)));
    }, [rows, search]);

    return <div className="page-content"><h1>My Payslips</h1><div className="page-toolbar"><form className="toolbar-filters d-flex gap-2 align-items-center flex-wrap" onSubmit={(e) => e.preventDefault()}><input type="text" className="form-control" placeholder="Search by period..." value={search} onChange={(e) => setSearch(e.target.value)} /></form></div><div className="page-card"><div className="table-responsive"><table className="table"><thead><tr><th>Period</th><th>Period Dates</th><th>Gross</th><th>Net</th><th className="text-end">Actions</th></tr></thead><tbody>{filtered.length === 0 ? <tr><td colSpan="5" className="text-center py-4 text-muted">No payslips found.</td></tr> : filtered.map((payroll) => <tr key={payroll.id}><td>{payroll?.payroll_period?.name || '-'}</td><td>{formatDate(payroll?.payroll_period?.period_start)} - {formatDate(payroll?.payroll_period?.period_end)}</td><td>{Number(payroll.gross_salary || 0).toLocaleString('en-US', { style: 'currency', currency: 'PHP' })}</td><td>{Number(payroll.net_salary || 0).toLocaleString('en-US', { style: 'currency', currency: 'PHP' })}</td><td className="text-end"><a href={`/ess/payslips/${payroll.id}`} className="btn btn-sm btn-outline-primary btn-action"><i className="bi bi-eye"></i> View</a></td></tr>)}</tbody></table></div></div></div>;
}
