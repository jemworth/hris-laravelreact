import React, { useEffect, useState } from 'react';

function getIdFromPath() {
    const match = window.location.pathname.match(/\/leave-balances\/([^/]+)\/?$/);
    return match ? match[1] : '';
}

export default function RootLeaveBalancesShow() {
    const id = getIdFromPath();
    const [row, setRow] = useState(null);

    useEffect(() => {
        document.title = 'Leave Balance';
    }, []);

    useEffect(() => {
        const controller = new AbortController();
        async function loadOne() {
            if (!id) return;
            try {
                const res = await fetch(`/api/leave-balances/${id}`, {
                    method: 'GET',
                    credentials: 'same-origin',
                    signal: controller.signal,
                    headers: { Accept: 'application/json' },
                });
                if (!res.ok) return;
                const payload = await res.json();
                setRow(payload || null);
            } catch (err) {
                if (err.name !== 'AbortError') console.error(err);
            }
        }
        loadOne();
        return () => controller.abort();
    }, [id]);

    return (
        <div className="page-content">
            <h1>Leave Balance</h1>
            <div className="detail-card card">
                <div className="card-body">
                    <div className="detail-row"><span className="detail-label">Year</span><span className="detail-value">{row?.year || '-'}</span></div>
                    <div className="detail-row"><span className="detail-label">Entitled</span><span className="detail-value">{row?.entitled ?? '-'}</span></div>
                    <div className="detail-row"><span className="detail-label">Used</span><span className="detail-value">{row?.used ?? '-'}</span></div>
                    <div className="detail-row"><span className="detail-label">Balance</span><span className="detail-value">{row?.balance ?? '-'}</span></div>
                    <div className="detail-row"><span className="detail-label">Carried Over</span><span className="detail-value">{row?.carried_over ?? '-'}</span></div>
                    <div className="mt-3"><a href={`/leave-balances/${id}/edit`} className="btn btn-primary">Edit</a><a href="/leave-balances" className="btn btn-outline-secondary ms-2">Back</a></div>
                </div>
            </div>
        </div>
    );
}
