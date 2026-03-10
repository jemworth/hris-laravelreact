@extends('layouts.app')
@section('title', 'Reports')
@section('page-title', 'Reports')

@section('content')
<div class="dashboard-header mb-4">
    <h1><i class="bi bi-graph-up title-icon"></i>Reports</h1>
    <p class="text-muted">Select a report to view and export data.</p>
</div>

<div class="row g-3">
    <div class="col-md-6 col-lg-4">
        <a href="{{ route('reports.employee-demographics') }}" class="card text-decoration-none text-dark h-100 report-card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="report-icon bg-primary bg-opacity-10 text-primary rounded p-3">
                    <i class="bi bi-people fs-4"></i>
                </div>
                <div>
                    <h6 class="mb-1">Employee Demographics</h6>
                    <small class="text-muted">Headcount by department and gender</small>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-6 col-lg-4">
        <a href="{{ route('reports.attendance-summary') }}" class="card text-decoration-none text-dark h-100 report-card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="report-icon bg-success bg-opacity-10 text-success rounded p-3">
                    <i class="bi bi-clock-history fs-4"></i>
                </div>
                <div>
                    <h6 class="mb-1">Attendance Summary</h6>
                    <small class="text-muted">Attendance records by date and employee</small>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-6 col-lg-4">
        <a href="{{ route('reports.leave-utilization') }}" class="card text-decoration-none text-dark h-100 report-card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="report-icon bg-info bg-opacity-10 text-info rounded p-3">
                    <i class="bi bi-calendar-minus fs-4"></i>
                </div>
                <div>
                    <h6 class="mb-1">Leave Utilization</h6>
                    <small class="text-muted">Leave usage by type and employee</small>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-6 col-lg-4">
        <a href="{{ route('reports.payroll-register') }}" class="card text-decoration-none text-dark h-100 report-card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="report-icon bg-warning bg-opacity-10 text-warning rounded p-3">
                    <i class="bi bi-cash-stack fs-4"></i>
                </div>
                <div>
                    <h6 class="mb-1">Payroll Register</h6>
                    <small class="text-muted">Gross, deductions, and net pay</small>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-6 col-lg-4">
        <a href="{{ route('reports.tax-contributions') }}" class="card text-decoration-none text-dark h-100 report-card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="report-icon bg-secondary bg-opacity-10 text-secondary rounded p-3">
                    <i class="bi bi-bank fs-4"></i>
                </div>
                <div>
                    <h6 class="mb-1">Tax Contributions</h6>
                    <small class="text-muted">SSS, PhilHealth, Pag-IBIG, Tax</small>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-6 col-lg-4">
        <a href="{{ route('reports.performance-trends') }}" class="card text-decoration-none text-dark h-100 report-card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="report-icon bg-danger bg-opacity-10 text-danger rounded p-3">
                    <i class="bi bi-graph-up-arrow fs-4"></i>
                </div>
                <div>
                    <h6 class="mb-1">Performance Trends</h6>
                    <small class="text-muted">Review ratings over time</small>
                </div>
            </div>
        </a>
    </div>
</div>
@endsection
