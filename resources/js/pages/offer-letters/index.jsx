import React, { useEffect, useMemo, useState } from 'react';

function getApplicantIdFromSearch() {
    const params = new URLSearchParams(window.location.search);
    const raw = params.get('applicant_id') || '';
    return raw && /^\d+$/.test(raw) ? raw : '';
}

function formatDate(value) {
    if (!value) return '-';
    const d = new Date(value);
    if (Number.isNaN(d.getTime())) return '-';
    return d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
}

function money(value) {
    const n = Number(value);
    if (Number.isNaN(n)) return '-';
    return `PHP ${n.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
}

function statusBadge(status) {
    const s = String(status || '').toLowerCase();
    if (s === 'sent') return 'success';
    if (s === 'accepted') return 'primary';
    return 'secondary';
}

export default function RootOfferLettersIndex() {
    const pageTitle = 'Offer Letters';
    const applicantId = getApplicantIdFromSearch();
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    const [applicants, setApplicants] = useState([]);
    const [selectedApplicantId, setSelectedApplicantId] = useState('');
    const [applicant, setApplicant] = useState(null);
    const [jobPosting, setJobPosting] = useState(null);
    const [rows, setRows] = useState([]);
    const [positions, setPositions] = useState([]);
    const [loading, setLoading] = useState(false);

    useEffect(() => {
        document.title = pageTitle;
    }, []);

    useEffect(() => {
        const controller = new AbortController();
        async function loadAll() {
            if (!applicantId) return;
            setLoading(true);
            try {
                const [appRes, offersRes, posRes] = await Promise.all([
                    fetch(`/api/applicants/${applicantId}`, { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } }),
                    fetch('/api/offer-letters?limit=2000', { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } }),
                    fetch('/api/positions?limit=1000', { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } }),
                ]);

                if (appRes.ok) {
                    const app = await appRes.json();
                    setApplicant(app || null);
                    if (app?.job_posting_id) {
                        const jpRes = await fetch(`/api/job-postings/${app.job_posting_id}`, {
                            method: 'GET',
                            credentials: 'same-origin',
                            signal: controller.signal,
                            headers: { Accept: 'application/json' },
                        });
                        if (jpRes.ok) {
                            const jp = await jpRes.json();
                            setJobPosting(jp || null);
                        }
                    }
                }

                if (offersRes.ok) {
                    const offers = await offersRes.json();
                    const allRows = Array.isArray(offers?.data) ? offers.data : [];
                    setRows(allRows.filter((row) => String(row.applicant_id) === String(applicantId)));
                }

                if (posRes.ok) {
                    const p = await posRes.json();
                    setPositions(Array.isArray(p?.data) ? p.data : []);
                }
            } catch (err) {
                if (err.name !== 'AbortError') console.error(err);
            } finally {
                setLoading(false);
            }
        }
        loadAll();
        return () => controller.abort();
    }, [applicantId]);

    useEffect(() => {
        const controller = new AbortController();

        async function loadApplicants() {
            if (applicantId) return;
            try {
                const res = await fetch('/api/applicants?limit=5000', {
                    method: 'GET',
                    credentials: 'same-origin',
                    signal: controller.signal,
                    headers: { Accept: 'application/json' },
                });

                if (!res.ok) return;
                const payload = await res.json();
                const rows = Array.isArray(payload?.data) ? payload.data : [];
                setApplicants(rows);
                if (rows.length > 0) {
                    setSelectedApplicantId(String(rows[0].id));
                }
            } catch (err) {
                if (err.name !== 'AbortError') console.error(err);
            }
        }

        loadApplicants();
        return () => controller.abort();
    }, [applicantId]);

    const applicantName = useMemo(() => {
        if (!applicant) return applicantId ? `Applicant #${applicantId}` : 'Applicant';
        return applicant.full_name || applicant.name || [applicant.first_name, applicant.middle_name, applicant.last_name].filter(Boolean).join(' ') || `Applicant #${applicant.id}`;
    }, [applicant, applicantId]);

    const positionMap = useMemo(() => {
        const map = new Map();
        positions.forEach((pos) => map.set(String(pos.id), pos.name || `Position #${pos.id}`));
        return map;
    }, [positions]);

    const onMarkSent = async (item) => {
        if (!applicantId || !item?.id) return;
        const payload = new FormData();
        payload.append('_token', csrfToken);

        try {
            const res = await fetch(`/applicants/${applicantId}/offer-letters/${item.id}/mark-sent`, {
                method: 'POST',
                body: payload,
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!res.ok) throw new Error(`Mark sent failed (${res.status})`);
            setRows((prev) => prev.map((row) => (row.id === item.id ? { ...row, status: 'sent' } : row)));
        } catch (err) {
            console.error(err);
            window.alert('Unable to mark offer letter as sent.');
        }
    };

    const onDelete = async (item) => {
        if (!applicantId || !item?.id) return;
        if (!window.confirm('Delete this offer letter?')) return;

        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('_method', 'DELETE');

        try {
            const res = await fetch(`/applicants/${applicantId}/offer-letters/${item.id}`, {
                method: 'POST',
                body: payload,
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!res.ok) throw new Error(`Delete failed (${res.status})`);
            setRows((prev) => prev.filter((row) => row.id !== item.id));
        } catch (err) {
            console.error(err);
            window.alert('Unable to delete offer letter.');
        }
    };

    if (!applicantId) {
        return (
            <div className="page-content">
                <h1>{pageTitle}</h1>
                <div className="page-card" style={{ maxWidth: 700 }}>
                    <div className="card-header">Select Applicant</div>
                    <div className="card-body">
                        <p className="text-muted">Choose an applicant to manage offer letters.</p>
                        <div className="d-flex gap-2 align-items-end flex-wrap">
                            <div className="flex-grow-1" style={{ minWidth: 280 }}>
                                <label htmlFor="offer_letters_applicant_picker" className="form-label">Applicant</label>
                                <select
                                    id="offer_letters_applicant_picker"
                                    className="form-select"
                                    value={selectedApplicantId}
                                    onChange={(e) => setSelectedApplicantId(e.target.value)}
                                >
                                    {applicants.length === 0 ? <option value="">No applicants found</option> : null}
                                    {applicants.map((row) => {
                                        const name = row.full_name || [row.first_name, row.middle_name, row.last_name].filter(Boolean).join(' ') || `Applicant #${row.id}`;
                                        return <option key={row.id} value={String(row.id)}>{name}</option>;
                                    })}
                                </select>
                            </div>
                            <a
                                href={selectedApplicantId ? `/offer-letters?applicant_id=${selectedApplicantId}` : '/applicants'}
                                className={`btn btn-primary ${selectedApplicantId ? '' : 'disabled'}`}
                            >
                                Open Offer Letters
                            </a>
                            <a href="/applicants" className="btn btn-outline-secondary">Back to Applicants</a>
                        </div>
                    </div>
                </div>
            </div>
        );
    }

    return (
        <div className="page-content">
            <h1>{`Offer Letters - ${applicantName}`}</h1>

            <div className="d-flex justify-content-between align-items-center mb-3">
                <nav aria-label="breadcrumb">
                    <ol className="breadcrumb mb-0">
                        <li className="breadcrumb-item"><a href="/job-postings">Job Postings</a></li>
                        {jobPosting ? <li className="breadcrumb-item"><a href={`/job-postings/${jobPosting.id}`}>{jobPosting.title || `Job Posting #${jobPosting.id}`}</a></li> : null}
                        <li className="breadcrumb-item"><a href={`/applicants/${applicantId}`}>{applicantName}</a></li>
                        <li className="breadcrumb-item active">Offer Letters</li>
                    </ol>
                </nav>
                <a href={`/offer-letters/create?applicant_id=${applicantId}`} className="btn btn-primary btn-sm"><i className="bi bi-plus-lg me-1"></i>Create Offer Letter</a>
            </div>

            <div className="page-card">
                <div className="card-header">Offer Letters</div>
                <div className="card-body">
                    <div className="table-responsive">
                        <table className="table">
                            <thead>
                                <tr>
                                    <th>Position</th>
                                    <th>Salary</th>
                                    <th>Start Date</th>
                                    <th>Status</th>
                                    <th className="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                {loading ? <tr><td colSpan="5" className="text-center py-4 text-muted">Loading offer letters...</td></tr> : null}
                                {!loading && rows.length === 0 ? <tr><td colSpan="5" className="text-center py-4 text-muted">No offer letters. <a href={`/offer-letters/create?applicant_id=${applicantId}`}>Create one</a>.</td></tr> : null}
                                {!loading ? rows.map((ol) => (
                                    <tr key={ol.id}>
                                        <td>{positionMap.get(String(ol.position_id)) || '-'}</td>
                                        <td>{money(ol.salary)}</td>
                                        <td>{formatDate(ol.start_date)}</td>
                                        <td><span className={`badge bg-${statusBadge(ol.status)}`}>{ol.status ? `${ol.status.charAt(0).toUpperCase()}${ol.status.slice(1)}` : 'Draft'}</span></td>
                                        <td className="text-end">
                                            {String(ol.status || '').toLowerCase() === 'draft' ? <button type="button" className="btn btn-sm btn-outline-success" onClick={() => onMarkSent(ol)}>Mark Sent</button> : null}
                                            <a href={`/offer-letters/${ol.id}/edit?applicant_id=${applicantId}`} className="btn btn-sm btn-outline-secondary"><i className="bi bi-pencil"></i></a>
                                            <button type="button" className="btn btn-sm btn-outline-danger" onClick={() => onDelete(ol)}><i className="bi bi-trash"></i></button>
                                        </td>
                                    </tr>
                                )) : null}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    );
}
