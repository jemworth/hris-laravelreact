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

export default function RootEssLeaveRequestsIndex() {
    const [rows, setRows] = useState([]);
    const [search, setSearch] = useState('');

    useEffect(() => { document.title = 'Leave Requests'; }, []);
    useEffect(() => {
        const controller = new AbortController();
        async function loadRows() {
            try {
                const res = await fetch('/api/employee-leaves?limit=5000', { method: 'GET', credentials: 'same-origin', headers: { Accept: 'application/json' }, signal: controller.signal });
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
        return rows.filter((leave) => [leave?.leave_type?.name, leave.reason, leave.status].some((v) => String(v || '').toLowerCase().includes(q)));
    }, [rows, search]);

    return <div className="page-content"><h1>Leave Requests</h1><div className="page-toolbar d-flex justify-content-between align-items-center flex-wrap gap-2"><form className="toolbar-filters d-flex gap-2 align-items-center flex-wrap" onSubmit={(e) => e.preventDefault()}><input type="text" className="form-control" value={search} onChange={(e) => setSearch(e.target.value)} placeholder="Search by leave type..." /></form><a href="/ess/leave-requests/create" className="btn btn-primary"><i className="bi bi-plus-lg me-1"></i>New Leave Request</a></div><div className="page-card"><div className="table-responsive"><table className="table"><thead><tr><th>Leave Type</th><th>Start Date</th><th>End Date</th><th>Days</th><th>Status</th></tr></thead><tbody>{filtered.length === 0 ? <tr><td colSpan="5" className="text-center py-4 text-muted">No leave requests found.</td></tr> : filtered.map((leave) => <tr key={leave.id}><td>{leave?.leave_type?.name || '-'}</td><td>{formatDate(leave.start_date)}</td><td>{formatDate(leave.end_date)}</td><td>{leave.days ?? '-'}</td><td><span className={`badge bg-${statusClass(leave.status)}`}>{String(leave.status || 'pending')}</span></td></tr>)}</tbody></table></div></div></div>;
}
