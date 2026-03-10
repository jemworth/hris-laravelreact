import React, { useEffect } from 'react';

export default function RootLeaveBalancesCreate() {
    useEffect(() => {
        document.title = 'Create Leave Balance';
    }, []);

    return (
        <div className="page-content">
            <h1>Create Leave Balance</h1>
            <div className="alert alert-info mb-0">Use Leave Balance Initialize from the list page to create balances for all employees.</div>
        </div>
    );
}
