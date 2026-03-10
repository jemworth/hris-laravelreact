import React, { useEffect, useMemo, useState } from 'react';

function getApplicantIdFromSearch() {
    const params = new URLSearchParams(window.location.search);
    const raw = params.get('applicant_id') || '';
    return raw && /^\d+$/.test(raw) ? raw : '';
}

function formatScheduledAt(value) {
    if (!value) return '-';
    const date = new Date(value);
    if (Number.isNaN(date.getTime())) return '-';

    return date.toLocaleString('en-US', {
        month: 'short',
        day: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        hour12: false,
    });
}

function statusBadgeClass(status) {
    if (status === 'completed') return 'success';
    if (status === 'cancelled') return 'secondary';
    return 'primary';
}

function normalizeStatusLabel(status) {
    if (!status) return 'Scheduled';
    return status.replace('_', ' ').replace(/^./, (m) => m.toUpperCase());
}

function truncateNotes(notes, max = 50) {
    if (!notes) return '-';
    return notes.length > max ? `${notes.slice(0, max - 3)}...` : notes;
}

export default function RootApplicantInterviewsIndex() {
    const pageTitle = 'Interviews';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const applicantId = getApplicantIdFromSearch();

    const [applicant, setApplicant] = useState(null);
    const [interviews, setInterviews] = useState([]);
    const [loading, setLoading] = useState(false);
    const [error, setError] = useState('');

    useEffect(() => {
        document.title = pageTitle;
    }, []);

    useEffect(() => {
        const controller = new AbortController();

        async function loadApplicantContext() {
            if (!applicantId) {
                setApplicant(null);
                return;
            }

            try {
                const res = await fetch(`/api/applicants/${applicantId}`, {
                    method: 'GET',
                    credentials: 'same-origin',
                    signal: controller.signal,
                    headers: { Accept: 'application/json' },
                });

                if (res.ok) {
                    const payload = await res.json();
                    setApplicant(payload || null);
                }
            } catch (err) {
                if (err.name !== 'AbortError') {
                    console.error(err);
                }
            }
        }

        async function loadInterviews() {
            setLoading(true);
            setError('');

            try {
                const res = await fetch('/api/applicant-interviews?limit=500', {
                    method: 'GET',
                    credentials: 'same-origin',
                    signal: controller.signal,
                    headers: { Accept: 'application/json' },
                });

                if (!res.ok) {
                    throw new Error(`Load failed (${res.status})`);
                }

                const payload = await res.json();
                const rows = Array.isArray(payload?.data) ? payload.data : [];
                setInterviews(applicantId ? rows.filter((r) => String(r.applicant_id) === applicantId) : rows);
            } catch (err) {
                if (err.name !== 'AbortError') {
                    console.error(err);
                    setError('Unable to load interviews.');
                }
            } finally {
                setLoading(false);
            }
        }

        loadApplicantContext();
        loadInterviews();

        return () => controller.abort();
    }, [applicantId]);

    const applicantName = useMemo(() => {
        if (!applicant) return applicantId ? `Applicant #${applicantId}` : 'All Applicants';
        return applicant.full_name || applicant.name || `${applicant.first_name || ''} ${applicant.last_name || ''}`.trim() || `Applicant #${applicant.id}`;
    }, [applicant, applicantId]);

    const createUrl = applicantId ? `/applicant-interviews/create?applicant_id=${applicantId}` : '/applicant-interviews/create';

    const onDelete = async (item) => {
        if (!item?.id || !item?.applicant_id) {
            window.alert('Missing interview context for deletion.');
            return;
        }

        const ok = window.confirm('Delete this interview?');
        if (!ok) return;

        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('_method', 'DELETE');

        try {
            const res = await fetch(`/applicants/${item.applicant_id}/interviews/${item.id}`, {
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

            setInterviews((prev) => prev.filter((row) => row.id !== item.id));
        } catch (err) {
            console.error(err);
            window.alert('Unable to delete interview.');
        }
    };

    return (
        <div className="page-content">
            <h1>{`${pageTitle}${applicantName ? ` - ${applicantName}` : ''}`}</h1>

            <div className="d-flex justify-content-between align-items-center mb-3">
                <nav aria-label="breadcrumb">
                    <ol className="breadcrumb mb-0">
                        <li className="breadcrumb-item"><a href="/job-postings">Job Postings</a></li>
                        <li className="breadcrumb-item"><a href="/applicants">Applicants</a></li>
                        {applicantId ? <li className="breadcrumb-item"><a href={`/applicants/${applicantId}`}>{applicantName}</a></li> : null}
                        <li className="breadcrumb-item active">Interviews</li>
                    </ol>
                </nav>
                <a href={createUrl} className="btn btn-primary btn-sm"><i className="bi bi-plus-lg me-1"></i>Schedule Interview</a>
            </div>

            <div className="page-card">
                <div className="card-header">Interview Schedule</div>
                <div className="card-body">
                    <div className="table-responsive">
                        <table className="table">
                            <thead>
                                <tr>
                                    <th>Scheduled At</th>
                                    <th>Interviewer</th>
                                    <th>Status</th>
                                    <th>Notes</th>
                                    <th className="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                {loading ? (
                                    <tr>
                                        <td colSpan="5" className="text-center py-4 text-muted">Loading interviews...</td>
                                    </tr>
                                ) : error ? (
                                    <tr>
                                        <td colSpan="5" className="text-center py-4 text-danger">{error}</td>
                                    </tr>
                                ) : interviews.length === 0 ? (
                                    <tr>
                                        <td colSpan="5" className="text-center py-4 text-muted">No interviews scheduled. <a href={createUrl}>Schedule one</a>.</td>
                                    </tr>
                                ) : (
                                    interviews.map((i) => (
                                        <tr key={i.id}>
                                            <td>{formatScheduledAt(i.scheduled_at)}</td>
                                            <td>{i.interviewer?.name || i.interviewer_name || '-'}</td>
                                            <td>
                                                <span className={`badge bg-${statusBadgeClass(i.status)}`}>
                                                    {normalizeStatusLabel(i.status)}
                                                </span>
                                            </td>
                                            <td>{truncateNotes(i.notes, 50)}</td>
                                            <td className="text-end">
                                                <a href={`/applicant-interviews/${i.id}/edit?applicant_id=${i.applicant_id || applicantId || ''}`} className="btn btn-sm btn-outline-secondary"><i className="bi bi-pencil"></i></a>
                                                <form action={`/applicants/${i.applicant_id}/interviews/${i.id}`} method="POST" className="d-inline" onSubmit={(e) => e.preventDefault()}>
                                                    <input type="hidden" name="_token" value={csrfToken} />
                                                    <input type="hidden" name="_method" value="DELETE" />
                                                    <button type="button" className="btn btn-sm btn-outline-danger" onClick={() => onDelete(i)}><i className="bi bi-trash"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    ))
                                )}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    );
}
