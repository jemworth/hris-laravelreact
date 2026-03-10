import React, { useEffect, useMemo, useState } from 'react';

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

export default function RootEssDashboard() {
    const pageTitle = 'Dashboard';
    const [payslips, setPayslips] = useState([]);
    const [leaveRequests, setLeaveRequests] = useState([]);
    const [announcements, setAnnouncements] = useState([]);
    const [birthdays, setBirthdays] = useState([]);
    const [holidays, setHolidays] = useState([]);

    useEffect(() => { document.title = pageTitle; }, []);
    useEffect(() => {
        const controller = new AbortController();
        async function loadData() {
            try {
                const [payRes, leaveRes, annRes, empRes, holRes] = await Promise.all([
                    fetch('/api/payroll?limit=5', { method: 'GET', credentials: 'same-origin', headers: { Accept: 'application/json' }, signal: controller.signal }),
                    fetch('/api/employee-leaves?limit=5', { method: 'GET', credentials: 'same-origin', headers: { Accept: 'application/json' }, signal: controller.signal }),
                    fetch('/api/announcements?limit=3', { method: 'GET', credentials: 'same-origin', headers: { Accept: 'application/json' }, signal: controller.signal }),
                    fetch('/api/employees?limit=5000', { method: 'GET', credentials: 'same-origin', headers: { Accept: 'application/json' }, signal: controller.signal }),
                    fetch('/api/holidays?limit=5000', { method: 'GET', credentials: 'same-origin', headers: { Accept: 'application/json' }, signal: controller.signal }),
                ]);
                if (payRes.ok) setPayslips(((await payRes.json())?.data || []).slice(0, 5));
                if (leaveRes.ok) setLeaveRequests(((await leaveRes.json())?.data || []).slice(0, 5));
                if (annRes.ok) setAnnouncements(((await annRes.json())?.data || []).slice(0, 3));
                if (empRes.ok) {
                    const rows = (await empRes.json())?.data || [];
                    const month = new Date().getMonth() + 1;
                    setBirthdays(rows.filter((e) => {
                        const d = e.birth_date ? new Date(e.birth_date) : null;
                        return d && !Number.isNaN(d.getTime()) && d.getMonth() + 1 === month;
                    }).slice(0, 10));
                }
                if (holRes.ok) {
                    const rows = (await holRes.json())?.data || [];
                    const month = new Date().getMonth() + 1;
                    setHolidays(rows.filter((h) => {
                        const d = h.date ? new Date(h.date) : null;
                        return d && !Number.isNaN(d.getTime()) && d.getMonth() + 1 === month;
                    }));
                }
            } catch (err) {
                if (err.name !== 'AbortError') console.error(err);
            }
        }
        loadData();
        return () => controller.abort();
    }, []);

    const monthLabel = useMemo(() => new Date().toLocaleDateString('en-US', { month: 'long', year: 'numeric' }), []);

    return (
        <div className="page-content">
            <h1>{pageTitle}</h1>
            <div className="mb-4"><div className="card"><div className="card-body"><h5 className="card-title">Welcome to ESS</h5><p className="card-subtitle mb-0">Employee Self-Service Portal</p></div></div></div>
            <div className="row g-4 mb-4">
                <div className="col-md-4"><div className="page-card h-100"><div className="card-header d-flex justify-content-between align-items-center"><span>Recent Payslips</span><a href="/ess/payslips" className="btn btn-sm btn-outline-primary">View All</a></div><div className="card-body"><table className="table table-sm mb-0"><tbody>{payslips.length === 0 ? <tr><td className="text-muted text-center py-3">No payslips yet</td></tr> : payslips.map((p) => <tr key={p.id}><td>{p?.payroll_period?.name || `Payslip #${p.id}`}</td><td className="text-end"><a href={`/ess/payslips/${p.id}`} className="btn btn-sm btn-link p-0">View</a></td></tr>)}</tbody></table></div></div></div>
                <div className="col-md-4"><div className="page-card h-100"><div className="card-header d-flex justify-content-between align-items-center"><span>Leave Requests</span><a href="/ess/leave-requests" className="btn btn-sm btn-outline-primary">View All</a></div><div className="card-body"><table className="table table-sm mb-0"><tbody>{leaveRequests.length === 0 ? <tr><td className="text-muted text-center py-3">No leave requests</td></tr> : leaveRequests.map((lr) => <tr key={lr.id}><td>{lr?.leave_type?.name || '-'} · {formatDate(lr.start_date)}</td><td><span className={`badge bg-${statusClass(lr.status)}`}>{String(lr.status || 'pending')}</span></td></tr>)}</tbody></table></div></div></div>
                <div className="col-md-4"><div className="page-card h-100"><div className="card-header d-flex justify-content-between align-items-center"><span>Announcements</span><a href="/ess/announcements" className="btn btn-sm btn-outline-primary">View All</a></div><div className="card-body"><table className="table table-sm mb-0"><tbody>{announcements.length === 0 ? <tr><td className="text-muted text-center py-3">No announcements</td></tr> : announcements.map((a) => <tr key={a.id}><td><strong>{a.title}</strong><div className="small text-muted">{formatDate(a.publish_date)}</div></td></tr>)}</tbody></table></div></div></div>
            </div>
            <div className="row g-4 mb-4">
                <div className="col-md-7"><div className="page-card h-100"><div className="card-header"><i className="bi bi-calendar3 me-2"></i>{monthLabel}</div><div className="card-body"><p className="text-muted mb-2">Holidays this month:</p>{holidays.length === 0 ? <div className="text-muted">No holidays this month.</div> : <ul className="mb-0">{holidays.map((h) => <li key={h.id}>{h.name} ({formatDate(h.date)})</li>)}</ul>}</div></div></div>
                <div className="col-md-5"><div className="page-card h-100"><div className="card-header"><i className="bi bi-balloon-heart me-2"></i>Birthdays This Month</div><div className="card-body"><table className="table table-sm mb-0"><tbody>{birthdays.length === 0 ? <tr><td className="text-muted text-center py-3">No birthdays this month.</td></tr> : birthdays.map((emp) => <tr key={emp.id}><td>{emp.full_name || `${emp.first_name || ''} ${emp.last_name || ''}`}</td><td className="text-end">{formatDate(emp.birth_date)}</td></tr>)}</tbody></table></div></div></div>
            </div>
        </div>
    );
}
