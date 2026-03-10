import React, { useEffect } from 'react';

export default function RootJournalEntriesCreate() {
    useEffect(() => {
        document.title = 'Create Journal Entry';
    }, []);

    return (
        <div className="page-content">
            <h1>Create Journal Entry</h1>
            <div className="alert alert-info mb-0">Journal entries are created automatically by payroll generation in this system.</div>
        </div>
    );
}
