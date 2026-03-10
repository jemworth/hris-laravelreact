import React from 'react';

export default function RootPermissionsShow() {
    return (
        <div className="page-content">
            <h1>Permission Details</h1>
            <div className="page-card">
                <p className="text-muted mb-3">Permissions are managed from the list and inline editor page.</p>
                <a href="/permissions" className="btn btn-outline-secondary">Back to list</a>
            </div>
        </div>
    );
}
