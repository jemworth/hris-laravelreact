import React, { useEffect } from 'react';

function getContext() {
    return window.__HRIS_CONTEXT__ || {};
}

export default function RootProfileChangePassword() {
    const context = getContext();
    const routes = context.routes || {};
    const flash = context.flash || {};
    const csrfToken = context.csrfToken || document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    useEffect(() => {
        document.title = 'Change Password';
    }, []);

    return (
        <div className="page-content">
            <h1>Change Password</h1>
            <div className="form-card card">
                <div className="card-body">
                    {flash.success ? <div className="alert alert-success">{flash.success}</div> : null}
                    {flash.error ? <div className="alert alert-danger">{flash.error}</div> : null}

                    <form action={routes.profileChangePasswordUpdate || '/profile/change-password'} method="POST">
                        <input type="hidden" name="_token" value={csrfToken} />
                        <input type="hidden" name="_method" value="PUT" />

                        <div className="mb-3">
                            <label htmlFor="current_password" className="form-label">Current Password <span className="text-danger">*</span></label>
                            <input type="password" name="current_password" id="current_password" className="form-control" required autoComplete="current-password" />
                        </div>

                        <div className="mb-3">
                            <label htmlFor="password" className="form-label">New Password <span className="text-danger">*</span></label>
                            <input type="password" name="password" id="password" className="form-control" required minLength={6} autoComplete="new-password" />
                            <small className="text-muted">Minimum 6 characters.</small>
                        </div>

                        <div className="mb-3">
                            <label htmlFor="password_confirmation" className="form-label">Confirm New Password <span className="text-danger">*</span></label>
                            <input type="password" name="password_confirmation" id="password_confirmation" className="form-control" required minLength={6} autoComplete="new-password" />
                        </div>

                        <div className="d-flex gap-2">
                            <button type="submit" className="btn btn-primary">Change Password</button>
                            <a href={routes.dashboard || '/dashboard'} className="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    );
}
