import React, { useEffect, useState } from 'react';

function getIdFromPath() {
    const match = window.location.pathname.match(/\/payroll-periods\/([^/]+)\/?$/);
    return match ? match[1] : '';
}

function formatDate(value) {
    if (!value) return '-';
    const d = new Date(value);
    if (Number.isNaN(d.getTime())) return '-';
    return d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
}

export default function RootPayrollPeriodsShow() {
    const id = getIdFromPath();
    const [row, setRow] = useState(null);
    const [loading, setLoading] = useState(true);
    const [errorMessage, setErrorMessage] = useState('');

    useEffect(() => {
        document.title = 'Payroll Period Details';
    }, []);

    useEffect(() => {
        const controller = new AbortController();

        async function loadFromListFallback() {
            const listRes = await fetch('/api/payroll-periods?limit=2000', {
                method: 'GET',
                credentials: 'same-origin',
                signal: controller.signal,
                headers: { Accept: 'application/json' },
            });

            if (!listRes.ok) {
                throw new Error(`Fallback load failed (${listRes.status})`);
            }

            const payload = await listRes.json();
            const rows = Array.isArray(payload?.data) ? payload.data : [];
            return rows.find((item) => String(item.id) === String(id)) || null;
        }

        async function load() {
            if (!id) {
                setErrorMessage('Missing payroll period id.');
                setLoading(false);
                return;
            }
            try {
                const res = await fetch(`/api/payroll-periods/${id}`, {
                    method: 'GET',
                    credentials: 'same-origin',
                    signal: controller.signal,
                    headers: { Accept: 'application/json' },
                });

                if (res.ok) {
                    setRow(await res.json());
                } else {
                    const fallbackRow = await loadFromListFallback();
                    setRow(fallbackRow);
                    if (!fallbackRow) {
                        setErrorMessage('Payroll period details not found.');
                    }
                }
            } catch (err) {
                if (err.name !== 'AbortError') {
                    console.error(err);
                    setErrorMessage('Unable to load payroll period details.');
                }
            } finally {
                setLoading(false);
            }
        }
        load();
        return () => controller.abort();
    }, [id]);

    return (
        <div className="page-content">
            <h1>Payroll Period Details</h1>
            <div className="form-card card">
                <div className="card-body">
                    {loading ? <p className="text-muted mb-0">Loading details...</p> : (
                        <>
                            {errorMessage ? <div className="alert alert-warning">{errorMessage}</div> : null}
                            <dl className="row mb-0">
                                <dt className="col-md-3">Name</dt>
                                <dd className="col-md-9">{row?.name || '-'}</dd>
                                <dt className="col-md-3">Period Start</dt>
                                <dd className="col-md-9">{formatDate(row?.period_start || row?.start_date)}</dd>
                                <dt className="col-md-3">Period End</dt>
                                <dd className="col-md-9">{formatDate(row?.period_end || row?.end_date)}</dd>
                                <dt className="col-md-3">Pay Date</dt>
                                <dd className="col-md-9">{formatDate(row?.pay_date)}</dd>
                                <dt className="col-md-3">Status</dt>
                                <dd className="col-md-9">{row?.status || 'draft'}</dd>
                            </dl>
                            <div className="mt-3 d-flex justify-content-end gap-2">
                                <a href={`/payroll-periods/${id}/payroll`} className="btn btn-outline-primary">View Payroll</a>
                                <a href={`/payroll-periods/${id}/edit`} className="btn btn-outline-secondary">Edit</a>
                                <a href="/payroll-periods" className="btn btn-secondary">Back</a>
                            </div>
                        </>
                    )}
                </div>
            </div>
        </div>
    );
}
