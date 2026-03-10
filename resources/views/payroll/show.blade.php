@extends('layouts.app')
@section('title', 'Payslip')
@section('page-title', 'Payslip')

@push('styles')
<link href="{{ asset('css/payroll.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('payroll-periods.index') }}">Payroll Periods</a></li>
            <li class="breadcrumb-item"><a href="{{ route('payroll.index', $payrollPeriod) }}">{{ $payrollPeriod->name }}</a></li>
            <li class="breadcrumb-item active">Payslip - {{ optional($payroll->employee)->full_name }}</li>
        </ol>
    </nav>
    <div>
        <a href="{{ route('payroll.pdf', [$payrollPeriod, $payroll]) }}" class="btn btn-outline-primary btn-sm" target="_blank"><i class="bi bi-file-earmark-pdf me-1"></i>View PDF</a>
        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="window.print()"><i class="bi bi-printer me-1"></i>Print</button>
        <a href="{{ route('payroll.index', $payrollPeriod) }}" class="btn btn-outline-secondary btn-sm">Back to List</a>
    </div>
</div>

<div class="form-card card payslip-card">
    <div class="card-body">
        <div class="text-center border-bottom pb-3 mb-3">
            <h5 class="mb-1">PAYSLIP</h5>
            <p class="text-muted mb-0 small">{{ $payrollPeriod->name }} | {{ $payrollPeriod->period_start->format('M d') }} - {{ $payrollPeriod->period_end->format('M d, Y') }}</p>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
                <strong>Employee:</strong> {{ optional($payroll->employee)->full_name ?? '—' }}<br>
                <strong>ID:</strong> {{ optional($payroll->employee)->employee_id ?? '—' }}<br>
                <strong>Department:</strong> {{ optional(optional($payroll->employee)->department)->name ?? '—' }}<br>
                <strong>Position:</strong> {{ optional(optional($payroll->employee)->position)->name ?? '—' }}
            </div>
            <div class="col-md-6 text-md-end">
                <strong>Pay Date:</strong> {{ optional($payrollPeriod->pay_date)->format('M d, Y') ?? '—' }}
            </div>
        </div>
        <table class="table table-sm mb-0">
            <thead>
                <tr>
                    <th>Earnings</th>
                    <th class="text-end">Amount</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Gross Salary</td>
                    <td class="text-end">₱{{ number_format($payroll->gross_salary ?? 0, 2) }}</td>
                </tr>
                @if(($payroll->total_allowances ?? 0) > 0)
                <tr>
                    <td>Allowances</td>
                    <td class="text-end">₱{{ number_format($payroll->total_allowances, 2) }}</td>
                </tr>
                @endif
            </tbody>
        </table>
        <table class="table table-sm mb-0 mt-2">
            <thead>
                <tr>
                    <th>Deductions</th>
                    <th class="text-end">Amount</th>
                </tr>
            </thead>
            <tbody>
                @if(($payroll->sss ?? 0) > 0)
                <tr><td>SSS</td><td class="text-end">₱{{ number_format($payroll->sss, 2) }}</td></tr>
                @endif
                @if(($payroll->philhealth ?? 0) > 0)
                <tr><td>PhilHealth</td><td class="text-end">₱{{ number_format($payroll->philhealth, 2) }}</td></tr>
                @endif
                @if(($payroll->pagibig ?? 0) > 0)
                <tr><td>Pag-IBIG</td><td class="text-end">₱{{ number_format($payroll->pagibig, 2) }}</td></tr>
                @endif
                @if(($payroll->tax ?? 0) > 0)
                <tr><td>Tax</td><td class="text-end">₱{{ number_format($payroll->tax, 2) }}</td></tr>
                @endif
                @if(($payroll->total_deductions ?? 0) > 0)
                <tr><td>Other Deductions</td><td class="text-end">₱{{ number_format($payroll->total_deductions, 2) }}</td></tr>
                @endif
            </tbody>
        </table>
        <div class="border-top pt-3 mt-3">
            <div class="d-flex justify-content-between align-items-center">
                <strong>NET SALARY</strong>
                <strong class="fs-5">₱{{ number_format($payroll->net_salary ?? 0, 2) }}</strong>
            </div>
        </div>
    </div>
</div>
@endsection
