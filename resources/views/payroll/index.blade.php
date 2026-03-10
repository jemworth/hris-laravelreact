@extends('layouts.app')
@section('title', 'Payroll')
@section('page-title', 'Payroll - ' . $payrollPeriod->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('payroll-periods.index') }}">Payroll Periods</a></li>
            <li class="breadcrumb-item"><a href="{{ route('payroll-periods.show', $payrollPeriod) }}">{{ $payrollPeriod->name }}</a></li>
            <li class="breadcrumb-item active">Payroll List</li>
        </ol>
    </nav>
    <div class="d-flex gap-2">
        <form action="{{ route('payroll.generate', $payrollPeriod) }}" method="POST" class="d-inline" data-confirm="Generate payroll for this period?">
            @csrf
            <button type="submit" class="btn btn-success btn-sm"><i class="bi bi-gear me-1"></i>Generate Payroll</button>
        </form>
        <a href="{{ route('payroll-periods.show', $payrollPeriod) }}" class="btn btn-outline-secondary btn-sm">Back to Period</a>
    </div>
</div>

<div class="page-card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Employee</th>
                    <th>Employee ID</th>
                    <th>Gross Salary</th>
                    <th>Allowances</th>
                    <th>Deductions</th>
                    <th>Net Salary</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payrolls as $p)
                <tr>
                    <td>{{ optional($p->employee)->full_name ?? '—' }}</td>
                    <td>{{ optional($p->employee)->employee_id ?? '—' }}</td>
                    <td>₱{{ number_format($p->gross_salary ?? 0, 2) }}</td>
                    <td>₱{{ number_format($p->total_allowances ?? 0, 2) }}</td>
                    <td>₱{{ number_format(($p->sss ?? 0) + ($p->philhealth ?? 0) + ($p->pagibig ?? 0) + ($p->tax ?? 0) + ($p->total_deductions ?? 0), 2) }}</td>
                    <td>₱{{ number_format($p->net_salary ?? 0, 2) }}</td>
                    <td class="text-end">
                        <a href="{{ route('payroll.show', [$payrollPeriod, $p]) }}" class="btn btn-sm btn-outline-primary btn-action"><i class="bi bi-receipt"></i> Payslip</a>
                        <a href="{{ route('payroll.pdf', [$payrollPeriod, $p]) }}" class="btn btn-sm btn-outline-secondary btn-action" target="_blank"><i class="bi bi-file-earmark-pdf"></i> PDF</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">No payroll records. Click "Generate Payroll" to create records.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
