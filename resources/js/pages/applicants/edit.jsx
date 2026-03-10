import React, { useEffect, useMemo, useState } from 'react';

function getApplicantIdFromPath() {
    const match = window.location.pathname.match(/\/applicants\/([^/]+)\/edit\/?$/);
    return match ? match[1] : '';
}

function toIsoDate(value) {
    if (!value) return '';
    const date = new Date(value);
    if (Number.isNaN(date.getTime())) return '';
    return date.toISOString().slice(0, 10);
}

export default function RootApplicantsEdit() {
    const pageTitle = 'Edit Applicant';
    const applicantId = getApplicantIdFromPath();
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    const [jobPostings, setJobPostings] = useState([]);
    const [loading, setLoading] = useState(false);
    const [saving, setSaving] = useState(false);
    const [form, setForm] = useState({
        job_posting_id: '',
        first_name: '',
        last_name: '',
        middle_name: '',
        email: '',
        phone: '',
        address: '',
        applied_at: '',
        status: 'new',
        notes: '',
    });

    useEffect(() => {
        document.title = pageTitle;
    }, []);

    useEffect(() => {
        const controller = new AbortController();

        async function loadJobPostings() {
            try {
                const res = await fetch('/api/job-postings?limit=500', {
                    method: 'GET',
                    credentials: 'same-origin',
                    signal: controller.signal,
                    headers: { Accept: 'application/json' },
                });
                if (!res.ok) throw new Error(`Job postings load failed (${res.status})`);
                const payload = await res.json();
                setJobPostings(Array.isArray(payload?.data) ? payload.data : []);
            } catch (err) {
                if (err.name !== 'AbortError') {
                    console.error(err);
                }
            }
        }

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
                const applicant = await res.json();

                setForm({
                    job_posting_id: applicant?.job_posting_id ? String(applicant.job_posting_id) : '',
                    first_name: applicant?.first_name || '',
                    last_name: applicant?.last_name || '',
                    middle_name: applicant?.middle_name || '',
                    email: applicant?.email || '',
                    phone: applicant?.phone || '',
                    address: applicant?.address || '',
                    applied_at: toIsoDate(applicant?.applied_at),
                    status: applicant?.status || 'new',
                    notes: applicant?.notes || '',
                });
            } catch (err) {
                if (err.name !== 'AbortError') {
                    console.error(err);
                    window.alert('Unable to load applicant details.');
                }
            } finally {
                setLoading(false);
            }
        }

        loadJobPostings();
        loadApplicant();

        return () => controller.abort();
    }, [applicantId]);

    const cancelUrl = useMemo(() => (applicantId ? `/applicants/${applicantId}` : '/applicants'), [applicantId]);

    const handleChange = (e) => {
        const { name, value } = e.target;
        setForm((prev) => ({ ...prev, [name]: value }));
    };

    const handleSubmit = async (e) => {
        e.preventDefault();

        if (!applicantId) {
            window.alert('Missing applicant id in URL.');
            return;
        }

        setSaving(true);
        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('_method', 'PUT');
        payload.append('job_posting_id', form.job_posting_id || '');
        payload.append('first_name', form.first_name || '');
        payload.append('last_name', form.last_name || '');
        payload.append('middle_name', form.middle_name || '');
        payload.append('email', form.email || '');
        payload.append('phone', form.phone || '');
        payload.append('address', form.address || '');
        payload.append('applied_at', form.applied_at || '');
        payload.append('status', form.status || 'new');
        payload.append('notes', form.notes || '');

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
                throw new Error(`Update failed (${res.status})`);
            }

            window.location.href = cancelUrl;
        } catch (err) {
            console.error(err);
            window.alert('Unable to update applicant.');
        } finally {
            setSaving(false);
        }
    };

    return (
        <div className="page-content">
            <h1>{pageTitle}</h1>

            <div className="form-card card">
                <div className="card-body">
                    <form action={applicantId ? `/applicants/${applicantId}` : '#'} method="POST" onSubmit={handleSubmit}>
                        <input type="hidden" name="_token" value={csrfToken} />
                        <input type="hidden" name="_method" value="PUT" />
                        <div className="mb-3">
                            <label htmlFor="job_posting_id" className="form-label">Job Posting</label>
                            <select name="job_posting_id" id="job_posting_id" className="form-select" value={form.job_posting_id} onChange={handleChange} disabled={loading}>
                                <option value="">- Select (optional) -</option>
                                {jobPostings.map((jp) => (
                                    <option key={jp.id} value={jp.id}>{jp.title || `Job Posting #${jp.id}`}</option>
                                ))}
                            </select>
                        </div>
                        <div className="row g-3">
                            <div className="col-md-4">
                                <label htmlFor="first_name" className="form-label">First Name <span className="text-danger">*</span></label>
                                <input type="text" name="first_name" id="first_name" className="form-control" value={form.first_name} onChange={handleChange} required disabled={loading} />
                            </div>
                            <div className="col-md-4">
                                <label htmlFor="last_name" className="form-label">Last Name <span className="text-danger">*</span></label>
                                <input type="text" name="last_name" id="last_name" className="form-control" value={form.last_name} onChange={handleChange} required disabled={loading} />
                            </div>
                            <div className="col-md-4">
                                <label htmlFor="middle_name" className="form-label">Middle Name</label>
                                <input type="text" name="middle_name" id="middle_name" className="form-control" value={form.middle_name} onChange={handleChange} disabled={loading} />
                            </div>
                        </div>
                        <div className="mb-3 mt-3">
                            <label htmlFor="email" className="form-label">Email <span className="text-danger">*</span></label>
                            <input type="email" name="email" id="email" className="form-control" value={form.email} onChange={handleChange} required disabled={loading} />
                        </div>
                        <div className="mb-3">
                            <label htmlFor="phone" className="form-label">Phone</label>
                            <input type="text" name="phone" id="phone" className="form-control" value={form.phone} onChange={handleChange} disabled={loading} />
                        </div>
                        <div className="mb-3">
                            <label htmlFor="address" className="form-label">Address</label>
                            <textarea name="address" id="address" className="form-control" rows="2" value={form.address} onChange={handleChange} disabled={loading}></textarea>
                        </div>
                        <div className="mb-3">
                            <label htmlFor="applied_at" className="form-label">Applied At</label>
                            <input type="date" name="applied_at" id="applied_at" className="form-control" value={form.applied_at} onChange={handleChange} disabled={loading} />
                        </div>
                        <div className="mb-3">
                            <label htmlFor="status" className="form-label">Status</label>
                            <select name="status" id="status" className="form-select" value={form.status} onChange={handleChange} disabled={loading}>
                                <option value="new">New</option>
                                <option value="screening">Screening</option>
                                <option value="interviewed">Interviewed</option>
                                <option value="offered">Offered</option>
                                <option value="hired">Hired</option>
                                <option value="rejected">Rejected</option>
                            </select>
                        </div>
                        <div className="mb-3">
                            <label htmlFor="notes" className="form-label">Notes</label>
                            <textarea name="notes" id="notes" className="form-control" rows="3" value={form.notes} onChange={handleChange} disabled={loading}></textarea>
                        </div>
                        <div>
                            <button type="submit" className="btn btn-primary" disabled={saving || loading}>{saving ? 'Saving...' : 'Update Applicant'}</button>
                            <a href={cancelUrl} className="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    );
}
