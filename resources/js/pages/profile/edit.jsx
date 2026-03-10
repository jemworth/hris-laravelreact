import React, { useEffect } from 'react';

function getContext() {
    return window.__HRIS_CONTEXT__ || {};
}

export default function RootProfileEdit() {
    const context = getContext();
    const user = context.user || {};
    const routes = context.routes || {};
    const csrfToken = context.csrfToken || document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    useEffect(() => {
        document.title = 'Edit Profile';
    }, []);

    return (
        <div className="page-content">
            <h1>Edit Profile</h1>
            <div className="form-card card">
                <div className="card-body">
                    <form action={routes.profileUpdate || '/profile'} method="POST" encType="multipart/form-data">
                        <input type="hidden" name="_token" value={csrfToken} />
                        <input type="hidden" name="_method" value="PUT" />

                        <div className="mb-3">
                            <label htmlFor="avatar" className="form-label">Profile Photo</label>
                            <div className="d-flex align-items-center gap-3 mb-2">
                                {user.photoUrl ? (
                                    <img src={user.photoUrl} alt="Avatar" className="rounded-circle object-fit-cover" style={{ width: 64, height: 64 }} />
                                ) : (
                                    <span className="rounded-circle bg-secondary d-flex align-items-center justify-content-center text-white" style={{ width: 64, height: 64 }}>
                                        <i className="bi bi-person fs-4"></i>
                                    </span>
                                )}
                                <div>
                                    <input type="file" name="avatar" id="avatar" className="form-control form-control-sm" accept="image/jpeg,image/jpg,image/png,image/gif,image/webp" />
                                    <small className="text-muted">Max 2MB. JPG, PNG, GIF, WebP.</small>
                                </div>
                            </div>
                        </div>

                        <div className="mb-3">
                            <label htmlFor="name" className="form-label">Name</label>
                            <input type="text" name="name" id="name" className="form-control" defaultValue={user.name || user.fullName || ''} />
                        </div>

                        <div className="mb-3">
                            <label htmlFor="email" className="form-label">Email</label>
                            <input type="email" name="email" id="email" className="form-control" defaultValue={user.email || ''} />
                        </div>

                        <div className="d-flex gap-2">
                            <button type="submit" className="btn btn-primary">Save Changes</button>
                            <a href={routes.profileShow || '/profile'} className="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    );
}
