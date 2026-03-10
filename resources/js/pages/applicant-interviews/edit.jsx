import React, { useEffect, useMemo, useState } from 'react';

function getInterviewIdFromPath() {
    const match = window.location.pathname.match(/\/applicant-interviews\/([^/]+)\/edit\/?$/);
    return match ? match[1] : '';
}

function getApplicantIdFromSearch() {
    const params = new URLSearchParams(window.location.search);
    const raw = params.get('applicant_id') || '';
    return raw && /^\d+$/.test(raw) ? raw : '';
}

function toDateTimeLocal(value) {
    if (!value) return '';
    const date = new Date(value);
    if (Number.isNaN(date.getTime())) return '';
    return `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}-${String(date.getDate()).padStart(2, '0')}T${String(date.getHours()).padStart(2, '0')}:${String(date.getMinutes()).padStart(2, '0')}`;
}

export default function RootApplicantInterviewsEdit() {
    const pageTitle = 'Edit Interview';
    const interviewId = getInterviewIdFromPath();
    const applicantIdFromSearch = getApplicantIdFromSearch();
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    const [applicantId, setApplicantId] = useState(applicantIdFromSearch);
    const [applicant, setApplicant] = useState(null);
    const [users, setUsers] = useState([]);
    const [loading, setLoading] = useState(false);
    const [saving, setSaving] = useState(false);
    const [form, setForm] = useState({
        scheduled_at: '',
        interviewer_id: '',
        status: 'scheduled',
        notes: '',
    });

    useEffect(() => {
        document.title = pageTitle;
    }, []);

    useEffect(() => {
        const controller = new AbortController();

        async function loadInterview() {
            if (!interviewId) return;
            setLoading(true);

            try {
                const res = await fetch(`/api/applicant-interviews/${interviewId}`, {
                    method: 'GET',
                    credentials: 'same-origin',
                    signal: controller.signal,
                    headers: { Accept: 'application/json' },
                });
                if (!res.ok) throw new Error(`Interview load failed (${res.status})`);
                const interview = await res.json();

                if (interview?.applicant_id) {
                    setApplicantId(String(interview.applicant_id));
                }

                setForm({
                    scheduled_at: toDateTimeLocal(interview?.scheduled_at),
                    interviewer_id: interview?.interviewer_id ? String(interview.interviewer_id) : '',
                    status: interview?.status || 'scheduled',
                    notes: interview?.notes || '',
                });
            } catch (err) {
                if (err.name !== 'AbortError') {
                    console.error(err);
                    window.alert('Unable to load interview details.');
                }
            } finally {
                setLoading(false);
            }
        }

        async function loadUsers() {
            try {
                const res = await fetch('/api/users?limit=500', {
                    method: 'GET',
                    credentials: 'same-origin',
                    signal: controller.signal,
                    headers: { Accept: 'application/json' },
                });
                if (!res.ok) throw new Error(`Users load failed (${res.status})`);
                const payload = await res.json();
                setUsers(Array.isArray(payload?.data) ? payload.data : []);
            } catch (err) {
                if (err.name !== 'AbortError') console.error(err);
            }
        }

        loadInterview();
        loadUsers();
        return () => controller.abort();
    }, [interviewId]);

    useEffect(() => {
        const controller = new AbortController();

        async function loadApplicant() {
            if (!applicantId) return;
            try {
                const res = await fetch(`/api/applicants/${applicantId}`, {
                    method: 'GET',
                    credentials: 'same-origin',
                    signal: controller.signal,
                    headers: { Accept: 'application/json' },
                });
                if (!res.ok) return;
                const payload = await res.json();
                setApplicant(payload || null);
            } catch (err) {
                if (err.name !== 'AbortError') console.error(err);
            }
        }

        loadApplicant();
        return () => controller.abort();
    }, [applicantId]);

    const applicantName = useMemo(() => {
        if (!applicant) return applicantId ? `Applicant #${applicantId}` : 'Applicant';
        return applicant.full_name || applicant.name || [applicant.first_name, applicant.middle_name, applicant.last_name].filter(Boolean).join(' ') || `Applicant #${applicant.id}`;
    }, [applicant, applicantId]);

    const backUrl = applicantId ? `/applicant-interviews?applicant_id=${applicantId}` : '/applicant-interviews';

    const onChange = (e) => {
        const { name, value } = e.target;
        setForm((prev) => ({ ...prev, [name]: value }));
    };

    const onSubmit = async (e) => {
        e.preventDefault();

        if (!interviewId || !applicantId) {
            window.alert('Missing applicant or interview context.');
            return;
        }

        setSaving(true);
        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('_method', 'PUT');
        payload.append('scheduled_at', form.scheduled_at || '');
        payload.append('interviewer_id', form.interviewer_id || '');
        payload.append('status', form.status || 'scheduled');
        payload.append('notes', form.notes || '');

        try {
            const res = await fetch(`/applicants/${applicantId}/interviews/${interviewId}`, {
                method: 'POST',
                body: payload,
                credentials: 'same-origin',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (!res.ok) throw new Error(`Update failed (${res.status})`);
            window.location.href = backUrl;
        } catch (err) {
            console.error(err);
            window.alert('Unable to update interview.');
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
                        <li className="breadcrumb-item"><a href={applicantId ? `/applicants/${applicantId}` : '/applicants'}>{applicantName}</a></li>
                        <li className="breadcrumb-item"><a href={backUrl}>Interviews</a></li>
                        <li className="breadcrumb-item active">Edit</li>
                    </ol>
                </nav>
            </div>

            <div className="page-card">
                <div className="card-header">Edit Interview</div>
                <div className="card-body">
                    <form action={applicantId && interviewId ? `/applicants/${applicantId}/interviews/${interviewId}` : '#'} method="POST" onSubmit={onSubmit}>
                        <input type="hidden" name="_token" value={csrfToken} />
                        <input type="hidden" name="_method" value="PUT" />
                        <div className="mb-3">
                            <label htmlFor="scheduled_at" className="form-label">Date and Time <span className="text-danger">*</span></label>
                            <input type="datetime-local" name="scheduled_at" id="scheduled_at" className="form-control" value={form.scheduled_at} onChange={onChange} required disabled={loading} />
                        </div>
                        <div className="mb-3">
                            <label htmlFor="interviewer_id" className="form-label">Interviewer</label>
                            <select name="interviewer_id" id="interviewer_id" className="form-select" value={form.interviewer_id} onChange={onChange} disabled={loading}>
                                <option value="">Select interviewer</option>
                                {users.map((user) => (
                                    <option key={user.id} value={user.id}>{user.name || user.username || `User #${user.id}`}</option>
                                ))}
                            </select>
                        </div>
                        <div className="mb-3">
                            <label htmlFor="status" className="form-label">Status <span className="text-danger">*</span></label>
                            <select name="status" id="status" className="form-select" value={form.status} onChange={onChange} required disabled={loading}>
                                <option value="scheduled">Scheduled</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled</option>
                                <option value="no_show">No show</option>
                            </select>
                        </div>
                        <div className="mb-3">
                            <label htmlFor="notes" className="form-label">Notes</label>
                            <textarea name="notes" id="notes" className="form-control" rows="3" value={form.notes} onChange={onChange} disabled={loading}></textarea>
                        </div>
                        <div className="d-flex gap-2">
                            <button type="submit" className="btn btn-primary" disabled={saving || loading}>{saving ? 'Saving...' : 'Update'}</button>
                            <a href={backUrl} className="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    );
}
