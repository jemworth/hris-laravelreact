import React, { useEffect, useMemo, useState } from 'react';

function getApplicantIdFromPath() {
    const match = window.location.pathname.match(/\/applicants\/([^/]+)\/?$/);
    return match ? match[1] : '';
}

function formatDate(value) {
    if (!value) return '-';
    const date = new Date(value);
    if (Number.isNaN(date.getTime())) return '-';
    return date.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
}

function statusLabel(status) {
    if (!status) return 'New';
    return status.replace('_', ' ').replace(/^./, (m) => m.toUpperCase());
}

export default function RootApplicantsShow() {
    const pageTitle = 'Applicant Details';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const applicantId = getApplicantIdFromPath();

    const [applicant, setApplicant] = useState(null);
    const [jobPosting, setJobPosting] = useState(null);
    const [loading, setLoading] = useState(false);

    useEffect(() => {
        document.title = pageTitle;
    }, []);

    useEffect(() => {
        const controller = new AbortController();

        async function loadApplicant() {
            if (!applicantId) return;
            setLoading(true);

            try {
                const res = await fetch(`/api/applicants/${applicantId}`, {
                    method: 'GET',
                    credentials: 'same-origin',
                    signal: controller.signal,
                    headers: { Accept: 'application/json' },
                });

                if (!res.ok) throw new Error(`Applicant load failed (${res.status})`);
                const payload = await res.json();
                setApplicant(payload || null);

                if (payload?.job_posting_id) {
                    const jobRes = await fetch(`/api/job-postings/${payload.job_posting_id}`, {
                        method: 'GET',
                        credentials: 'same-origin',
                        signal: controller.signal,
                        headers: { Accept: 'application/json' },
                    });
                    if (jobRes.ok) {
                        const jobPayload = await jobRes.json();
                        setJobPosting(jobPayload || null);
                    }
                }
            } catch (err) {
                if (err.name !== 'AbortError') {
                    console.error(err);
                }
            } finally {
                setLoading(false);
            }
        }

        loadApplicant();
        return () => controller.abort();
    }, [applicantId]);

    const fullName = useMemo(() => {
        if (!applicant) return '';
        return applicant.full_name || applicant.name || [applicant.first_name, applicant.middle_name, applicant.last_name].filter(Boolean).join(' ') || `Applicant #${applicant.id}`;
    }, [applicant]);

    const hasJobPosting = Boolean(applicant?.job_posting_id);
    const backUrl = hasJobPosting ? `/job-postings/${applicant.job_posting_id}` : '/job-postings';

    const handleDelete = async () => {
        if (!applicantId) return;
        if (!window.confirm('Delete this applicant?')) return;

        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('_method', 'DELETE');

        try {
            const res = await fetch(`/applicants/${applicantId}`, {
                method: 'POST',
                body: payload,
                credentials: 'same-origin',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (!res.ok) {
                throw new Error(`Delete failed (${res.status})`);
            }

            window.location.href = backUrl;
        } catch (err) {
            console.error(err);
            window.alert('Unable to delete applicant.');
        }
    };

    return (
        <div className="page-content">
            <h1>{pageTitle}</h1>

            <div className="d-flex justify-content-between align-items-center mb-3">
                <nav aria-label="breadcrumb">
                    <ol className="breadcrumb mb-0">
                        <li className="breadcrumb-item"><a href="/job-postings">Job Postings</a></li>
                        {hasJobPosting ? <li className="breadcrumb-item"><a href={backUrl}>{jobPosting?.title || `Job Posting #${applicant.job_posting_id}`}</a></li> : null}
                        <li className="breadcrumb-item active">{fullName || `Applicant #${applicantId}`}</li>
                    </ol>
                </nav>
                <div className="d-flex gap-2 flex-wrap">
                    <a href={`/applicant-interviews?applicant_id=${applicantId}`} className="btn btn-outline-info btn-sm"><i className="bi bi-calendar-event me-1"></i>Interview Schedule</a>
                    <a href={`/offer-letters?applicant_id=${applicantId}`} className="btn btn-outline-success btn-sm"><i className="bi bi-file-earmark-text me-1"></i>Offer Letter</a>
                    {String(applicant?.status || '').toLowerCase() !== 'hired' ? (
                        <a href={`/applicants/${applicantId}/hire`} className="btn btn-primary btn-sm"><i className="bi bi-person-plus me-1"></i>Hire</a>
                    ) : null}
                    <a href={`/applicants/${applicantId}/edit`} className="btn btn-outline-primary btn-sm"><i className="bi bi-pencil me-1"></i>Edit</a>
                    <a href={backUrl} className="btn btn-outline-secondary btn-sm">Back</a>
                </div>
            </div>

            <div className="detail-card card">
                <div className="card-header">Applicant Information</div>
                <div className="card-body">
                    {loading ? <p className="text-muted mb-0">Loading applicant details...</p> : null}
                    <div className="detail-row">
                        <span className="detail-label">Full Name</span>
                        <span className="detail-value">{fullName || '-'}</span>
                    </div>
                    <div className="detail-row">
                        <span className="detail-label">Email</span>
                        <span className="detail-value">{applicant?.email || '-'}</span>
                    </div>
                    <div className="detail-row">
                        <span className="detail-label">Phone</span>
                        <span className="detail-value">{applicant?.phone || '-'}</span>
                    </div>
                    <div className="detail-row">
                        <span className="detail-label">Address</span>
                        <span className="detail-value">{applicant?.address || '-'}</span>
                    </div>
                    <div className="detail-row">
                        <span className="detail-label">Job Posting</span>
                        <span className="detail-value">
                            {hasJobPosting ? <a href={backUrl}>{jobPosting?.title || `Job Posting #${applicant?.job_posting_id}`}</a> : '-'}
                        </span>
                    </div>
                    <div className="detail-row">
                        <span className="detail-label">Applied At</span>
                        <span className="detail-value">{formatDate(applicant?.applied_at)}</span>
                    </div>
                    <div className="detail-row">
                        <span className="detail-label">Status</span>
                        <span className="detail-value"><span className="badge bg-secondary">{statusLabel(applicant?.status)}</span></span>
                    </div>
                    {applicant?.notes ? (
                        <div className="detail-row">
                            <span className="detail-label">Notes</span>
                            <span className="detail-value" style={{ whiteSpace: 'pre-line' }}>{applicant.notes}</span>
                        </div>
                    ) : null}
                </div>
                <div className="card-footer bg-white border-top">
                    <div className="detail-actions">
                        <a href={`/applicants/${applicantId}/edit`} className="btn btn-primary">Edit</a>
                        <form action={applicantId ? `/applicants/${applicantId}` : '#'} method="POST" className="d-inline" onSubmit={(e) => e.preventDefault()}>
                            <input type="hidden" name="_token" value={csrfToken} />
                            <input type="hidden" name="_method" value="DELETE" />
                            <button type="button" className="btn btn-outline-danger" onClick={handleDelete}>Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    );
}
