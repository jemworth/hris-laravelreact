import React, { useEffect, useState } from 'react';

function getIdFromPath() {
    const match = window.location.pathname.match(/\/performance-goals\/([^/]+)\/?$/);
    return match ? match[1] : '';
}

function formatDate(value) {
    if (!value) return '-';
    const d = new Date(value);
    if (Number.isNaN(d.getTime())) return '-';
    return d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
}

export default function RootPerformanceGoalsShow() {
    const id = getIdFromPath();
    const [row, setRow] = useState(null);
    const [employee, setEmployee] = useState(null);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        document.title = 'Performance Goal Details';
    }, []);

    useEffect(() => {
        const controller = new AbortController();

        async function loadRow() {
            if (!id) {
                setLoading(false);
                return;
            }

            try {
                const goalRes = await fetch(`/api/performance-goals/${id}`, {
                    method: 'GET',
                    credentials: 'same-origin',
                    signal: controller.signal,
                    headers: { Accept: 'application/json' },
                });
                if (!goalRes.ok) throw new Error(`Load failed (${goalRes.status})`);
                const goal = await goalRes.json();
                setRow(goal || null);

                if (goal?.employee_id) {
                    const empRes = await fetch(`/api/employees/${goal.employee_id}`, {
                        method: 'GET',
                        credentials: 'same-origin',
                        signal: controller.signal,
                        headers: { Accept: 'application/json' },
                    });
                    if (empRes.ok) {
                        setEmployee(await empRes.json());
                    }
                }
            } catch (err) {
                if (err.name !== 'AbortError') {
                    console.error(err);
                    window.alert('Unable to load performance goal details.');
                }
            } finally {
                setLoading(false);
            }
        }

        loadRow();
        return () => controller.abort();
    }, [id]);

    return (
        <div className="page-content">
            <h1>Performance Goal Details</h1>
            <div className="form-card card">
                <div className="card-body">
                    {loading ? <p className="text-muted mb-0">Loading details...</p> : (
                        <>
                            <dl className="row mb-0">
                                <dt className="col-md-3">Employee</dt>
                                <dd className="col-md-9">{employee?.full_name || row?.employee?.full_name || '-'}</dd>
                                <dt className="col-md-3">Title</dt>
                                <dd className="col-md-9">{row?.title || '-'}</dd>
                                <dt className="col-md-3">Description</dt>
                                <dd className="col-md-9">{row?.description || '-'}</dd>
                                <dt className="col-md-3">Target Date</dt>
                                <dd className="col-md-9">{formatDate(row?.target_date)}</dd>
                                <dt className="col-md-3">Weight</dt>
                                <dd className="col-md-9">{row?.weight != null ? `${row.weight}%` : '-'}</dd>
                                <dt className="col-md-3">Status</dt>
                                <dd className="col-md-9">{row?.status || 'Pending'}</dd>
                            </dl>
                            <div className="mt-3 d-flex justify-content-end gap-2">
                                <a href={`/performance-goals/${id}/edit`} className="btn btn-outline-secondary">Edit</a>
                                <a href="/performance-goals" className="btn btn-secondary">Back</a>
                            </div>
                        </>
                    )}
                </div>
            </div>
        </div>
    );
}
