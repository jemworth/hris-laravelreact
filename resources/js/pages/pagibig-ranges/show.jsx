import React, { useEffect, useState } from 'react';

function getIdFromPath() {
    const match = window.location.pathname.match(/\/pagibig-ranges\/([^/]+)\/?$/);
    return match ? match[1] : '';
}

function money(value) {
    const n = Number(value || 0);
    return `PHP ${n.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
}

export default function RootPagibigRangesShow() {
    const id = getIdFromPath();
    const [row, setRow] = useState(null);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        document.title = 'Pag-IBIG Range Details';
    }, []);

    useEffect(() => {
        const controller = new AbortController();

        async function loadRow() {
            if (!id) {
                setLoading(false);
                return;
            }
            try {
                const res = await fetch(`/api/pagibig-ranges/${id}`, {
                    method: 'GET',
                    credentials: 'same-origin',
                    signal: controller.signal,
                    headers: { Accept: 'application/json' },
                });
                if (!res.ok) throw new Error(`Load failed (${res.status})`);
                setRow(await res.json());
            } catch (err) {
                if (err.name !== 'AbortError') {
                    console.error(err);
                    window.alert('Unable to load Pag-IBIG range details.');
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
            <h1>Pag-IBIG Range Details</h1>
            <div className="form-card card">
                <div className="card-body">
                    {loading ? <p className="text-muted mb-0">Loading details...</p> : (
                        <>
                            <dl className="row mb-0">
                                <dt className="col-md-4">Salary Min</dt>
                                <dd className="col-md-8">{money(row?.salary_min)}</dd>
                                <dt className="col-md-4">Salary Max</dt>
                                <dd className="col-md-8">{money(row?.salary_max)}</dd>
                                <dt className="col-md-4">Employee Contribution</dt>
                                <dd className="col-md-8">{money(row?.employee_contribution)}</dd>
                                <dt className="col-md-4">Employer Contribution</dt>
                                <dd className="col-md-8">{money(row?.employer_contribution)}</dd>
                                <dt className="col-md-4">Total Contribution</dt>
                                <dd className="col-md-8">{money(Number(row?.employee_contribution || 0) + Number(row?.employer_contribution || 0))}</dd>
                            </dl>
                            <div className="mt-3 d-flex justify-content-end gap-2">
                                <a href={`/pagibig-ranges/${id}/edit`} className="btn btn-outline-secondary">Edit</a>
                                <a href="/pagibig-ranges" className="btn btn-secondary">Back</a>
                            </div>
                        </>
                    )}
                </div>
            </div>
        </div>
    );
}
