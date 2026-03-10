@extends('layouts.app')
@section('title', 'Payroll Register Report')
@section('page-title', 'Payroll Register')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('reports.index') }}">Reports</a></li>
            <li class="breadcrumb-item active">Payroll Register</li>
        </ol>
    </nav>
    @include('reports._export_form', ['report' => 'payroll-register'])
</div>

@include('reports._filters', ['action' => route('reports.payroll-register'), 'departments' => $departments])

<div class="page-card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Payroll Register</span>
        <span class="badge bg-warning">Net: ₱{{ number_format($data['total_net'] ?? 0, 2) }}</span>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Department</th>
                        <th>Period</th>
                        <th class="text-end">Gross</th>
                        <th class="text-end">Deductions</th>
                        <th class="text-end">Net</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data['payrolls'] ?? [] as $p)
                    <tr>
                        <td>{{ optional($p->employee)->full_name ?? '—' }}</td>
                        <td>{{ optional(optional($p->employee)->department)->name ?? '—' }}</td>
                        <td>{{ optional($p->payrollPeriod)->name ?? '—' }}</td>
                        <td class="text-end">₱{{ number_format($p->gross_salary ?? 0, 2) }}</td>
                        <td class="text-end">₱{{ number_format($p->total_deductions ?? 0, 2) }}</td>
                        <td class="text-end">₱{{ number_format($p->net_salary ?? 0, 2) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center py-4 text-muted">No data found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
