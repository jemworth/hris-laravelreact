import React, { useEffect, useState } from 'react';

function getIdFromPath() {
    const match = window.location.pathname.match(/\/performance-reviews\/([^/]+)\/?$/);
    return match ? match[1] : '';
}

function formatDate(value) {
    if (!value) return '-';
    const d = new Date(value);
    if (Number.isNaN(d.getTime())) return '-';
    return d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
}

export default function RootPerformanceReviewsShow() {
    const id = getIdFromPath();
    const [review, setReview] = useState(null);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        document.title = 'Performance Review';
    }, []);

    useEffect(() => {
        const controller = new AbortController();
        async function loadOne() {
            if (!id) {
                setLoading(false);
                return;
            }
            try {
                const res = await fetch(`/api/performance-reviews/${id}`, {
                    method: 'GET',
                    credentials: 'same-origin',
                    signal: controller.signal,
                    headers: { Accept: 'application/json' },
                });
                if (!res.ok) throw new Error(`Load failed (${res.status})`);
                setReview(await res.json());
            } catch (err) {
                if (err.name !== 'AbortError') {
                    console.error(err);
                    window.alert('Unable to load review details.');
                }
            } finally {
                setLoading(false);
            }
        }
        loadOne();
        return () => controller.abort();
    }, [id]);

    const kpis = Array.isArray(review?.kpis) ? review.kpis : [];

    return (
        <div className="page-content">
            <h1>Performance Review</h1>
            <div className="page-card">
                <div className="card-body">
                    {loading ? <p className="text-muted">Loading...</p> : (
                        <>
                            <div className="row mb-3">
                                <div className="col-md-6"><strong>Employee:</strong> {review?.employee?.full_name || '-'}</div>
                                <div className="col-md-6"><strong>Review Period:</strong> {review?.review_period || '-'}</div>
                            </div>
                            <div className="row mb-3">
                                <div className="col-md-6"><strong>Review Date:</strong> {formatDate(review?.review_date)}</div>
                                <div className="col-md-6"><strong>Overall Rating:</strong> {review?.overall_rating != null ? `${Number(review.overall_rating).toFixed(1)}/5` : '-'}</div>
                            </div>
                            <div className="mb-3"><strong>Strengths:</strong><p className="mb-0">{review?.strengths || '-'}</p></div>
                            <div className="mb-3"><strong>Areas for Improvement:</strong><p className="mb-0">{review?.improvements || '-'}</p></div>
                            <div className="mb-3"><strong>Goals:</strong><p className="mb-0">{review?.goals || '-'}</p></div>
                            {kpis.length > 0 ? (
                                <div className="mb-3">
                                    <strong>KPIs</strong>
                                    <table className="table table-sm mt-2">
                                        <thead><tr><th>Name</th><th>Target</th><th>Actual</th><th>Score</th></tr></thead>
                                        <tbody>
                                            {kpis.map((kpi) => <tr key={kpi.id || `${kpi.name}-${kpi.target}`}><td>{kpi.name || '-'}</td><td>{kpi.target ?? '-'}</td><td>{kpi.actual ?? '-'}</td><td>{kpi.score ?? '-'}</td></tr>)}
                                        </tbody>
                                    </table>
                                </div>
                            ) : null}
                            <div>
                                <a href={`/performance-reviews/${id}/edit`} className="btn btn-primary">Edit</a>
                                <a href="/performance-reviews" className="btn btn-outline-secondary ms-2">Back</a>
                            </div>
                        </>
                    )}
                </div>
            </div>
        </div>
    );
}
