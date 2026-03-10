import React, { useEffect, useMemo, useState } from 'react';

function formatDate(value) {
    if (!value) return '-';
    const d = new Date(value);
    if (Number.isNaN(d.getTime())) return '-';
    return d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
}

export default function RootHolidaysIndex() {
    const pageTitle = 'Holidays';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [rows, setRows] = useState([]);
    const [search, setSearch] = useState('');

    useEffect(() => { document.title = pageTitle; }, []);
    useEffect(() => {
        const controller = new AbortController();
        async function loadRows() {
            try {
                const res = await fetch('/api/holidays?limit=5000', { method: 'GET', credentials: 'same-origin', headers: { Accept: 'application/json' }, signal: controller.signal });
                if (!res.ok) throw new Error(`Load failed (${res.status})`);
                const payload = await res.json();
                setRows(Array.isArray(payload?.data) ? payload.data : []);
            } catch (err) {
                if (err.name !== 'AbortError') console.error(err);
            }
        }
        loadRows();
        return () => controller.abort();
    }, []);

    const filtered = useMemo(() => {
        const q = search.trim().toLowerCase();
        if (!q) return rows;
        return rows.filter((h) => [h.name, h.type, h.description].some((v) => String(v || '').toLowerCase().includes(q)));
    }, [rows, search]);

    const onDelete = async (id) => {
        if (!window.confirm('Delete this holiday?')) return;
        const body = new FormData();
        body.append('_token', csrfToken);
        body.append('_method', 'DELETE');
        try {
            const res = await fetch(`/holidays/${id}`, { method: 'POST', body, credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            if (!res.ok) throw new Error(`Delete failed (${res.status})`);
            setRows((prev) => prev.filter((item) => String(item.id) !== String(id)));
        } catch (err) {
            console.error(err);
            window.alert('Unable to delete holiday.');
        }
    };

    return (
        <div className="page-content">
            <h1>{pageTitle}</h1>
            <div className="page-toolbar">
                <form className="toolbar-filters d-flex gap-2 align-items-center flex-wrap" onSubmit={(e) => e.preventDefault()}>
                    <input type="text" className="form-control" value={search} onChange={(e) => setSearch(e.target.value)} placeholder="Search holidays..." />
                </form>
                <a href="/holidays/create" className="btn btn-primary"><i className="bi bi-plus-lg me-1"></i>Add Holiday</a>
            </div>
            <div className="page-card"><div className="table-responsive"><table className="table"><thead><tr><th>Name</th><th>Date</th><th>Type</th><th>Rate</th><th>Recurring</th><th className="text-end">Actions</th></tr></thead><tbody>{filtered.length === 0 ? <tr><td colSpan="6" className="text-center py-4 text-muted">No holidays found.</td></tr> : filtered.map((holiday) => <tr key={holiday.id}><td>{holiday.name || '-'}</td><td>{formatDate(holiday.date)}</td><td>{holiday.type || '-'}</td><td>{holiday.rate ? `${Number(holiday.rate).toFixed(2)}x` : '-'}</td><td><span className={`badge bg-${holiday.is_recurring ? 'success' : 'secondary'}`}>{holiday.is_recurring ? 'Yes' : 'No'}</span></td><td className="text-end"><a href={`/holidays/${holiday.id}/edit`} className="btn btn-sm btn-outline-secondary btn-action"><i className="bi bi-pencil"></i></a><button type="button" className="btn btn-sm btn-outline-danger btn-action" onClick={() => onDelete(holiday.id)}><i className="bi bi-trash"></i></button></td></tr>)}</tbody></table></div></div>
        </div>
    );
}
