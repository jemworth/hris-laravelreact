import React, { useEffect, useMemo, useState } from 'react';

const REPORT_CONFIG = {
    'employee-demographics': { title: 'Employee Demographics' },
    'attendance-summary': { title: 'Attendance Summary' },
    'leave-utilization': { title: 'Leave Utilization' },
    'payroll-register': { title: 'Payroll Register' },
    'tax-contributions': { title: 'Tax Contributions' },
    'performance-trends': { title: 'Performance Trends' },
};

function getReportKey() {
    const match = window.location.pathname.match(/\/reports\/([^/]+)\/?$/);
    if (!match) return 'employee-demographics';
    return match[1];
}

function formatMoney(value) {
    const n = Number(value || 0);
    return n.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

function parseDate(input) {
    if (!input) return null;
    const d = new Date(input);
    return Number.isNaN(d.getTime()) ? null : d;
}

function inDateRange(value, startDate, endDate) {
    if (!value || (!startDate && !endDate)) return true;
    const date = parseDate(value);
    if (!date) return false;
    if (startDate && date < startDate) return false;
    if (endDate && date > endDate) return false;
    return true;
}

export default function RootReportsShow() {
    const reportKey = getReportKey();
    const config = REPORT_CONFIG[reportKey] || { title: 'Report' };

    const [filters, setFilters] = useState({ start_date: '', end_date: '' });
    const [rows, setRows] = useState([]);
    const [loading, setLoading] = useState(false);

    useEffect(() => {
        document.title = config.title;
    }, [config.title]);

    useEffect(() => {
        const controller = new AbortController();
        async function loadRows() {
            setLoading(true);
            try {
                let endpoint = '/api/employees?limit=5000';
                if (reportKey === 'attendance-summary') endpoint = '/api/attendance?limit=5000';
                if (reportKey === 'leave-utilization') endpoint = '/api/employee-leaves?limit=5000';
                if (reportKey === 'payroll-register' || reportKey === 'tax-contributions') endpoint = '/api/payroll?limit=5000';
                if (reportKey === 'performance-trends') endpoint = '/api/performance-reviews?limit=5000';

                const res = await fetch(endpoint, { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } });
                if (!res.ok) throw new Error(`Report load failed (${res.status})`);
                const payload = await res.json();
                setRows(Array.isArray(payload?.data) ? payload.data : []);
            } catch (err) {
                if (err.name !== 'AbortError') {
                    console.error(err);
                    setRows([]);
                }
            } finally {
                setLoading(false);
            }
        }
        loadRows();
        return () => controller.abort();
    }, [reportKey]);

    const filteredRows = useMemo(() => {
        const startDate = parseDate(filters.start_date);
        const endDate = parseDate(filters.end_date);

        return rows.filter((row) => {
            if (reportKey === 'employee-demographics') return inDateRange(row.date_hired || row.created_at, startDate, endDate);
            if (reportKey === 'attendance-summary') return inDateRange(row.attendance_date || row.date || row.created_at, startDate, endDate);
            if (reportKey === 'leave-utilization') return inDateRange(row.start_date || row.created_at, startDate, endDate);
            if (reportKey === 'payroll-register' || reportKey === 'tax-contributions') return inDateRange(row.created_at || row.period_end, startDate, endDate);
            if (reportKey === 'performance-trends') return inDateRange(row.review_date || row.created_at, startDate, endDate);
            return true;
        });
    }, [rows, filters, reportKey]);

    const onExport = () => {
        const params = new URLSearchParams();
        params.set('report', reportKey);
        if (filters.start_date) params.set('start_date', filters.start_date);
        if (filters.end_date) params.set('end_date', filters.end_date);
        window.location.href = `/reports/export-csv?${params.toString()}`;
    };

    const renderTable = () => {
        if (loading) return <p className="text-muted mb-0">Loading report data...</p>;
        if (filteredRows.length === 0) return <p className="text-muted mb-0">No records found for selected filters.</p>;

        if (reportKey === 'employee-demographics') {
            return (
                <div className="table-responsive">
                    <table className="table">
                        <thead><tr><th>Employee</th><th>Email</th><th>Status</th></tr></thead>
                        <tbody>{filteredRows.map((row) => <tr key={row.id}><td>{[row.first_name, row.last_name].filter(Boolean).join(' ') || row.full_name || '-'}</td><td>{row.email || '-'}</td><td>{row.employment_status || '-'}</td></tr>)}</tbody>
                    </table>
                </div>
            );
        }

        if (reportKey === 'attendance-summary') {
            return (
                <div className="table-responsive">
                    <table className="table">
                        <thead><tr><th>Date</th><th>Employee ID</th><th>Status</th><th>Time In</th><th>Time Out</th></tr></thead>
                        <tbody>{filteredRows.map((row) => <tr key={row.id}><td>{row.attendance_date || row.date || '-'}</td><td>{row.employee_id || '-'}</td><td>{row.status || '-'}</td><td>{row.time_in || '-'}</td><td>{row.time_out || '-'}</td></tr>)}</tbody>
                    </table>
                </div>
            );
        }

        if (reportKey === 'leave-utilization') {
            return (
                <div className="table-responsive">
                    <table className="table">
                        <thead><tr><th>Employee ID</th><th>Leave Type</th><th>Start Date</th><th>End Date</th><th>Days</th><th>Status</th></tr></thead>
                        <tbody>{filteredRows.map((row) => <tr key={row.id}><td>{row.employee_id || '-'}</td><td>{row.leave_type_id || row.leave_type || '-'}</td><td>{row.start_date || '-'}</td><td>{row.end_date || '-'}</td><td>{row.days || row.number_of_days || '-'}</td><td>{row.status || '-'}</td></tr>)}</tbody>
                    </table>
                </div>
            );
        }

        if (reportKey === 'payroll-register') {
            return (
                <div className="table-responsive">
                    <table className="table">
                        <thead><tr><th>Employee ID</th><th>Gross Pay</th><th>Deductions</th><th>Net Pay</th><th>Period</th></tr></thead>
                        <tbody>{filteredRows.map((row) => <tr key={row.id}><td>{row.employee_id || '-'}</td><td>{formatMoney(row.gross_pay || row.gross_salary)}</td><td>{formatMoney(row.total_deductions || row.deductions)}</td><td>{formatMoney(row.net_pay)}</td><td>{row.pay_period || row.period || '-'}</td></tr>)}</tbody>
                    </table>
                </div>
            );
        }

        if (reportKey === 'tax-contributions') {
            return (
                <div className="table-responsive">
                    <table className="table">
                        <thead><tr><th>Employee ID</th><th>Withholding Tax</th><th>SSS</th><th>PhilHealth</th><th>Pag-IBIG</th></tr></thead>
                        <tbody>{filteredRows.map((row) => <tr key={row.id}><td>{row.employee_id || '-'}</td><td>{formatMoney(row.withholding_tax || row.tax)}</td><td>{formatMoney(row.sss_contribution || row.sss)}</td><td>{formatMoney(row.philhealth_contribution || row.philhealth)}</td><td>{formatMoney(row.pagibig_contribution || row.pagibig)}</td></tr>)}</tbody>
                    </table>
                </div>
            );
        }

        return (
            <div className="table-responsive">
                <table className="table">
                    <thead><tr><th>Employee ID</th><th>Review Period</th><th>Review Date</th><th>Rating</th><th>Status</th></tr></thead>
                    <tbody>{filteredRows.map((row) => <tr key={row.id}><td>{row.employee_id || '-'}</td><td>{row.review_period || '-'}</td><td>{row.review_date || '-'}</td><td>{row.overall_rating || '-'}</td><td>{row.status || '-'}</td></tr>)}</tbody>
                </table>
            </div>
        );
    };

    return (
        <div className="page-content">
            <div className="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <h1 className="mb-0">{config.title}</h1>
                <a href="/reports" className="btn btn-outline-secondary">Back to Reports</a>
            </div>

            <div className="page-card mb-3">
                <h5 className="mb-3">Filters</h5>
                <div className="row g-3 align-items-end">
                    <div className="col-md-4"><label className="form-label">Start Date</label><input type="date" className="form-control" value={filters.start_date} onChange={(e) => setFilters((p) => ({ ...p, start_date: e.target.value }))} /></div>
                    <div className="col-md-4"><label className="form-label">End Date</label><input type="date" className="form-control" value={filters.end_date} onChange={(e) => setFilters((p) => ({ ...p, end_date: e.target.value }))} /></div>
                    <div className="col-md-4"><button type="button" className="btn btn-success" onClick={onExport}><i className="bi bi-download me-1"></i>Export CSV</button></div>
                </div>
            </div>

            <div className="page-card">
                <h5 className="mb-3">Report Data</h5>
                {renderTable()}
            </div>
        </div>
    );
}
