import React, { useEffect, useMemo, useState } from 'react';

function getApplicantIdFromSearch() {
    const params = new URLSearchParams(window.location.search);
    const raw = params.get('applicant_id') || '';
    return raw && /^\d+$/.test(raw) ? raw : '';
}

function todayIsoDate() {
    return new Date().toISOString().slice(0, 10);
}

export default function RootOfferLettersCreate() {
    const pageTitle = 'Create Offer Letter';
    const applicantId = getApplicantIdFromSearch();
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    const [applicant, setApplicant] = useState(null);
    const [positions, setPositions] = useState([]);
    const [jobPosting, setJobPosting] = useState(null);
    const [saving, setSaving] = useState(false);
    const [form, setForm] = useState({ position_id: '', salary: '', start_date: todayIsoDate(), notes: '' });

    useEffect(() => {
        document.title = pageTitle;
    }, []);

    useEffect(() => {
        const controller = new AbortController();
        async function loadAll() {
            if (!applicantId) return;
            try {
                const [appRes, posRes] = await Promise.all([
                    fetch(`/api/applicants/${applicantId}`, { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } }),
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
                            setForm((prev) => ({
                                ...prev,
                                position_id: jp?.position_id ? String(jp.position_id) : prev.position_id,
                                salary: jp?.salary_min != null ? String(jp.salary_min) : prev.salary,
                            }));
                        }
                    }
                }

                if (posRes.ok) {
                    const p = await posRes.json();
                    setPositions(Array.isArray(p?.data) ? p.data : []);
                }
            } catch (err) {
                if (err.name !== 'AbortError') console.error(err);
            }
        }
        loadAll();
        return () => controller.abort();
    }, [applicantId]);

    const applicantName = useMemo(() => {
        if (!applicant) return applicantId ? `Applicant #${applicantId}` : 'Applicant';
        return applicant.full_name || applicant.name || [applicant.first_name, applicant.middle_name, applicant.last_name].filter(Boolean).join(' ') || `Applicant #${applicant.id}`;
    }, [applicant, applicantId]);

    const onChange = (e) => {
        const { name, value } = e.target;
        setForm((prev) => ({ ...prev, [name]: value }));
    };

    const onSubmit = async (e) => {
        e.preventDefault();
        if (!applicantId) return;
        setSaving(true);

        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('position_id', form.position_id || '');
        payload.append('salary', form.salary || '');
        payload.append('start_date', form.start_date || '');
        payload.append('notes', form.notes || '');

        try {
            const res = await fetch(`/applicants/${applicantId}/offer-letters`, {
                method: 'POST',
                body: payload,
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!res.ok) throw new Error(`Create failed (${res.status})`);
            window.location.href = `/offer-letters?applicant_id=${applicantId}`;
        } catch (err) {
            console.error(err);
            window.alert('Unable to create offer letter.');
        } finally {
            setSaving(false);
        }
    };

    if (!applicantId) return <div className="page-content"><h1>{pageTitle}</h1><div className="alert alert-info">Missing `applicant_id` in URL.</div></div>;

    return (
        <div className="page-content">
            <h1>{pageTitle}</h1>
            <div className="mb-3">
                <nav aria-label="breadcrumb">
                    <ol className="breadcrumb mb-0">
                        <li className="breadcrumb-item"><a href={`/applicants/${applicantId}`}>{applicantName}</a></li>
                        <li className="breadcrumb-item"><a href={`/offer-letters?applicant_id=${applicantId}`}>Offer Letters</a></li>
                        <li className="breadcrumb-item active">Create</li>
                    </ol>
                </nav>
            </div>

            <div className="page-card">
                <div className="card-header">Create Offer Letter</div>
                <div className="card-body">
                    <form action={`/applicants/${applicantId}/offer-letters`} method="POST" onSubmit={onSubmit}>
                        <input type="hidden" name="_token" value={csrfToken} />
                        <div className="mb-3">
                            <label htmlFor="position_id" className="form-label">Position <span className="text-danger">*</span></label>
                            <select name="position_id" id="position_id" className="form-select" value={form.position_id} onChange={onChange} required>
                                <option value="">Select position</option>
                                {positions.map((pos) => <option key={pos.id} value={pos.id}>{pos.name}</option>)}
                            </select>
                        </div>
                        <div className="mb-3">
                            <label htmlFor="salary" className="form-label">Salary <span className="text-danger">*</span></label>
                            <input type="number" name="salary" id="salary" className="form-control" value={form.salary} onChange={onChange} step="0.01" min="0" required />
                        </div>
                        <div className="mb-3">
                            <label htmlFor="start_date" className="form-label">Start Date <span className="text-danger">*</span></label>
                            <input type="date" name="start_date" id="start_date" className="form-control" value={form.start_date} onChange={onChange} required />
                        </div>
                        <div className="mb-3">
                            <label htmlFor="notes" className="form-label">Notes</label>
                            <textarea name="notes" id="notes" className="form-control" rows="3" value={form.notes} onChange={onChange}></textarea>
                        </div>
                        <div className="d-flex gap-2">
                            <button type="submit" className="btn btn-primary" disabled={saving}>{saving ? 'Saving...' : 'Create'}</button>
                            <a href={`/offer-letters?applicant_id=${applicantId}`} className="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    );
}
