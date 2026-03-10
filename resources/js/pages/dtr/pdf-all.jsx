import React, { useEffect } from 'react';

export default function RootDtrPdfAll() {
    useEffect(() => {
        document.title = 'DTR PDF - All';
    }, []);

    return (
        <div className="page-content">
            <h1>DTR PDF - All Employees</h1>
            <div className="alert alert-info mb-3">This React page mirrors the Blade multi-page PDF template intent. Actual print-all DTR is generated server-side.</div>
            <p className="mb-0">Use <code>/dtr/pdf-all/{'{payroll_period}'}</code> from the DTR list page to open the generated output.</p>
        </div>
    );
}
