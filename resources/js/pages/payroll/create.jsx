import React, { useEffect } from 'react';

export default function RootPayrollCreate() {
    useEffect(() => {
        document.title = 'Create Payroll';
    }, []);

    return (
        <div className="page-content">
            <h1>Create Payroll</h1>
            <div className="alert alert-info mb-0">Payroll records are generated from a payroll period using the Generate Payroll action.</div>
        </div>
    );
}
