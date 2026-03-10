import React, { useEffect, useState } from 'react';

function getIdFromPath() {
    const match = window.location.pathname.match(/\/leave-types\/([^/]+)\/?$/);
    return match ? match[1] : '';
}

export default function RootLeaveTypesShow() {
    const id = getIdFromPath();
    const [item, setItem] = useState(null);

    useEffect(() => {
        document.title = 'Leave Type Details';
    }, []);

    useEffect(() => {
        const controller = new AbortController();
        async function loadOne() {
            if (!id) return;
            try {
                const res = await fetch(`/api/leave-types/${id}`, {
                    method: 'GET',
                    credentials: 'same-origin',
                    signal: controller.signal,
                    headers: { Accept: 'application/json' },
                });
                if (!res.ok) return;
                const payload = await res.json();
                setItem(payload || null);
            } catch (err) {
                if (err.name !== 'AbortError') console.error(err);
            }
        }
        loadOne();
        return () => controller.abort();
    }, [id]);

    return (
        <div className="page-content">
            <h1>Leave Type Details</h1>
            <div className="detail-card card">
                <div className="card-body">
                    <div className="detail-row"><span className="detail-label">Name</span><span className="detail-value">{item?.name || '-'}</span></div>
                    <div className="detail-row"><span className="detail-label">Code</span><span className="detail-value">{item?.code || '-'}</span></div>
                    <div className="detail-row"><span className="detail-label">Days/Year</span><span className="detail-value">{item?.default_days_per_year ?? '-'}</span></div>
                    <div className="detail-row"><span className="detail-label">Paid</span><span className="detail-value">{item?.is_paid ? 'Yes' : 'No'}</span></div>
                    <div className="detail-row"><span className="detail-label">Requires Approval</span><span className="detail-value">{item?.requires_approval ? 'Yes' : 'No'}</span></div>
                    <div className="detail-row"><span className="detail-label">Status</span><span className="detail-value">{item?.is_active ? 'Active' : 'Inactive'}</span></div>
                    <div className="mt-3"><a href={`/leave-types/${id}/edit`} className="btn btn-primary">Edit</a><a href="/leave-types" className="btn btn-outline-secondary ms-2">Back</a></div>
                </div>
            </div>
        </div>
    );
}
