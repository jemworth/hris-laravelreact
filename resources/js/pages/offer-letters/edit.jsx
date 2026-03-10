import React, { useEffect, useMemo, useState } from 'react';

function getOfferIdFromPath() {
    const match = window.location.pathname.match(/\/offer-letters\/([^/]+)\/edit\/?$/);
    return match ? match[1] : '';
}

function getApplicantIdFromSearch() {
    const params = new URLSearchParams(window.location.search);
    const raw = params.get('applicant_id') || '';
    return raw && /^\d+$/.test(raw) ? raw : '';
}

function toIsoDate(value) {
    if (!value) return '';
    const d = new Date(value);
    if (Number.isNaN(d.getTime())) return '';
    return d.toISOString().slice(0, 10);
}

export default function RootOfferLettersEdit() {
    const pageTitle = 'Edit Offer Letter';
    const offerId = getOfferIdFromPath();
    const applicantIdFromSearch = getApplicantIdFromSearch();
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    const [applicantId, setApplicantId] = useState(applicantIdFromSearch);
    const [applicant, setApplicant] = useState(null);
    const [positions, setPositions] = useState([]);
    const [loading, setLoading] = useState(false);
    const [saving, setSaving] = useState(false);
    const [form, setForm] = useState({ position_id: '', salary: '', start_date: '', notes: '' });

    useEffect(() => {
        document.title = pageTitle;
    }, []);

    useEffect(() => {
        const controller = new AbortController();

        async function loadAll() {
            if (!offerId) return;
            setLoading(true);
            try {
                const [offerRes, posRes] = await Promise.all([
                    fetch(`/api/offer-letters/${offerId}`, { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } }),
                    fetch('/api/positions?limit=1000', { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } }),
                ]);

                if (!offerRes.ok) throw new Error(`Offer load failed (${offerRes.status})`);
                const offer = await offerRes.json();

                if (offer?.applicant_id) setApplicantId(String(offer.applicant_id));

                setForm({
                    position_id: offer?.position_id ? String(offer.position_id) : '',
                    salary: offer?.salary != null ? String(offer.salary) : '',
                    start_date: toIsoDate(offer?.start_date),
                    notes: offer?.notes || '',
                });

                if (posRes.ok) {
                    const p = await posRes.json();
                    setPositions(Array.isArray(p?.data) ? p.data : []);
                }
            } catch (err) {
                if (err.name !== 'AbortError') {
                    console.error(err);
                    window.alert('Unable to load offer letter.');
                }
            } finally {
                setLoading(false);
            }
        }

        loadAll();
        return () => controller.abort();
    }, [offerId]);

    useEffect(() => {
        const controller = new AbortController();
        async function loadApplicant() {
            if (!applicantId) return;
            try {
                const res = await fetch(`/api/applicants/${applicantId}`, { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } });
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

    const onChange = (e) => {
        const { name, value } = e.target;
        setForm((prev) => ({ ...prev, [name]: value }));
    };

    const onSubmit = async (e) => {
        e.preventDefault();
        if (!offerId || !applicantId) return;
        setSaving(true);

        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('_method', 'PUT');
        payload.append('position_id', form.position_id || '');
        payload.append('salary', form.salary || '');
        payload.append('start_date', form.start_date || '');
        payload.append('notes', form.notes || '');

        try {
            const res = await fetch(`/applicants/${applicantId}/offer-letters/${offerId}`, {
                method: 'POST',
                body: payload,
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!res.ok) throw new Error(`Update failed (${res.status})`);
            window.location.href = `/offer-letters?applicant_id=${applicantId}`;
        } catch (err) {
            console.error(err);
            window.alert('Unable to update offer letter.');
        } finally {
            setSaving(false);
        }
    };

    if (!offerId) return <div className="page-content"><h1>{pageTitle}</h1><div className="alert alert-info">Missing offer letter id in URL.</div></div>;

    return (
        <div className="page-content">
            <h1>{pageTitle}</h1>
            <div className="mb-3">
                <nav aria-label="breadcrumb">
                    <ol className="breadcrumb mb-0">
                        <li className="breadcrumb-item"><a href={applicantId ? `/applicants/${applicantId}` : '/applicants'}>{applicantName}</a></li>
                        <li className="breadcrumb-item"><a href={applicantId ? `/offer-letters?applicant_id=${applicantId}` : '/offer-letters'}>Offer Letters</a></li>
                        <li className="breadcrumb-item active">Edit</li>
                    </ol>
                </nav>
            </div>

            <div className="page-card">
                <div className="card-header">Edit Offer Letter</div>
                <div className="card-body">
                    <form action={applicantId && offerId ? `/applicants/${applicantId}/offer-letters/${offerId}` : '#'} method="POST" onSubmit={onSubmit}>
                        <input type="hidden" name="_token" value={csrfToken} />
                        <input type="hidden" name="_method" value="PUT" />
                        <div className="mb-3">
                            <label htmlFor="position_id" className="form-label">Position <span className="text-danger">*</span></label>
                            <select name="position_id" id="position_id" className="form-select" value={form.position_id} onChange={onChange} required disabled={loading}>
                                {positions.map((pos) => <option key={pos.id} value={pos.id}>{pos.name}</option>)}
                            </select>
                        </div>
                        <div className="mb-3">
                            <label htmlFor="salary" className="form-label">Salary <span className="text-danger">*</span></label>
                            <input type="number" name="salary" id="salary" className="form-control" value={form.salary} onChange={onChange} step="0.01" min="0" required disabled={loading} />
                        </div>
                        <div className="mb-3">
                            <label htmlFor="start_date" className="form-label">Start Date <span className="text-danger">*</span></label>
                            <input type="date" name="start_date" id="start_date" className="form-control" value={form.start_date} onChange={onChange} required disabled={loading} />
                        </div>
                        <div className="mb-3">
                            <label htmlFor="notes" className="form-label">Notes</label>
                            <textarea name="notes" id="notes" className="form-control" rows="3" value={form.notes} onChange={onChange} disabled={loading}></textarea>
                        </div>
                        <div className="d-flex gap-2">
                            <button type="submit" className="btn btn-primary" disabled={saving || loading}>{saving ? 'Saving...' : 'Update'}</button>
                            <a href={applicantId ? `/offer-letters?applicant_id=${applicantId}` : '/offer-letters'} className="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    );
}
