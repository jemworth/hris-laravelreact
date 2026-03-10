import React, { useEffect, useState } from 'react';

function getIdFromPath() {
    const match = window.location.pathname.match(/\/performance-reviews\/([^/]+)\/edit\/?$/);
    return match ? match[1] : '';
}

function toDate(raw) {
    if (!raw) return '';
    if (/^\d{4}-\d{2}-\d{2}$/.test(raw)) return raw;
    const d = new Date(raw);
    if (Number.isNaN(d.getTime())) return '';
    return `${d.getFullYear()}-${`${d.getMonth() + 1}`.padStart(2, '0')}-${`${d.getDate()}`.padStart(2, '0')}`;
}

function blankKpi() {
    return { name: '', target: '', actual: '', score: '' };
}

export default function RootPerformanceReviewsEdit() {
    const id = getIdFromPath();
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [employees, setEmployees] = useState([]);
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [form, setForm] = useState({ employee_id: '', review_period: '', review_date: '', overall_rating: '', strengths: '', improvements: '', goals: '', status: 'Draft' });
    const [kpis, setKpis] = useState([blankKpi()]);

    useEffect(() => {
        document.title = 'Edit Performance Review';
    }, []);

    useEffect(() => {
        const controller = new AbortController();
        async function loadAll() {
            if (!id) {
                setLoading(false);
                return;
            }
            try {
                const [reviewRes, employeeRes] = await Promise.all([
                    fetch(`/api/performance-reviews/${id}`, { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } }),
                    fetch('/api/employees?limit=5000', { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } }),
                ]);

                if (!reviewRes.ok) throw new Error(`Review load failed (${reviewRes.status})`);
                const review = await reviewRes.json();
                setForm({
                    employee_id: String(review?.employee_id || ''),
                    review_period: review?.review_period || '',
                    review_date: toDate(review?.review_date),
                    overall_rating: review?.overall_rating != null ? String(review.overall_rating) : '',
                    strengths: review?.strengths || '',
                    improvements: review?.improvements || '',
                    goals: review?.goals || '',
                    status: review?.status || 'Draft',
                });

                const reviewKpis = Array.isArray(review?.kpis) && review.kpis.length > 0 ? review.kpis.map((kpi) => ({
                    name: kpi?.name || '',
                    target: kpi?.target != null ? String(kpi.target) : '',
                    actual: kpi?.actual != null ? String(kpi.actual) : '',
                    score: kpi?.score != null ? String(kpi.score) : '',
                })) : [blankKpi()];
                setKpis(reviewKpis);

                if (employeeRes.ok) {
                    const empPayload = await employeeRes.json();
                    setEmployees(Array.isArray(empPayload?.data) ? empPayload.data : []);
                }
            } catch (err) {
                if (err.name !== 'AbortError') {
                    console.error(err);
                    window.alert('Unable to load review.');
                }
            } finally {
                setLoading(false);
            }
        }
        loadAll();
        return () => controller.abort();
    }, [id]);

    const onSubmit = async (e) => {
        e.preventDefault();
        if (!id || saving) return;
        setSaving(true);

        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('_method', 'PUT');
        Object.entries(form).forEach(([k, v]) => payload.append(k, v || ''));
        kpis.forEach((kpi, idx) => {
            payload.append(`kpis[${idx}][name]`, kpi.name || '');
            payload.append(`kpis[${idx}][target]`, kpi.target || '');
            payload.append(`kpis[${idx}][actual]`, kpi.actual || '');
            payload.append(`kpis[${idx}][score]`, kpi.score || '');
        });

        try {
            const res = await fetch(`/performance-reviews/${id}`, {
                method: 'POST',
                body: payload,
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!res.ok) throw new Error(`Update failed (${res.status})`);
            window.location.href = '/performance-reviews';
        } catch (err) {
            console.error(err);
            window.alert('Unable to update review.');
            setSaving(false);
        }
    };

    return (
        <div className="page-content">
            <h1>Edit Performance Review</h1>
            <div className="form-card card">
                <div className="card-body">
                    {loading ? <p className="text-muted mb-0">Loading review...</p> : (
                        <form onSubmit={onSubmit}>
                            <div className="row">
                                <div className="col-md-6 mb-3">
                                    <label className="form-label">Employee <span className="text-danger">*</span></label>
                                    <select className="form-select" required value={form.employee_id} onChange={(e) => setForm((p) => ({ ...p, employee_id: e.target.value }))}>
                                        <option value="">- Select -</option>
                                        {employees.map((emp) => <option key={emp.id} value={emp.id}>{emp.full_name || [emp.first_name, emp.middle_name, emp.last_name].filter(Boolean).join(' ')}</option>)}
                                    </select>
                                </div>
                                <div className="col-md-6 mb-3">
                                    <label className="form-label">Review Period</label>
                                    <input type="text" className="form-control" value={form.review_period} onChange={(e) => setForm((p) => ({ ...p, review_period: e.target.value }))} />
                                </div>
                            </div>
                            <div className="row">
                                <div className="col-md-6 mb-3">
                                    <label className="form-label">Review Date <span className="text-danger">*</span></label>
                                    <input type="date" className="form-control" required value={form.review_date} onChange={(e) => setForm((p) => ({ ...p, review_date: e.target.value }))} />
                                </div>
                                <div className="col-md-6 mb-3">
                                    <label className="form-label">Overall Rating (0-5)</label>
                                    <input type="number" step="0.01" min="0" max="5" className="form-control" value={form.overall_rating} onChange={(e) => setForm((p) => ({ ...p, overall_rating: e.target.value }))} />
                                </div>
                            </div>
                            <div className="mb-3"><label className="form-label">Strengths</label><textarea className="form-control" rows="2" value={form.strengths} onChange={(e) => setForm((p) => ({ ...p, strengths: e.target.value }))}></textarea></div>
                            <div className="mb-3"><label className="form-label">Areas for Improvement</label><textarea className="form-control" rows="2" value={form.improvements} onChange={(e) => setForm((p) => ({ ...p, improvements: e.target.value }))}></textarea></div>
                            <div className="mb-3"><label className="form-label">Goals</label><textarea className="form-control" rows="2" value={form.goals} onChange={(e) => setForm((p) => ({ ...p, goals: e.target.value }))}></textarea></div>
                            <div className="mb-3">
                                <label className="form-label">KPIs</label>
                                {kpis.map((kpi, idx) => (
                                    <div className="kpi-row row g-2 mb-2" key={idx}>
                                        <div className="col-4"><input type="text" className="form-control form-control-sm" placeholder="KPI Name" value={kpi.name} onChange={(e) => setKpis((prev) => prev.map((x, i) => i === idx ? { ...x, name: e.target.value } : x))} /></div>
                                        <div className="col-2"><input type="number" step="0.01" className="form-control form-control-sm" placeholder="Target" value={kpi.target} onChange={(e) => setKpis((prev) => prev.map((x, i) => i === idx ? { ...x, target: e.target.value } : x))} /></div>
                                        <div className="col-2"><input type="number" step="0.01" className="form-control form-control-sm" placeholder="Actual" value={kpi.actual} onChange={(e) => setKpis((prev) => prev.map((x, i) => i === idx ? { ...x, actual: e.target.value } : x))} /></div>
                                        <div className="col-2"><input type="number" step="0.01" className="form-control form-control-sm" placeholder="Score" value={kpi.score} onChange={(e) => setKpis((prev) => prev.map((x, i) => i === idx ? { ...x, score: e.target.value } : x))} /></div>
                                    </div>
                                ))}
                                <button type="button" className="btn btn-sm btn-outline-secondary" onClick={() => setKpis((prev) => [...prev, blankKpi()])}>+ Add KPI</button>
                            </div>
                            <div>
                                <button type="submit" className="btn btn-primary" disabled={saving}>{saving ? 'Saving...' : 'Update Review'}</button>
                                <a href="/performance-reviews" className="btn btn-outline-secondary ms-2">Cancel</a>
                            </div>
                        </form>
                    )}
                </div>
            </div>
        </div>
    );
}
