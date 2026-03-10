import React, { useEffect, useMemo, useState } from 'react';

function getEmployeeIdFromSearch() {
    const params = new URLSearchParams(window.location.search);
    const raw = params.get('employee_id') || '';
    if (raw && /^\d+$/.test(raw)) return raw;

    const match = window.location.pathname.match(/^\/employees\/(\d+)\/documents\/?$/);
    return match ? match[1] : '';
}

function formatDate(value) {
    if (!value) return '-';
    const date = new Date(value);
    if (Number.isNaN(date.getTime())) return '-';
    return date.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
}

function diffDays(dateStr) {
    if (!dateStr) return null;
    const d = new Date(dateStr);
    if (Number.isNaN(d.getTime())) return null;
    const now = new Date();
    const today = new Date(now.getFullYear(), now.getMonth(), now.getDate());
    const target = new Date(d.getFullYear(), d.getMonth(), d.getDate());
    return Math.round((target.getTime() - today.getTime()) / 86400000);
}

export default function RootEmployeeDocumentsIndex() {
    const pageTitle = 'Employee Documents';
    const employeeId = getEmployeeIdFromSearch();
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    const [employee, setEmployee] = useState(null);
    const [docs, setDocs] = useState([]);
    const [loading, setLoading] = useState(false);
    const [employees, setEmployees] = useState([]);
    const [selectedEmployeeId, setSelectedEmployeeId] = useState('');

    useEffect(() => {
        document.title = pageTitle;
    }, []);

    useEffect(() => {
        const controller = new AbortController();

        async function loadAll() {
            if (!employeeId) return;
            setLoading(true);
            try {
                const [employeeRes, docsRes] = await Promise.all([
                    fetch(`/api/employees/${employeeId}`, { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } }),
                    fetch('/api/employee-documents?limit=5000', { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } }),
                ]);

                if (employeeRes.ok) {
                    const employeePayload = await employeeRes.json();
                    setEmployee(employeePayload || null);
                }

                if (docsRes.ok) {
                    const docsPayload = await docsRes.json();
                    const rows = Array.isArray(docsPayload?.data) ? docsPayload.data : [];
                    setDocs(rows.filter((row) => String(row.employee_id) === String(employeeId)));
                }
            } catch (err) {
                if (err.name !== 'AbortError') console.error(err);
            } finally {
                setLoading(false);
            }
        }

        loadAll();
        return () => controller.abort();
    }, [employeeId]);

    useEffect(() => {
        const controller = new AbortController();

        async function loadEmployees() {
            if (employeeId) return;
            try {
                const res = await fetch('/api/employees?limit=1000', {
                    method: 'GET',
                    credentials: 'same-origin',
                    signal: controller.signal,
                    headers: { Accept: 'application/json' },
                });
                if (!res.ok) return;
                const payload = await res.json();
                const rows = Array.isArray(payload?.data) ? payload.data : [];
                setEmployees(rows);
                if (rows.length > 0) {
                    setSelectedEmployeeId(String(rows[0].id));
                }
            } catch (err) {
                if (err.name !== 'AbortError') console.error(err);
            }
        }

        loadEmployees();
        return () => controller.abort();
    }, [employeeId]);

    const employeeName = useMemo(() => {
        if (!employee) return employeeId ? `Employee #${employeeId}` : 'Employee';
        return employee.full_name || [employee.first_name, employee.middle_name, employee.last_name].filter(Boolean).join(' ') || `Employee #${employee.id}`;
    }, [employee, employeeId]);

    const getStatus = (doc) => {
        const days = diffDays(doc.expiry_date);
        if (days == null) return { rowClass: '', label: 'Valid', badge: 'success', marker: null };
        if (days < 0) return { rowClass: 'table-danger', label: 'Expired', badge: 'danger', marker: 'Expired' };
        if (days <= 30) return { rowClass: 'table-warning', label: 'Expiring in 30 days', badge: 'warning text-dark', marker: 'Expiring soon' };
        return { rowClass: '', label: 'Valid', badge: 'success', marker: null };
    };

    const onDelete = async (doc) => {
        if (!doc?.id || !employeeId) return;
        if (!window.confirm('Delete this document?')) return;

        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('_method', 'DELETE');

        try {
            const res = await fetch(`/employees/${employeeId}/documents/${doc.id}`, {
                method: 'POST',
                body: payload,
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!res.ok) throw new Error(`Delete failed (${res.status})`);
            setDocs((prev) => prev.filter((item) => item.id !== doc.id));
        } catch (err) {
            console.error(err);
            window.alert('Unable to delete document.');
        }
    };

    if (!employeeId) {
        return (
            <div className="page-content">
                <h1>{pageTitle}</h1>
                <div className="page-card" style={{ maxWidth: 680 }}>
                    <div className="card-header">Select Employee</div>
                    <div className="card-body">
                        <p className="text-muted">Choose an employee to manage their documents.</p>
                        <div className="d-flex gap-2 align-items-end flex-wrap">
                            <div className="flex-grow-1" style={{ minWidth: 280 }}>
                                <label htmlFor="employee_picker" className="form-label">Employee</label>
                                <select
                                    id="employee_picker"
                                    className="form-select"
                                    value={selectedEmployeeId}
                                    onChange={(e) => setSelectedEmployeeId(e.target.value)}
                                >
                                    {employees.length === 0 ? <option value="">No employees found</option> : null}
                                    {employees.map((row) => {
                                        const name = row.full_name || [row.first_name, row.middle_name, row.last_name].filter(Boolean).join(' ') || `Employee #${row.id}`;
                                        return <option key={row.id} value={String(row.id)}>{`${name} (${row.employee_id || row.id})`}</option>;
                                    })}
                                </select>
                            </div>
                            <a
                                href={selectedEmployeeId ? `/employee-documents?employee_id=${selectedEmployeeId}` : '/employees'}
                                className={`btn btn-primary ${selectedEmployeeId ? '' : 'disabled'}`}
                            >
                                Open Documents
                            </a>
                            <a href="/employees" className="btn btn-outline-secondary">Back to Employees</a>
                        </div>
                    </div>
                </div>
            </div>
        );
    }

    return (
        <div className="page-content">
            <h1>{`Documents - ${employeeName}`}</h1>
            <div className="d-flex justify-content-between align-items-center mb-3">
                <nav aria-label="breadcrumb">
                    <ol className="breadcrumb mb-0">
                        <li className="breadcrumb-item"><a href="/employees">Employees</a></li>
                        <li className="breadcrumb-item"><a href={`/employees/${employeeId}`}>{employeeName}</a></li>
                        <li className="breadcrumb-item active">Documents</li>
                    </ol>
                </nav>
                <a href={`/employee-documents/create?employee_id=${employeeId}`} className="btn btn-primary btn-sm"><i className="bi bi-plus-lg me-1"></i>Add Document</a>
            </div>

            <div className="page-card">
                <div className="card-header">Documents</div>
                <div className="card-body">
                    <div className="table-responsive">
                        <table className="table">
                            <thead>
                                <tr><th>Type</th><th>Name</th><th>Issue Date</th><th>Expiry Date</th><th>Status</th><th className="text-end">Actions</th></tr>
                            </thead>
                            <tbody>
                                {loading ? <tr><td colSpan="6" className="text-center py-4 text-muted">Loading documents...</td></tr> : null}
                                {!loading && docs.length === 0 ? <tr><td colSpan="6" className="text-center py-4 text-muted">No documents yet. <a href={`/employee-documents/create?employee_id=${employeeId}`}>Add one</a>.</td></tr> : null}
                                {!loading ? docs.map((doc) => {
                                    const status = getStatus(doc);
                                    return (
                                        <tr key={doc.id} className={status.rowClass}>
                                            <td>{doc.type || '-'}</td>
                                            <td>{doc.name || '-'}</td>
                                            <td>{formatDate(doc.issue_date)}</td>
                                            <td>
                                                {formatDate(doc.expiry_date)}
                                                {status.marker ? <span className={`badge ms-1 ${status.badge.includes('text-dark') ? 'bg-warning text-dark' : 'bg-danger'}`}>{status.marker}</span> : null}
                                            </td>
                                            <td><span className={`badge ${status.badge.includes('text-dark') ? 'bg-warning text-dark' : `bg-${status.badge}`}`}>{status.label}</span></td>
                                            <td className="text-end">
                                                <a href={`/employees/${employeeId}/documents/${doc.id}/download`} className="btn btn-sm btn-outline-primary" title="Download"><i className="bi bi-download"></i></a>
                                                <a href={`/employee-documents/${doc.id}/edit?employee_id=${employeeId}`} className="btn btn-sm btn-outline-secondary"><i className="bi bi-pencil"></i></a>
                                                <form action={`/employees/${employeeId}/documents/${doc.id}`} method="POST" className="d-inline" onSubmit={(e) => e.preventDefault()}>
                                                    <input type="hidden" name="_token" value={csrfToken} />
                                                    <input type="hidden" name="_method" value="DELETE" />
                                                    <button type="button" className="btn btn-sm btn-outline-danger" onClick={() => onDelete(doc)}><i className="bi bi-trash"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    );
                                }) : null}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    );
}
