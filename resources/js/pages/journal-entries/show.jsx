import React, { useEffect, useState } from 'react';

function getIdFromPath() {
    const match = window.location.pathname.match(/\/journal-entries\/([^/]+)\/?$/);
    return match ? match[1] : '';
}

function formatDate(value) {
    if (!value) return '-';
    const d = new Date(value);
    if (Number.isNaN(d.getTime())) return '-';
    return d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
}

function money(value) {
    const n = Number(value);
    if (Number.isNaN(n) || n <= 0) return '-';
    return `PHP ${n.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
}

export default function RootJournalEntriesShow() {
    const id = getIdFromPath();
    const [entry, setEntry] = useState(null);
    const [loading, setLoading] = useState(false);

    useEffect(() => {
        document.title = 'Journal Entry';
    }, []);

    useEffect(() => {
        const controller = new AbortController();

        async function loadEntry() {
            if (!id) return;
            setLoading(true);
            try {
                const res = await fetch(`/api/journal-entries/${id}`, {
                    method: 'GET',
                    credentials: 'same-origin',
                    signal: controller.signal,
                    headers: { Accept: 'application/json' },
                });
                if (!res.ok) throw new Error(`Load failed (${res.status})`);
                const payload = await res.json();
                setEntry(payload || null);
            } catch (err) {
                if (err.name !== 'AbortError') {
                    console.error(err);
                }
            } finally {
                setLoading(false);
            }
        }

        loadEntry();
        return () => controller.abort();
    }, [id]);

    const lines = Array.isArray(entry?.lines) ? entry.lines : [];

    return (
        <div className="page-content">
            <h1>Journal Entry</h1>
            <div className="d-flex justify-content-between align-items-center mb-3">
                <nav aria-label="breadcrumb">
                    <ol className="breadcrumb mb-0">
                        <li className="breadcrumb-item"><a href="/journal-entries">Journal Entries</a></li>
                        <li className="breadcrumb-item active">#{id || '-'}</li>
                    </ol>
                </nav>
                <a href="/journal-entries" className="btn btn-outline-secondary btn-sm">Back</a>
            </div>

            <div className="page-card mb-3">
                <div className="card-body">
                    {loading ? <p className="text-muted mb-2">Loading...</p> : null}
                    <div className="row mb-2">
                        <div className="col-md-4"><strong>Date:</strong> {formatDate(entry?.date)}</div>
                        <div className="col-md-4"><strong>Reference:</strong> {entry?.reference || '-'}</div>
                        <div className="col-md-4"><strong>Status:</strong> <span className={`badge bg-${String(entry?.status || '').toLowerCase() === 'posted' ? 'success' : 'secondary'}`}>{entry?.status || 'Draft'}</span></div>
                    </div>
                    {entry?.description ? <div><strong>Description:</strong> {entry.description}</div> : null}
                </div>
            </div>

            <div className="page-card">
                <div className="card-header">Lines</div>
                <div className="card-body">
                    {lines.length === 0 ? <p className="text-muted mb-3">Line details are not exposed by the current API response.</p> : null}
                    <div className="table-responsive">
                        <table className="table">
                            <thead>
                                <tr>
                                    <th>Account</th>
                                    <th>Memo</th>
                                    <th className="text-end">Debit</th>
                                    <th className="text-end">Credit</th>
                                </tr>
                            </thead>
                            <tbody>
                                {lines.map((line) => (
                                    <tr key={line.id || `${line.account_id}-${line.memo || ''}`}>
                                        <td>{line?.account?.code || '-'} {line?.account?.name ? `- ${line.account.name}` : ''}</td>
                                        <td>{line.memo || '-'}</td>
                                        <td className="text-end">{money(line.debit)}</td>
                                        <td className="text-end">{money(line.credit)}</td>
                                    </tr>
                                ))}
                                {lines.length === 0 ? <tr><td colSpan="4" className="text-center py-3 text-muted">No lines available.</td></tr> : null}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    );
}
