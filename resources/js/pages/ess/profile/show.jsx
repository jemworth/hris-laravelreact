import React, { useEffect, useState } from 'react';

function formatDate(value) {
    if (!value) return '-';
    const d = new Date(value);
    if (Number.isNaN(d.getTime())) return '-';
    return d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
}

export default function RootEssProfileShow() {
    const [employee, setEmployee] = useState(null);

    useEffect(() => { document.title = 'My Profile'; }, []);
    useEffect(() => {
        const controller = new AbortController();
        async function loadProfile() {
            try {
                const res = await fetch('/api/employees?limit=1', { method: 'GET', credentials: 'same-origin', headers: { Accept: 'application/json' }, signal: controller.signal });
                if (!res.ok) throw new Error(`Load failed (${res.status})`);
                const payload = await res.json();
                const first = Array.isArray(payload?.data) && payload.data.length > 0 ? payload.data[0] : null;
                setEmployee(first);
            } catch (err) {
                if (err.name !== 'AbortError') console.error(err);
            }
        }
        loadProfile();
        return () => controller.abort();
    }, []);

    const fullName = employee?.full_name || [employee?.first_name, employee?.middle_name, employee?.last_name].filter(Boolean).join(' ') || '-';

    return <div className="page-content"><h1>My Profile</h1><div className="d-flex justify-content-between align-items-center mb-3"><h5 className="mb-0">Personal Information</h5><a href="/ess/profile/edit" className="btn btn-outline-primary btn-sm"><i className="bi bi-pencil me-1"></i>Edit Profile</a></div><div className="detail-card card"><div className="card-body">{!employee ? <div className="text-muted">No profile data available.</div> : <><div className="detail-row"><span className="detail-label">Employee ID</span><span className="detail-value">{employee.employee_id || '-'}</span></div><div className="detail-row"><span className="detail-label">Full Name</span><span className="detail-value">{fullName}</span></div><div className="detail-row"><span className="detail-label">Email</span><span className="detail-value">{employee.email || '-'}</span></div><div className="detail-row"><span className="detail-label">Phone</span><span className="detail-value">{employee.phone || employee.mobile || '-'}</span></div><div className="detail-row"><span className="detail-label">Address</span><span className="detail-value">{employee.address || '-'}</span></div><div className="detail-row"><span className="detail-label">Department</span><span className="detail-value">{employee?.department?.name || '-'}</span></div><div className="detail-row"><span className="detail-label">Position</span><span className="detail-value">{employee?.position?.name || '-'}</span></div><div className="detail-row"><span className="detail-label">Employment Status</span><span className="detail-value">{employee.employment_status || '-'}</span></div><div className="detail-row"><span className="detail-label">Date Hired</span><span className="detail-value">{formatDate(employee.date_hired)}</span></div><div className="detail-row"><span className="detail-label">Emergency Contact</span><span className="detail-value">{employee.emergency_contact || '-'}</span></div></>}</div></div></div>;
}
