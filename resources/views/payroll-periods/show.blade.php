@extends('layouts.app')
@section('title', 'Payroll Period Details')
@section('page-title', 'Payroll Period Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('payroll-periods.index') }}">Payroll Periods</a></li>
            <li class="breadcrumb-item active">{{ $payrollPeriod->name }}</li>
        </ol>
    </nav>
    <div class="d-flex gap-2">
        <form action="{{ route('payroll.generate', $payrollPeriod) }}" method="POST" class="d-inline" data-confirm="Generate payroll for this period? This will add payroll records for active employees.">
            @csrf
            <button type="submit" class="btn btn-success btn-sm"><i class="bi bi-gear me-1"></i>Generate Payroll</button>
        </form>
        <a href="{{ route('payroll.index', $payrollPeriod) }}" class="btn btn-primary btn-sm"><i class="bi bi-cash-stack me-1"></i>View Payroll List</a>
        <a href="{{ route('payroll-periods.edit', $payrollPeriod) }}" class="btn btn-outline-secondary btn-sm">Edit</a>
        <a href="{{ route('payroll-periods.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
    </div>
</div>

<div class="detail-card card mb-4">
    <div class="card-header">Period Information</div>
    <div class="card-body">
        <div class="detail-row">
            <span class="detail-label">Name</span>
            <span class="detail-value">{{ $payrollPeriod->name }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Period</span>
            <span class="detail-value">{{ optional($payrollPeriod->period_start)->format('M d, Y') ?? '—' }} to {{ optional($payrollPeriod->period_end)->format('M d, Y') ?? '—' }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Pay Date</span>
            <span class="detail-value">{{ optional($payrollPeriod->pay_date)->format('M d, Y') ?? '—' }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Status</span>
            <span class="detail-value"><span class="badge bg-{{ $payrollPeriod->status === 'processed' ? 'success' : ($payrollPeriod->status === 'draft' ? 'secondary' : 'warning') }}">{{ ucfirst($payrollPeriod->status ?? 'draft') }}</span></span>
        </div>
    </div>
</div>

<div class="page-card">
    <div class="card-header bg-white border-bottom py-3">
        <h6 class="mb-0">Payroll List ({{ $payrollPeriod->payrolls->count() }} employees)</h6>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Employee</th>
                    <th>Gross Salary</th>
                    <th>Deductions</th>
                    <th>Net Salary</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payrollPeriod->payrolls as $p)
                <tr>
                    <td>{{ optional($p->employee)->full_name ?? '—' }}</td>
                    <td>₱{{ number_format($p->gross_salary ?? 0, 2) }}</td>
                    <td>₱{{ number_format(($p->sss ?? 0) + ($p->philhealth ?? 0) + ($p->pagibig ?? 0) + ($p->tax ?? 0) + ($p->total_deductions ?? 0), 2) }}</td>
                    <td>₱{{ number_format($p->net_salary ?? 0, 2) }}</td>
                    <td class="text-end">
                        <a href="{{ route('payroll.show', [$payrollPeriod, $p]) }}" class="btn btn-sm btn-outline-primary btn-action"><i class="bi bi-receipt"></i> Payslip</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">No payroll records. Click "Generate Payroll" to create records for active employees.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
