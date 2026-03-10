import React from 'react';

export default function RootShiftsShow() {
    return (
        <div className="page-content">
            <h1>Shift Details</h1>
            <div className="page-card">
                <p className="text-muted mb-3">This module does not have a dedicated show page in Laravel. Use the edit page from the list for full shift details.</p>
                <a href="/shifts" className="btn btn-outline-secondary">Back to list</a>
            </div>
        </div>
    );
}
