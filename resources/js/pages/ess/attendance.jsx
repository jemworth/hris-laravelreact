import React, { useEffect, useMemo, useState } from 'react';

function formatDate(value) {
    if (!value) return '-';
    const d = new Date(value);
    if (Number.isNaN(d.getTime())) return '-';
    return d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
}

export default function RootEssAttendance() {
    const [rows, setRows] = useState([]);
    const [search, setSearch] = useState('');
    const [dateFrom, setDateFrom] = useState('');
    const [dateTo, setDateTo] = useState('');

    useEffect(() => { document.title = 'My Attendance'; }, []);
    useEffect(() => {
        const controller = new AbortController();
        async function loadRows() {
            try {
                const res = await fetch('/api/attendance?limit=5000', { method: 'GET', credentials: 'same-origin', headers: { Accept: 'application/json' }, signal: controller.signal });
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
        return rows.filter((r) => {
            const recordDate = r.date ? new Date(r.date) : null;
            const fromOk = !dateFrom || (recordDate && recordDate >= new Date(`${dateFrom}T00:00:00`));
            const toOk = !dateTo || (recordDate && recordDate <= new Date(`${dateTo}T23:59:59`));
            const searchOk = !q || [r.date, r.time_in, r.time_out, r.clock_method].some((v) => String(v || '').toLowerCase().includes(q));
            return fromOk && toOk && searchOk;
        });
    }, [rows, search, dateFrom, dateTo]);

    return <div className="page-content"><h1>My Attendance</h1><div className="page-toolbar"><form className="toolbar-filters d-flex gap-2 flex-wrap align-items-center" onSubmit={(e) => e.preventDefault()}><input type="text" className="form-control" placeholder="Search date/time..." value={search} onChange={(e) => setSearch(e.target.value)} /><input type="date" className="form-control input-w-150" value={dateFrom} onChange={(e) => setDateFrom(e.target.value)} /><input type="date" className="form-control input-w-150" value={dateTo} onChange={(e) => setDateTo(e.target.value)} /></form></div><div className="page-card"><div className="table-responsive"><table className="table"><thead><tr><th>Date</th><th>Time In</th><th>Time Out</th><th>Total Hours</th><th>Method</th></tr></thead><tbody>{filtered.length === 0 ? <tr><td colSpan="5" className="text-center py-4 text-muted">No attendance records found.</td></tr> : filtered.map((record) => <tr key={record.id}><td>{formatDate(record.date)}</td><td>{record.time_in || '-'}</td><td>{record.time_out || '-'}</td><td>{record.total_hours || '-'}</td><td>{record.clock_method || '-'}</td></tr>)}</tbody></table></div></div></div>;
}
