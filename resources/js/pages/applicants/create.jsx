import React, { useEffect, useMemo, useState } from 'react';

function getJobPostingIdFromSearch() {
    const params = new URLSearchParams(window.location.search);
    const raw = params.get('job_posting_id') || '';
    return raw && /^\d+$/.test(raw) ? raw : '';
}

function todayIsoDate() {
    return new Date().toISOString().slice(0, 10);
}

export default function RootApplicantsCreate() {
    const pageTitle = 'Add Applicant';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const selectedJobPostingId = getJobPostingIdFromSearch();

    const [jobPostings, setJobPostings] = useState([]);
    const [saving, setSaving] = useState(false);
    const [form, setForm] = useState({
        job_posting_id: selectedJobPostingId,
        first_name: '',
        last_name: '',
        middle_name: '',
        email: '',
        phone: '',
        address: '',
        applied_at: todayIsoDate(),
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

                if (!res.ok) {
                    throw new Error(`Job postings load failed (${res.status})`);
                }

                const payload = await res.json();
                setJobPostings(Array.isArray(payload?.data) ? payload.data : []);
            } catch (err) {
                if (err.name !== 'AbortError') {
                    console.error(err);
                }
            }
        }

        loadJobPostings();
        return () => controller.abort();
    }, []);

    const cancelUrl = useMemo(() => {
        const postingId = form.job_posting_id || selectedJobPostingId;
        return postingId ? `/job-postings/${postingId}` : '/job-postings';
    }, [form.job_posting_id, selectedJobPostingId]);

    const handleChange = (e) => {
        const { name, value } = e.target;
        setForm((prev) => ({ ...prev, [name]: value }));
    };

    const handleSubmit = async (e) => {
        e.preventDefault();
        setSaving(true);

        const payload = new FormData();
        payload.append('_token', csrfToken);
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
            const res = await fetch('/applicants', {
                method: 'POST',
                body: payload,
                credentials: 'same-origin',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (!res.ok) {
                throw new Error(`Create failed (${res.status})`);
            }

            window.location.href = cancelUrl;
        } catch (err) {
            console.error(err);
            window.alert('Unable to save applicant.');
        } finally {
            setSaving(false);
        }
    };

    return (
        <div className="page-content">
            <h1>{pageTitle}</h1>

            <div className="form-card card">
                <div className="card-body">
                    <form action="/applicants" method="POST" onSubmit={handleSubmit}>
                        <input type="hidden" name="_token" value={csrfToken} />
                        <div className="mb-3">
                            <label htmlFor="job_posting_id" className="form-label">Job Posting</label>
                            <select name="job_posting_id" id="job_posting_id" className="form-select" value={form.job_posting_id} onChange={handleChange}>
                                <option value="">- Select (optional) -</option>
                                {jobPostings.map((jp) => (
                                    <option key={jp.id} value={jp.id}>{jp.title || `Job Posting #${jp.id}`}</option>
                                ))}
                            </select>
                        </div>
                        <div className="row g-3">
                            <div className="col-md-4">
                                <label htmlFor="first_name" className="form-label">First Name <span className="text-danger">*</span></label>
                                <input type="text" name="first_name" id="first_name" className="form-control" value={form.first_name} onChange={handleChange} required />
                            </div>
                            <div className="col-md-4">
                                <label htmlFor="last_name" className="form-label">Last Name <span className="text-danger">*</span></label>
                                <input type="text" name="last_name" id="last_name" className="form-control" value={form.last_name} onChange={handleChange} required />
                            </div>
                            <div className="col-md-4">
                                <label htmlFor="middle_name" className="form-label">Middle Name</label>
                                <input type="text" name="middle_name" id="middle_name" className="form-control" value={form.middle_name} onChange={handleChange} />
                            </div>
                        </div>
                        <div className="mb-3 mt-3">
                            <label htmlFor="email" className="form-label">Email <span className="text-danger">*</span></label>
                            <input type="email" name="email" id="email" className="form-control" value={form.email} onChange={handleChange} required />
                        </div>
                        <div className="mb-3">
                            <label htmlFor="phone" className="form-label">Phone</label>
                            <input type="text" name="phone" id="phone" className="form-control" value={form.phone} onChange={handleChange} />
                        </div>
                        <div className="mb-3">
                            <label htmlFor="address" className="form-label">Address</label>
                            <textarea name="address" id="address" className="form-control" rows="2" value={form.address} onChange={handleChange}></textarea>
                        </div>
                        <div className="mb-3">
                            <label htmlFor="applied_at" className="form-label">Applied At</label>
                            <input type="date" name="applied_at" id="applied_at" className="form-control" value={form.applied_at} onChange={handleChange} />
                        </div>
                        <div className="mb-3">
                            <label htmlFor="status" className="form-label">Status</label>
                            <select name="status" id="status" className="form-select" value={form.status} onChange={handleChange}>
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
                            <textarea name="notes" id="notes" className="form-control" rows="3" value={form.notes} onChange={handleChange}></textarea>
                        </div>
                        <div>
                            <button type="submit" className="btn btn-primary" disabled={saving}>{saving ? 'Saving...' : 'Save Applicant'}</button>
                            <a href={cancelUrl} className="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    );
}
