import React from 'react';

export default function RootRolesShow() {
    return (
        <div className="page-content">
            <h1>Role Details</h1>
            <div className="page-card">
                <p className="text-muted mb-3">Use the edit page to view and update role details and assigned permissions.</p>
                <a href="/roles" className="btn btn-outline-secondary">Back to list</a>
            </div>
        </div>
    );
}
