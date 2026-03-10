import React, { useEffect } from 'react';

export default function RootDtrPdf() {
    useEffect(() => {
        document.title = 'DTR PDF';
    }, []);

    return (
        <div className="page-content">
            <h1>DTR PDF</h1>
            <div className="alert alert-info mb-3">This React page mirrors the Blade PDF template intent. Actual printable DTR remains generated server-side.</div>
            <p className="mb-0">Use the DTR list action <code>/dtr/{'{employee}'}/pdf/{'{payroll_period}'}</code> to open the real printable document.</p>
        </div>
    );
}
