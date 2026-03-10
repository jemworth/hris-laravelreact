import React, { useEffect } from 'react';

function getContext() {
    return window.__HRIS_CONTEXT__ || {};
}

export default function RootProfileIndex() {
    const context = getContext();
    const user = context.user || {};
    const flash = context.flash || {};

    useEffect(() => {
        document.title = 'My Profile';
    }, []);

    return (
        <div className="page-content">
            <div className="d-flex justify-content-between align-items-center mb-3">
                <h5 className="mb-0">Profile</h5>
                <a href="/profile/edit" className="btn btn-outline-primary btn-sm">
                    <i className="bi bi-pencil me-1"></i>Edit Profile
                </a>
            </div>

            {flash.success ? <div className="alert alert-success">{flash.success}</div> : null}
            {flash.error ? <div className="alert alert-danger">{flash.error}</div> : null}

            <div className="detail-card card">
                <div className="card-body">
                    <div className="d-flex align-items-start gap-4 mb-4">
                        {user.photoUrl ? (
                            <img src={user.photoUrl} alt="Avatar" className="rounded-circle object-fit-cover" style={{ width: 100, height: 100 }} />
                        ) : (
                            <span className="rounded-circle bg-secondary d-flex align-items-center justify-content-center text-white" style={{ width: 100, height: 100, fontSize: '2.5rem' }}>
                                <i className="bi bi-person"></i>
                            </span>
                        )}
                        <div>
                            <h5 className="mb-1">{user.fullName || 'User'}</h5>
                            <p className="text-muted mb-0">{user.email || '—'}</p>
                            <span className="badge bg-secondary mt-1">{user.role || 'User'}</span>
                        </div>
                    </div>

                    <div className="detail-row">
                        <span className="detail-label">Username</span>
                        <span className="detail-value">{user.username || '—'}</span>
                    </div>
                    <div className="detail-row">
                        <span className="detail-label">Name</span>
                        <span className="detail-value">{user.fullName || user.name || '—'}</span>
                    </div>
                    <div className="detail-row">
                        <span className="detail-label">Email</span>
                        <span className="detail-value">{user.email || '—'}</span>
                    </div>
                    {user.employee ? (
                        <div className="detail-row">
                            <span className="detail-label">Employee</span>
                            <span className="detail-value">{user.employee.fullName} ({user.employee.employeeId})</span>
                        </div>
                    ) : null}
                </div>
            </div>
        </div>
    );
}
