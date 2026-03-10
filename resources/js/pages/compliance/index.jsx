import React, { useEffect, useMemo, useState } from 'react';

function toIsoDate(value) {
    if (!value) return '';
    const date = new Date(value);
    if (Number.isNaN(date.getTime())) return '';
    return date.toISOString().slice(0, 10);
}

function formatDate(value) {
    if (!value) return '-';
    const date = new Date(value);
    if (Number.isNaN(date.getTime())) return '-';
    return date.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
}

function daysUntil(expiryDate) {
    const dateStr = toIsoDate(expiryDate);
    if (!dateStr) return null;
    const now = new Date();
    const today = new Date(now.getFullYear(), now.getMonth(), now.getDate());
    const expiry = new Date(`${dateStr}T00:00:00`);
    const diffMs = expiry.getTime() - today.getTime();
    return Math.round(diffMs / 86400000);
}

function badgeByDays(days) {
    if (days == null) return 'secondary';
    if (days <= 30) return 'danger';
    if (days <= 60) return 'warning';
    return 'info';
}

export default function RootComplianceIndex() {
    const pageTitle = 'Expiring Documents';
    const [rows, setRows] = useState([]);
    const [employees, setEmployees] = useState([]);
    const [loading, setLoading] = useState(false);
    const [error, setError] = useState('');

    useEffect(() => {
        document.title = pageTitle;
    }, []);

    useEffect(() => {
        const controller = new AbortController();

        async function loadData() {
            setLoading(true);
            setError('');
            try {
                const [docsRes, employeesRes] = await Promise.all([
                    fetch('/api/employee-documents?limit=5000', {
                        method: 'GET',
                        credentials: 'same-origin',
                        signal: controller.signal,
                        headers: { Accept: 'application/json' },
                    }),
                    fetch('/api/employees?limit=1000', {
                        method: 'GET',
                        credentials: 'same-origin',
                        signal: controller.signal,
                        headers: { Accept: 'application/json' },
                    }),
                ]);

                if (!docsRes.ok) throw new Error(`Documents load failed (${docsRes.status})`);
                if (!employeesRes.ok) throw new Error(`Employees load failed (${employeesRes.status})`);

                const docsPayload = await docsRes.json();
                const employeesPayload = await employeesRes.json();

                setRows(Array.isArray(docsPayload?.data) ? docsPayload.data : []);
                setEmployees(Array.isArray(employeesPayload?.data) ? employeesPayload.data : []);
            } catch (err) {
                if (err.name !== 'AbortError') {
                    console.error(err);
                    setError('Unable to load expiring documents.');
                }
            } finally {
                setLoading(false);
            }
        }

        loadData();
        return () => controller.abort();
    }, []);

    const employeeMap = useMemo(() => {
        const map = new Map();
        employees.forEach((employee) => {
            const fullName = employee.full_name || [employee.first_name, employee.middle_name, employee.last_name].filter(Boolean).join(' ');
            map.set(String(employee.id), fullName || `Employee #${employee.id}`);
        });
        return map;
    }, [employees]);

    const expiring = useMemo(() => {
        const data = rows
            .map((doc) => ({
                ...doc,
                days: daysUntil(doc.expiry_date),
            }))
            .filter((doc) => doc.days != null && doc.days <= 90)
            .sort((a, b) => (a.days ?? 9999) - (b.days ?? 9999));

        return data;
    }, [rows]);

    return (
        <div className="page-content">
            <h1>{pageTitle}</h1>

            <div className="page-card">
                <div className="card-header">Documents Expiring in 30 / 60 / 90 Days</div>
                <div className="card-body">
                    <div className="table-responsive">
                        <table className="table">
                            <thead>
                                <tr>
                                    <th>Employee</th>
                                    <th>Document Type</th>
                                    <th>Document Name</th>
                                    <th>Expiry Date</th>
                                    <th>Days Until Expiry</th>
                                </tr>
                            </thead>
                            <tbody>
                                {loading ? (
                                    <tr><td colSpan="5" className="text-center py-4 text-muted">Loading expiring documents...</td></tr>
                                ) : error ? (
                                    <tr><td colSpan="5" className="text-center py-4 text-danger">{error}</td></tr>
                                ) : expiring.length === 0 ? (
                                    <tr><td colSpan="5" className="text-center py-4 text-muted">No documents expiring in the next 90 days.</td></tr>
                                ) : (
                                    expiring.map((doc) => (
                                        <tr key={doc.id}>
                                            <td>{employeeMap.get(String(doc.employee_id)) || '-'}</td>
                                            <td>{doc.type || '-'}</td>
                                            <td>{doc.name || '-'}</td>
                                            <td>{formatDate(doc.expiry_date)}</td>
                                            <td>
                                                {doc.days != null ? <span className={`badge bg-${badgeByDays(doc.days)}`}>{doc.days} days</span> : '-'}
                                            </td>
                                        </tr>
                                    ))
                                )}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    );
}
