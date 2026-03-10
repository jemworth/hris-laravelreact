import React, { useEffect } from 'react';

export default function RootPayrollEdit() {
    useEffect(() => {
        document.title = 'Edit Payroll';
    }, []);

    return (
        <div className="page-content">
            <h1>Edit Payroll</h1>
            <div className="alert alert-info mb-0">Direct payroll editing is not supported in the current backend workflow.</div>
        </div>
    );
}
