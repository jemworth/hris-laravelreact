import React, { useEffect, useState } from 'react';

function getIdFromPath() {
    const match = window.location.pathname.match(/\/employees\/([^/]+)\/?$/);
    return match ? match[1] : '';
}

function formatDate(value) {
    if (!value) return '-';
    const d = new Date(value);
    if (Number.isNaN(d.getTime())) return '-';
    return d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
}

function formatMoney(value) {
    if (value == null || value === '') return '-';
    const n = Number(value);
    if (Number.isNaN(n)) return '-';
    return `PHP ${n.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
}

export default function RootEmployeesShow() {
    const id = getIdFromPath();
    const [employee, setEmployee] = useState(null);
    const [assets, setAssets] = useState([]);
    const [loading, setLoading] = useState(false);

    useEffect(() => { document.title = 'Employee Details'; }, []);

    useEffect(() => {
        const controller = new AbortController();
        async function loadData() {
            if (!id) return;
            setLoading(true);
            try {
                const [empRes, assetRes] = await Promise.all([
                    fetch(`/api/employees/${id}`, { method: 'GET', credentials: 'same-origin', headers: { Accept: 'application/json' }, signal: controller.signal }),
                    fetch('/api/assets?limit=5000', { method: 'GET', credentials: 'same-origin', headers: { Accept: 'application/json' }, signal: controller.signal }),
                ]);
                if (empRes.ok) {
                    const emp = await empRes.json();
                    setEmployee(emp || null);
                }
                if (assetRes.ok) {
                    const payload = await assetRes.json();
                    const rows = Array.isArray(payload?.data) ? payload.data : [];
                    setAssets(rows.filter((a) => String(a.assigned_to_employee_id || a.employee_id || '') === String(id)));
                }
            } catch (err) {
                if (err.name !== 'AbortError') console.error(err);
            } finally { setLoading(false); }
        }
        loadData();
        return () => controller.abort();
    }, [id]);

    if (!id) return <div className="page-content"><h1>Employee Details</h1><div className="alert alert-info">Missing employee id in URL.</div></div>;

    const fullName = employee?.full_name || [employee?.first_name, employee?.middle_name, employee?.last_name].filter(Boolean).join(' ') || 'Employee';

    return (
        <div className="page-content">
            <h1>Employee Details</h1>
            <div className="d-flex justify-content-between align-items-center mb-3">
                <nav aria-label="breadcrumb"><ol className="breadcrumb mb-0"><li className="breadcrumb-item"><a href="/employees">Employees</a></li><li className="breadcrumb-item active">{fullName}</li></ol></nav>
                <div><a href={`/employee-documents?employee_id=${id}`} className="btn btn-outline-info btn-sm"><i className="bi bi-file-earmark me-1"></i>Documents</a><a href={`/employees/${id}/edit`} className="btn btn-outline-primary btn-sm ms-2"><i className="bi bi-pencil me-1"></i>Edit</a><a href="/employees" className="btn btn-outline-secondary btn-sm ms-2">Back</a></div>
            </div>

            <div className="detail-card card">
                <div className="card-header">Personal Information</div>
                <div className="card-body">
                    {loading ? <div className="text-muted">Loading...</div> : null}
                    {!loading && !employee ? <div className="text-muted">Employee not found.</div> : null}
                    {!loading && employee ? <>
                        <div className="d-flex align-items-start gap-4 mb-4">
                            {employee.photo_path ? <img src={`/storage/${employee.photo_path}`} alt={fullName} className="rounded object-fit-cover" style={{ width: 120, height: 120 }} /> : <span className="rounded bg-secondary d-flex align-items-center justify-content-center text-white" style={{ width: 120, height: 120, fontSize: '3rem' }}><i className="bi bi-person"></i></span>}
                            <div><h5 className="mb-1">{fullName}</h5><p className="text-muted mb-0">{employee.employee_id || '-'}</p><span className={`badge bg-${String(employee.employment_status || '').toLowerCase() === 'active' ? 'success' : 'secondary'} mt-1`}>{employee.employment_status || '-'}</span></div>
                        </div>
                        <div className="detail-row"><span className="detail-label">Employee ID</span><span className="detail-value">{employee.employee_id || '-'}</span></div>
                        <div className="detail-row"><span className="detail-label">Full Name</span><span className="detail-value">{fullName}</span></div>
                        <div className="detail-row"><span className="detail-label">Email</span><span className="detail-value">{employee.email || '-'}</span></div>
                        <div className="detail-row"><span className="detail-label">Phone</span><span className="detail-value">{employee.phone || employee.mobile || '-'}</span></div>
                        <div className="detail-row"><span className="detail-label">Department</span><span className="detail-value">{employee?.department?.name || '-'}</span></div>
                        <div className="detail-row"><span className="detail-label">Position</span><span className="detail-value">{employee?.position?.name || '-'}</span></div>
                        <div className="detail-row"><span className="detail-label">Employment Status</span><span className="detail-value">{employee.employment_status || '-'}</span></div>
                        <div className="detail-row"><span className="detail-label">Monthly Salary</span><span className="detail-value">{formatMoney(employee.monthly_salary)}</span></div>
                        <div className="detail-row"><span className="detail-label">Date Hired</span><span className="detail-value">{formatDate(employee.date_hired)}</span></div>
                    </> : null}
                </div>
            </div>

            {assets.length > 0 ? <div className="card mt-3"><div className="card-header">Assigned Assets</div><div className="card-body"><ul className="list-group list-group-flush">{assets.map((asset) => <li key={asset.id} className="list-group-item d-flex justify-content-between align-items-center"><a href={`/assets/${asset.id}`}>{asset.name || `Asset #${asset.id}`}</a><span className="badge bg-secondary">{asset?.category?.name || '-'}</span></li>)}</ul></div></div> : null}
        </div>
    );
}
