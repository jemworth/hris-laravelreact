import React, { useEffect, useState } from 'react';

function getIdFromPath() {
    const match = window.location.pathname.match(/\/employee-leaves\/([^/]+)\/?$/);
    return match ? match[1] : '';
}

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

export default function RootEmployeeLeavesShow() {
    const id = getIdFromPath();
    const [leave, setLeave] = useState(null);
    const [loading, setLoading] = useState(false);

    useEffect(() => { document.title = 'Leave Request Details'; }, []);

    useEffect(() => {
        const controller = new AbortController();
        async function loadLeave() {
            if (!id) return;
            setLoading(true);
            try {
                const res = await fetch(`/api/employee-leaves/${id}`, { method: 'GET', credentials: 'same-origin', headers: { Accept: 'application/json' }, signal: controller.signal });
                if (!res.ok) throw new Error(`Load failed (${res.status})`);
                const payload = await res.json();
                setLeave(payload || null);
            } catch (err) {
                if (err.name !== 'AbortError') console.error(err);
            } finally { setLoading(false); }
        }
        loadLeave();
        return () => controller.abort();
    }, [id]);

    if (!id) return <div className="page-content"><h1>Leave Request Details</h1><div className="alert alert-info">Missing leave request id in URL.</div></div>;

    return (
        <div className="page-content">
            <h1>Leave Request Details</h1>
            <div className="d-flex justify-content-between align-items-center mb-3">
                <nav aria-label="breadcrumb"><ol className="breadcrumb mb-0"><li className="breadcrumb-item"><a href="/employee-leaves">Leave Requests</a></li><li className="breadcrumb-item active">{leave?.employee?.full_name || 'Leave'}</li></ol></nav>
                <div><a href={`/employee-leaves/${id}/edit`} className="btn btn-outline-primary btn-sm"><i className="bi bi-pencil me-1"></i>Edit</a><a href="/employee-leaves" className="btn btn-outline-secondary btn-sm ms-2">Back</a></div>
            </div>

            <div className="detail-card card">
                <div className="card-header">Leave Request Information</div>
                <div className="card-body">
                    {loading ? <div className="text-muted">Loading...</div> : null}
                    {!loading && !leave ? <div className="text-muted">Leave request not found.</div> : null}
                    {!loading && leave ? (
                        <>
                            <div className="detail-row"><span className="detail-label">Employee</span><span className="detail-value">{leave?.employee?.full_name || '-'} ({leave?.employee?.employee_id || '-'})</span></div>
                            <div className="detail-row"><span className="detail-label">Leave Type</span><span className="detail-value">{leave?.leave_type?.name || '-'}</span></div>
                            <div className="detail-row"><span className="detail-label">Start Date</span><span className="detail-value">{formatDate(leave.start_date)}</span></div>
                            <div className="detail-row"><span className="detail-label">End Date</span><span className="detail-value">{formatDate(leave.end_date)}</span></div>
                            <div className="detail-row"><span className="detail-label">Days</span><span className="detail-value">{leave.days ?? '-'}</span></div>
                            <div className="detail-row"><span className="detail-label">Status</span><span className="detail-value"><span className={`badge bg-${statusClass(leave.status)}`}>{String(leave.status || 'pending')}</span></span></div>
                            <div className="detail-row"><span className="detail-label">Reason</span><span className="detail-value">{leave.reason || '-'}</span></div>
                            {leave.approval_remarks ? <div className="detail-row"><span className="detail-label">Approval Remarks</span><span className="detail-value">{leave.approval_remarks}</span></div> : null}
                        </>
                    ) : null}
                </div>
            </div>
        </div>
    );
}
