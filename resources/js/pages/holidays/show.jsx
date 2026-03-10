import React, { useEffect } from 'react';

export default function RootHolidaysShow() {
    useEffect(() => {
        document.title = 'Holiday Details';
    }, []);

    return (
        <div className="page-content">
            <h1>Holiday Details</h1>
            <div className="alert alert-info">
                Holiday details route is not used by server routes. Use the list page and edit actions instead.
            </div>
            <a href="/holidays" className="btn btn-outline-secondary">Back to Holidays</a>
        </div>
    );
}
