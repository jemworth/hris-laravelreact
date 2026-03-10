import React, { useEffect } from 'react';

export default function RootPayrollPdf() {
    useEffect(() => {
        document.title = 'Payroll PDF';
    }, []);

    return (
        <div className="page-content">
            <h1>Payroll PDF</h1>
            <div className="alert alert-info mb-0">Printable payslip output is generated server-side from `resources/views/payroll/pdf.blade.php` via DomPDF.</div>
        </div>
    );
}
