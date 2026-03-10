import React, { useEffect, useMemo, useState } from 'react';

function getApplicantIdFromSearch() {
    const params = new URLSearchParams(window.location.search);
    const raw = params.get('applicant_id') || '';
    return raw && /^\d+$/.test(raw) ? raw : '';
}

export default function RootApplicantInterviewsCreate() {
    const pageTitle = 'Schedule Interview';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const applicantId = getApplicantIdFromSearch();

    const [applicant, setApplicant] = useState(null);
    const [users, setUsers] = useState([]);
    const [saving, setSaving] = useState(false);
    const [form, setForm] = useState({
        scheduled_at: '',
        interviewer_id: '',
        notes: '',
    });

    useEffect(() => {
        document.title = pageTitle;
    }, []);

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
                if (res.ok) {
                    const payload = await res.json();
                    setApplicant(payload || null);
                }
            } catch (err) {
                if (err.name !== 'AbortError') console.error(err);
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

        loadApplicant();
        loadUsers();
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

        if (!applicantId) {
            window.alert('Missing applicant id in URL.');
            return;
        }

        setSaving(true);
        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('scheduled_at', form.scheduled_at || '');
        payload.append('interviewer_id', form.interviewer_id || '');
        payload.append('notes', form.notes || '');

        try {
            const res = await fetch(`/applicants/${applicantId}/interviews`, {
                method: 'POST',
                body: payload,
                credentials: 'same-origin',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (!res.ok) throw new Error(`Create failed (${res.status})`);
            window.location.href = backUrl;
        } catch (err) {
            console.error(err);
            window.alert('Unable to schedule interview.');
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
                        <li className="breadcrumb-item active">Schedule</li>
                    </ol>
                </nav>
            </div>

            <div className="page-card">
                <div className="card-header">Schedule Interview</div>
                <div className="card-body">
                    <form action={applicantId ? `/applicants/${applicantId}/interviews` : '#'} method="POST" onSubmit={onSubmit}>
                        <input type="hidden" name="_token" value={csrfToken} />
                        <div className="mb-3">
                            <label htmlFor="scheduled_at" className="form-label">Date and Time <span className="text-danger">*</span></label>
                            <input type="datetime-local" name="scheduled_at" id="scheduled_at" className="form-control" value={form.scheduled_at} onChange={onChange} required />
                        </div>
                        <div className="mb-3">
                            <label htmlFor="interviewer_id" className="form-label">Interviewer</label>
                            <select name="interviewer_id" id="interviewer_id" className="form-select" value={form.interviewer_id} onChange={onChange}>
                                <option value="">Select interviewer</option>
                                {users.map((user) => (
                                    <option key={user.id} value={user.id}>{user.name || user.username || `User #${user.id}`}</option>
                                ))}
                            </select>
                        </div>
                        <div className="mb-3">
                            <label htmlFor="notes" className="form-label">Notes</label>
                            <textarea name="notes" id="notes" className="form-control" rows="3" value={form.notes} onChange={onChange}></textarea>
                        </div>
                        <div className="d-flex gap-2">
                            <button type="submit" className="btn btn-primary" disabled={saving}>{saving ? 'Scheduling...' : 'Schedule'}</button>
                            <a href={backUrl} className="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    );
}
