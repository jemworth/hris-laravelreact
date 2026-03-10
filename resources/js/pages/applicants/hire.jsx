import React, { useEffect, useMemo, useState } from 'react';

function getApplicantIdFromPath() {
    const match = window.location.pathname.match(/\/applicants\/([^/]+)\/hire\/?$/);
    return match ? match[1] : '';
}

function todayIsoDate() {
    return new Date().toISOString().slice(0, 10);
}

export default function RootApplicantsHire() {
    const pageTitle = 'Hire Applicant';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const applicantId = getApplicantIdFromPath();

    const [applicant, setApplicant] = useState(null);
    const [jobPosting, setJobPosting] = useState(null);
    const [positions, setPositions] = useState([]);
    const [departments, setDepartments] = useState([]);
    const [saving, setSaving] = useState(false);
    const [loading, setLoading] = useState(false);
    const [form, setForm] = useState({
        position_id: '',
        department_id: '',
        monthly_salary: '',
        date_hired: todayIsoDate(),
        employment_type: 'Regular',
    });

    useEffect(() => {
        document.title = pageTitle;
    }, []);

    useEffect(() => {
        const controller = new AbortController();

        async function loadData() {
            setLoading(true);
            try {
                const [applicantRes, positionsRes, departmentsRes] = await Promise.all([
                    fetch(`/api/applicants/${applicantId}`, {
                        method: 'GET',
                        credentials: 'same-origin',
                        signal: controller.signal,
                        headers: { Accept: 'application/json' },
                    }),
                    fetch('/api/positions?limit=500', {
                        method: 'GET',
                        credentials: 'same-origin',
                        signal: controller.signal,
                        headers: { Accept: 'application/json' },
                    }),
                    fetch('/api/departments?limit=500', {
                        method: 'GET',
                        credentials: 'same-origin',
                        signal: controller.signal,
                        headers: { Accept: 'application/json' },
                    }),
                ]);

                if (applicantRes.ok) {
                    const applicantPayload = await applicantRes.json();
                    setApplicant(applicantPayload || null);

                    if (applicantPayload?.job_posting_id) {
                        const jobRes = await fetch(`/api/job-postings/${applicantPayload.job_posting_id}`, {
                            method: 'GET',
                            credentials: 'same-origin',
                            signal: controller.signal,
                            headers: { Accept: 'application/json' },
                        });

                        if (jobRes.ok) {
                            const jobPayload = await jobRes.json();
                            setJobPosting(jobPayload || null);

                            setForm((prev) => ({
                                ...prev,
                                position_id: jobPayload?.position_id ? String(jobPayload.position_id) : prev.position_id,
                                department_id: jobPayload?.department_id ? String(jobPayload.department_id) : prev.department_id,
                                monthly_salary: jobPayload?.salary_min ? String(jobPayload.salary_min) : prev.monthly_salary,
                                employment_type: jobPayload?.employment_type || prev.employment_type,
                            }));
                        }
                    }
                }

                if (positionsRes.ok) {
                    const positionsPayload = await positionsRes.json();
                    setPositions(Array.isArray(positionsPayload?.data) ? positionsPayload.data : []);
                }

                if (departmentsRes.ok) {
                    const departmentsPayload = await departmentsRes.json();
                    setDepartments(Array.isArray(departmentsPayload?.data) ? departmentsPayload.data : []);
                }
            } catch (err) {
                if (err.name !== 'AbortError') {
                    console.error(err);
                }
            } finally {
                setLoading(false);
            }
        }

        if (applicantId) {
            loadData();
        }

        return () => controller.abort();
    }, [applicantId]);

    const applicantName = useMemo(() => {
        if (!applicant) return applicantId ? `Applicant #${applicantId}` : 'Applicant';
        return applicant.full_name || applicant.name || [applicant.first_name, applicant.middle_name, applicant.last_name].filter(Boolean).join(' ') || `Applicant #${applicant.id}`;
    }, [applicant, applicantId]);

    const backUrl = applicantId ? `/applicants/${applicantId}` : '/applicants';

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
        payload.append('position_id', form.position_id || '');
        payload.append('department_id', form.department_id || '');
        payload.append('monthly_salary', form.monthly_salary || '');
        payload.append('date_hired', form.date_hired || '');
        payload.append('employment_type', form.employment_type || 'Regular');

        try {
            const res = await fetch(`/applicants/${applicantId}/hire`, {
                method: 'POST',
                body: payload,
                credentials: 'same-origin',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (!res.ok) {
                throw new Error(`Hire failed (${res.status})`);
            }

            if (res.redirected && res.url) {
                window.location.href = res.url;
                return;
            }

            window.location.href = '/employees';
        } catch (err) {
            console.error(err);
            window.alert('Unable to hire applicant.');
        } finally {
            setSaving(false);
        }
    };

    return (
        <div className="page-content">
            <h1>{pageTitle}</h1>

            <div className="mb-3">
                <nav aria-label="breadcrumb">
                    <ol className="breadcrumb mb-0">
                        <li className="breadcrumb-item"><a href="/job-postings">Job Postings</a></li>
                        {applicant?.job_posting_id ? (
                            <li className="breadcrumb-item"><a href={`/job-postings/${applicant.job_posting_id}`}>{jobPosting?.title || `Job Posting #${applicant.job_posting_id}`}</a></li>
                        ) : null}
                        <li className="breadcrumb-item"><a href={backUrl}>{applicantName}</a></li>
                        <li className="breadcrumb-item active">Hire</li>
                    </ol>
                </nav>
            </div>

            <div className="page-card">
                <div className="card-header">Hire {applicantName}</div>
                <div className="card-body">
                    <p className="text-muted">This will create an employee record and onboarding tasks from templates.</p>
                    <form action={applicantId ? `/applicants/${applicantId}/hire` : '#'} method="POST" onSubmit={handleSubmit}>
                        <input type="hidden" name="_token" value={csrfToken} />
                        <div className="row">
                            <div className="col-md-6 mb-3">
                                <label htmlFor="position_id" className="form-label">Position <span className="text-danger">*</span></label>
                                <select name="position_id" id="position_id" className="form-select" value={form.position_id} onChange={handleChange} required disabled={loading}>
                                    <option value="">Select position</option>
                                    {positions.map((pos) => (
                                        <option key={pos.id} value={pos.id}>{pos.name || `Position #${pos.id}`}</option>
                                    ))}
                                </select>
                            </div>
                            <div className="col-md-6 mb-3">
                                <label htmlFor="department_id" className="form-label">Department</label>
                                <select name="department_id" id="department_id" className="form-select" value={form.department_id} onChange={handleChange} disabled={loading}>
                                    <option value="">Select department</option>
                                    {departments.map((dept) => (
                                        <option key={dept.id} value={dept.id}>{dept.name || `Department #${dept.id}`}</option>
                                    ))}
                                </select>
                            </div>
                        </div>
                        <div className="row">
                            <div className="col-md-6 mb-3">
                                <label htmlFor="monthly_salary" className="form-label">Monthly Salary <span className="text-danger">*</span></label>
                                <input type="number" name="monthly_salary" id="monthly_salary" className="form-control" value={form.monthly_salary} onChange={handleChange} step="0.01" min="0" required disabled={loading} />
                            </div>
                            <div className="col-md-6 mb-3">
                                <label htmlFor="date_hired" className="form-label">Date Hired <span className="text-danger">*</span></label>
                                <input type="date" name="date_hired" id="date_hired" className="form-control" value={form.date_hired} onChange={handleChange} required disabled={loading} />
                            </div>
                        </div>
                        <div className="mb-3">
                            <label htmlFor="employment_type" className="form-label">Employment Type</label>
                            <select name="employment_type" id="employment_type" className="form-select" value={form.employment_type} onChange={handleChange} disabled={loading}>
                                <option value="Regular">Regular</option>
                                <option value="Contractual">Contractual</option>
                                <option value="Probationary">Probationary</option>
                            </select>
                        </div>
                        <div className="d-flex gap-2">
                            <button type="submit" className="btn btn-primary" disabled={saving || loading}>{saving ? 'Saving...' : 'Hire & Create Employee'}</button>
                            <a href={backUrl} className="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    );
}
