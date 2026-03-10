import React, { useEffect, useState } from 'react';

function getIdFromPath() {
    const match = window.location.pathname.match(/\/offer-letters\/([^/]+)\/?$/);
    return match ? match[1] : '';
}

function formatDate(value) {
    if (!value) return '-';
    const d = new Date(value);
    if (Number.isNaN(d.getTime())) return '-';
    return d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
}

export default function RootOfferLettersShow() {
    const id = getIdFromPath();
    const [offer, setOffer] = useState(null);

    useEffect(() => {
        document.title = 'Offer Letter';
    }, []);

    useEffect(() => {
        const controller = new AbortController();
        async function loadOne() {
            if (!id) return;
            try {
                const res = await fetch(`/api/offer-letters/${id}`, {
                    method: 'GET',
                    credentials: 'same-origin',
                    signal: controller.signal,
                    headers: { Accept: 'application/json' },
                });
                if (!res.ok) return;
                const payload = await res.json();
                setOffer(payload || null);
            } catch (err) {
                if (err.name !== 'AbortError') console.error(err);
            }
        }
        loadOne();
        return () => controller.abort();
    }, [id]);

    return (
        <div className="page-content">
            <h1>Offer Letter</h1>
            <div className="detail-card card">
                <div className="card-body">
                    <div className="detail-row"><span className="detail-label">Position ID</span><span className="detail-value">{offer?.position_id || '-'}</span></div>
                    <div className="detail-row"><span className="detail-label">Salary</span><span className="detail-value">{offer?.salary ?? '-'}</span></div>
                    <div className="detail-row"><span className="detail-label">Start Date</span><span className="detail-value">{formatDate(offer?.start_date)}</span></div>
                    <div className="detail-row"><span className="detail-label">Status</span><span className="detail-value">{offer?.status || '-'}</span></div>
                    <div className="detail-row"><span className="detail-label">Notes</span><span className="detail-value">{offer?.notes || '-'}</span></div>
                    <div className="mt-3"><a href={`/offer-letters/${id}/edit${offer?.applicant_id ? `?applicant_id=${offer.applicant_id}` : ''}`} className="btn btn-primary">Edit</a><a href={offer?.applicant_id ? `/offer-letters?applicant_id=${offer.applicant_id}` : '/offer-letters'} className="btn btn-outline-secondary ms-2">Back</a></div>
                </div>
            </div>
        </div>
    );
}
