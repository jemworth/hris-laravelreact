import React, { useEffect, useState } from 'react';

function getIdFromPath() {
    const match = window.location.pathname.match(/\/job-postings\/([^/]+)\/?$/);
    return match ? match[1] : '';
}

function formatDate(value) {
    if (!value) return '-';
    const d = new Date(value);
    if (Number.isNaN(d.getTime())) return '-';
    return d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
}

export default function RootJobPostingsShow() {
    const id = getIdFromPath();
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [jobPosting, setJobPosting] = useState(null);
    const [applicants, setApplicants] = useState([]);

    useEffect(() => { document.title = 'Job Posting Details'; }, []);
    useEffect(() => {
        const controller = new AbortController();
        async function loadData() {
            if (!id) return;
            try {
                const [postingRes, applicantsRes] = await Promise.all([
                    fetch(`/api/job-postings/${id}`, { method: 'GET', credentials: 'same-origin', headers: { Accept: 'application/json' }, signal: controller.signal }),
                    fetch('/api/applicants?limit=5000', { method: 'GET', credentials: 'same-origin', headers: { Accept: 'application/json' }, signal: controller.signal }),
                ]);
                if (postingRes.ok) setJobPosting(await postingRes.json());
                if (applicantsRes.ok) {
                    const payload = await applicantsRes.json();
                    const rows = Array.isArray(payload?.data) ? payload.data : [];
                    setApplicants(rows.filter((a) => String(a.job_posting_id || '') === String(id)));
                }
            } catch (err) {
                if (err.name !== 'AbortError') console.error(err);
            }
        }
        loadData();
        return () => controller.abort();
    }, [id]);

    const onDeleteApplicant = async (applicantId) => {
        if (!window.confirm('Delete this applicant?')) return;
        const body = new FormData();
        body.append('_token', csrfToken);
        body.append('_method', 'DELETE');
        try {
            const res = await fetch(`/applicants/${applicantId}`, { method: 'POST', body, credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            if (!res.ok) throw new Error(`Delete failed (${res.status})`);
            setApplicants((prev) => prev.filter((a) => String(a.id) !== String(applicantId)));
        } catch (err) {
            console.error(err);
            window.alert('Unable to delete applicant.');
        }
    };

    if (!id) return <div className="page-content"><h1>Job Posting Details</h1><div className="alert alert-info">Missing job posting id in URL.</div></div>;

    return (
        <div className="page-content">
            <h1>Job Posting Details</h1>
            <div className="d-flex justify-content-between align-items-center mb-3"><nav aria-label="breadcrumb"><ol className="breadcrumb mb-0"><li className="breadcrumb-item"><a href="/job-postings">Job Postings</a></li><li className="breadcrumb-item active">{jobPosting?.title || 'Details'}</li></ol></nav><div className="d-flex gap-2"><a href={`/applicants/create?job_posting_id=${id}`} className="btn btn-primary btn-sm"><i className="bi bi-person-plus me-1"></i>Add Applicant</a><a href={`/job-postings/${id}/edit`} className="btn btn-outline-secondary btn-sm">Edit</a><a href="/job-postings" className="btn btn-outline-secondary btn-sm">Back</a></div></div>
            <div className="detail-card card mb-4"><div className="card-header">{jobPosting?.title || '-'}</div><div className="card-body"><div className="detail-row"><span className="detail-label">Department</span><span className="detail-value">{jobPosting?.department?.name || '-'}</span></div><div className="detail-row"><span className="detail-label">Position</span><span className="detail-value">{jobPosting?.position?.name || '-'}</span></div><div className="detail-row"><span className="detail-label">Status</span><span className="detail-value"><span className={`badge bg-${String(jobPosting?.status || 'open').toLowerCase() === 'open' ? 'success' : 'secondary'}`}>{String(jobPosting?.status || 'open')}</span></span></div><div className="detail-row"><span className="detail-label">Salary Range</span><span className="detail-value">{jobPosting?.salary_min || jobPosting?.salary_max ? `PHP ${Number(jobPosting?.salary_min || 0).toLocaleString()} - PHP ${Number(jobPosting?.salary_max || 0).toLocaleString()}` : '-'}</span></div><div className="detail-row"><span className="detail-label">Posted</span><span className="detail-value">{formatDate(jobPosting?.posted_at)}</span></div><div className="detail-row"><span className="detail-label">Closing Date</span><span className="detail-value">{formatDate(jobPosting?.closing_date)}</span></div>{jobPosting?.description ? <div className="detail-row"><span className="detail-label">Description</span><span className="detail-value" style={{ whiteSpace: 'pre-wrap' }}>{jobPosting.description}</span></div> : null}{jobPosting?.requirements ? <div className="detail-row"><span className="detail-label">Requirements</span><span className="detail-value" style={{ whiteSpace: 'pre-wrap' }}>{jobPosting.requirements}</span></div> : null}</div></div>
            <div className="page-card"><div className="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center"><h6 className="mb-0">Applicants ({applicants.length})</h6><a href={`/applicants/create?job_posting_id=${id}`} className="btn btn-sm btn-primary"><i className="bi bi-person-plus me-1"></i>Add Applicant</a></div><div className="table-responsive"><table className="table"><thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Applied</th><th>Status</th><th className="text-end">Actions</th></tr></thead><tbody>{applicants.length === 0 ? <tr><td colSpan="6" className="text-center py-4 text-muted">No applicants yet.</td></tr> : applicants.map((applicant) => <tr key={applicant.id}><td>{applicant.full_name || '-'}</td><td>{applicant.email || '-'}</td><td>{applicant.phone || '-'}</td><td>{formatDate(applicant.applied_at)}</td><td><span className="badge bg-secondary">{String(applicant.status || 'new')}</span></td><td className="text-end"><a href={`/applicants/${applicant.id}`} className="btn btn-sm btn-outline-primary btn-action"><i className="bi bi-eye"></i></a><a href={`/applicants/${applicant.id}/edit`} className="btn btn-sm btn-outline-secondary btn-action"><i className="bi bi-pencil"></i></a><button type="button" className="btn btn-sm btn-outline-danger btn-action" onClick={() => onDeleteApplicant(applicant.id)}><i className="bi bi-trash"></i></button></td></tr>)}</tbody></table></div></div>
        </div>
    );
}
