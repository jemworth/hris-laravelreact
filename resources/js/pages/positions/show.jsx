import React from 'react';

export default function RootPositionsShow() {
    return (
        <div className="page-content">
            <h1>Position Details</h1>
            <div className="page-card">
                <p className="text-muted mb-3">The original module does not have a dedicated details page. Use edit for full position information.</p>
                <a href="/positions" className="btn btn-outline-secondary">Back to list</a>
            </div>
        </div>
    );
}
