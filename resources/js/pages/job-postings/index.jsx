import React, { useEffect, useMemo, useState } from 'react';

function formatDate(value) {
    if (!value) return '-';
    const d = new Date(value);
    if (Number.isNaN(d.getTime())) return '-';
    return d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
}

export default function RootJobPostingsIndex() {
    const pageTitle = 'Job Postings';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [rows, setRows] = useState([]);
    const [search, setSearch] = useState('');

    useEffect(() => { document.title = pageTitle; }, []);
    useEffect(() => {
        const controller = new AbortController();
        async function loadRows() {
            try {
                const res = await fetch('/api/job-postings?limit=5000', { method: 'GET', credentials: 'same-origin', headers: { Accept: 'application/json' }, signal: controller.signal });
                if (!res.ok) throw new Error(`Load failed (${res.status})`);
                const payload = await res.json();
                setRows(Array.isArray(payload?.data) ? payload.data : []);
            } catch (err) {
                if (err.name !== 'AbortError') console.error(err);
            }
        }
        loadRows();
        return () => controller.abort();
    }, []);

    const filtered = useMemo(() => {
        const q = search.trim().toLowerCase();
        if (!q) return rows;
        return rows.filter((posting) => [posting.title, posting.status, posting?.department?.name, posting?.position?.name].some((v) => String(v || '').toLowerCase().includes(q)));
    }, [rows, search]);

    const onDelete = async (id) => {
        if (!window.confirm('Delete this job posting?')) return;
        const body = new FormData();
        body.append('_token', csrfToken);
        body.append('_method', 'DELETE');
        try {
            const res = await fetch(`/job-postings/${id}`, { method: 'POST', body, credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            if (!res.ok) throw new Error(`Delete failed (${res.status})`);
            setRows((prev) => prev.filter((item) => String(item.id) !== String(id)));
        } catch (err) {
            console.error(err);
            window.alert('Unable to delete job posting.');
        }
    };

    return (
        <div className="page-content">
            <h1>{pageTitle}</h1>
            <div className="page-toolbar"><form className="toolbar-filters d-flex gap-2 align-items-center flex-wrap" onSubmit={(e) => e.preventDefault()}><input type="text" className="form-control" value={search} onChange={(e) => setSearch(e.target.value)} placeholder="Search job postings..." /></form><a href="/job-postings/create" className="btn btn-primary"><i className="bi bi-plus-lg me-1"></i>Add Job Posting</a></div>
            <div className="page-card"><div className="table-responsive"><table className="table"><thead><tr><th>Title</th><th>Department</th><th>Position</th><th>Posted</th><th>Status</th><th>Openings</th><th className="text-end">Actions</th></tr></thead><tbody>{filtered.length === 0 ? <tr><td colSpan="7" className="text-center py-4 text-muted">No job postings found.</td></tr> : filtered.map((posting) => <tr key={posting.id}><td>{posting.title || '-'}</td><td>{posting?.department?.name || '-'}</td><td>{posting?.position?.name || '-'}</td><td>{formatDate(posting.posted_at)}</td><td><span className={`badge bg-${String(posting.status || 'open').toLowerCase() === 'open' ? 'success' : 'secondary'}`}>{String(posting.status || 'open')}</span></td><td>{posting.openings ?? '-'}</td><td className="text-end"><a href={`/job-postings/${posting.id}`} className="btn btn-sm btn-outline-primary btn-action"><i className="bi bi-eye"></i></a><a href={`/applicants/create?job_posting_id=${posting.id}`} className="btn btn-sm btn-outline-info btn-action" title="Add Applicant"><i className="bi bi-person-plus"></i></a><a href={`/job-postings/${posting.id}/edit`} className="btn btn-sm btn-outline-secondary btn-action"><i className="bi bi-pencil"></i></a><button type="button" className="btn btn-sm btn-outline-danger btn-action" onClick={() => onDelete(posting.id)}><i className="bi bi-trash"></i></button></td></tr>)}</tbody></table></div></div>
        </div>
    );
}
