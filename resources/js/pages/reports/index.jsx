import React, { useEffect } from 'react';

const REPORTS = [
    { key: 'employee-demographics', title: 'Employee Demographics', description: 'Headcount distribution and employment profile.' },
    { key: 'attendance-summary', title: 'Attendance Summary', description: 'Present, absent, and tardiness trends.' },
    { key: 'leave-utilization', title: 'Leave Utilization', description: 'Leave usage by employee and type.' },
    { key: 'payroll-register', title: 'Payroll Register', description: 'Payroll earnings and deductions snapshot.' },
    { key: 'tax-contributions', title: 'Tax Contributions', description: 'Withholding tax and mandated contribution totals.' },
    { key: 'performance-trends', title: 'Performance Trends', description: 'Performance rating movement over periods.' },
];

export default function RootReportsIndex() {
    useEffect(() => {
        document.title = 'Reports';
    }, []);

    return (
        <div className="page-content">
            <h1>Reports</h1>
            <p className="text-muted">Select a report to apply filters, export CSV, and view tabular data.</p>
            <div className="row g-3">
                {REPORTS.map((report) => (
                    <div className="col-md-6 col-lg-4" key={report.key}>
                        <div className="page-card h-100 d-flex flex-column justify-content-between">
                            <div>
                                <h5 className="mb-2">{report.title}</h5>
                                <p className="text-muted mb-0">{report.description}</p>
                            </div>
                            <div className="mt-3">
                                <a href={`/reports/${report.key}`} className="btn btn-outline-primary btn-sm">Open Report</a>
                            </div>
                        </div>
                    </div>
                ))}
            </div>
        </div>
    );
}
