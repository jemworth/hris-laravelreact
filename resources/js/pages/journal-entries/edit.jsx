import React, { useEffect } from 'react';

export default function RootJournalEntriesEdit() {
    useEffect(() => {
        document.title = 'Edit Journal Entry';
    }, []);

    return (
        <div className="page-content">
            <h1>Edit Journal Entry</h1>
            <div className="alert alert-info mb-0">Manual editing is not available for journal entries in the current backend flow.</div>
        </div>
    );
}
