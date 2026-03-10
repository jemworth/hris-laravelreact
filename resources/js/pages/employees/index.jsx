import React, { useEffect, useMemo, useState } from 'react';

function formatStatus(status) {
    const value = String(status || '');
    return value ? value.charAt(0).toUpperCase() + value.slice(1) : '-';
}

export default function RootEmployeesIndex() {
    const pageTitle = 'Employees';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [search, setSearch] = useState('');
    const [rows, setRows] = useState([]);
    const [loading, setLoading] = useState(false);

    useEffect(() => { document.title = pageTitle; }, []);

    useEffect(() => {
        const controller = new AbortController();
        async function loadRows() {
            setLoading(true);
            try {
                const res = await fetch('/api/employees?limit=5000', { method: 'GET', credentials: 'same-origin', headers: { Accept: 'application/json' }, signal: controller.signal });
                if (!res.ok) throw new Error(`Load failed (${res.status})`);
                const payload = await res.json();
                setRows(Array.isArray(payload?.data) ? payload.data : []);
            } catch (err) {
                if (err.name !== 'AbortError') console.error(err);
            } finally { setLoading(false); }
        }
        loadRows();
        return () => controller.abort();
    }, []);

    const filtered = useMemo(() => {
        const q = search.trim().toLowerCase();
        if (!q) return rows;
        return rows.filter((employee) => {
            const values = [
                employee.employee_id,
                employee.full_name,
                employee.first_name,
                employee.last_name,
                employee.email,
                employee.employment_status,
                employee?.department?.name,
                employee?.position?.name,
            ];
            return values.some((v) => String(v || '').toLowerCase().includes(q));
        });
    }, [rows, search]);

    const onDelete = async (id) => {
        if (!window.confirm('Delete this employee?')) return;
        const body = new FormData();
        body.append('_token', csrfToken);
        body.append('_method', 'DELETE');
        try {
            const res = await fetch(`/employees/${id}`, { method: 'POST', body, credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            if (!res.ok) throw new Error(`Delete failed (${res.status})`);
            setRows((prev) => prev.filter((item) => String(item.id) !== String(id)));
        } catch (err) {
            console.error(err);
            window.alert('Unable to delete employee.');
        }
    };

    return (
        <div className="page-content">
            <h1>{pageTitle}</h1>
            <div className="page-toolbar">
                <form className="toolbar-filters d-flex gap-2 flex-wrap align-items-center" onSubmit={(e) => e.preventDefault()}>
                    <input type="text" className="form-control" placeholder="Search employees..." value={search} onChange={(e) => setSearch(e.target.value)} />
                </form>
                <a href="/employees/create" className="btn btn-primary"><i className="bi bi-plus-lg me-1"></i>Add Employee</a>
            </div>

            <div className="page-card">
                <div className="table-responsive">
                    <table className="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Department</th>
                                <th>Position</th>
                                <th>Status</th>
                                <th className="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            {loading ? <tr><td colSpan="6" className="text-center py-4 text-muted">Loading employees...</td></tr> : null}
                            {!loading && filtered.length === 0 ? <tr><td colSpan="6" className="text-center py-4 text-muted">No employees found.</td></tr> : null}
                            {!loading ? filtered.map((employee) => (
                                <tr key={employee.id}>
                                    <td>{employee.employee_id || employee.id}</td>
                                    <td>
                                        <div className="d-flex align-items-center gap-2">
                                            {employee.photo_path ? <img src={`/storage/${employee.photo_path}`} alt="" className="rounded-circle object-fit-cover" style={{ width: 32, height: 32 }} /> : <span className="rounded-circle bg-secondary d-flex align-items-center justify-content-center text-white flex-shrink-0" style={{ width: 32, height: 32, fontSize: '0.85rem' }}><i className="bi bi-person"></i></span>}
                                            {employee.full_name || `${employee.first_name || ''} ${employee.last_name || ''}`.trim() || '-'}
                                        </div>
                                    </td>
                                    <td>{employee?.department?.name || '-'}</td>
                                    <td>{employee?.position?.name || '-'}</td>
                                    <td><span className={`badge bg-${String(employee.employment_status || '').toLowerCase() === 'active' ? 'success' : 'secondary'}`}>{formatStatus(employee.employment_status)}</span></td>
                                    <td className="text-end">
                                        <a href={`/employees/${employee.id}`} className="btn btn-sm btn-outline-primary btn-action"><i className="bi bi-eye"></i></a>
                                        <a href={`/employees/${employee.id}/edit`} className="btn btn-sm btn-outline-secondary btn-action"><i className="bi bi-pencil"></i></a>
                                        <button type="button" className="btn btn-sm btn-outline-danger btn-action" onClick={() => onDelete(employee.id)}><i className="bi bi-trash"></i></button>
                                    </td>
                                </tr>
                            )) : null}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    );
}
