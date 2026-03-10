import React, { useEffect, useMemo, useState } from 'react';

function formatDate(value) {
    if (!value) return '-';
    const d = new Date(value);
    if (Number.isNaN(d.getTime())) return '-';
    return d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
}

export default function RootEssAnnouncements() {
    const [rows, setRows] = useState([]);
    const [search, setSearch] = useState('');

    useEffect(() => { document.title = 'Announcements'; }, []);
    useEffect(() => {
        const controller = new AbortController();
        async function loadRows() {
            try {
                const res = await fetch('/api/announcements?limit=5000', { method: 'GET', credentials: 'same-origin', headers: { Accept: 'application/json' }, signal: controller.signal });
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
        return rows.filter((a) => [a.title, a.content, a.priority].some((v) => String(v || '').toLowerCase().includes(q)));
    }, [rows, search]);

    return <div className="page-content"><h1>Announcements</h1><div className="page-toolbar"><form className="toolbar-filters d-flex gap-2 align-items-center flex-wrap" onSubmit={(e) => e.preventDefault()}><input type="text" className="form-control" value={search} onChange={(e) => setSearch(e.target.value)} placeholder="Search..." /></form></div><div className="page-card"><div className="list-group list-group-flush">{filtered.length === 0 ? <div className="list-group-item text-center py-4 text-muted">No announcements.</div> : filtered.map((announcement) => <div key={announcement.id} className="list-group-item"><h6 className="mb-1">{announcement.title}</h6><p className="text-muted small mb-1">{formatDate(announcement.publish_date)} {announcement.priority ? <span className={`badge bg-${announcement.priority === 'urgent' ? 'danger' : (announcement.priority === 'high' ? 'warning' : 'secondary')} ms-1`}>{announcement.priority}</span> : null}</p><p className="mb-0">{String(announcement.content || '').slice(0, 200)}</p></div>)}</div></div></div>;
}
