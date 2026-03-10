@extends('layouts.ess')
@section('title', 'My Payslips')
@section('page-title', 'My Payslips')

@section('content')
<div class="page-toolbar">
    <form action="{{ route('ess.payslips') }}" method="GET" class="toolbar-filters d-flex gap-2 align-items-center flex-wrap">
        @include('partials.search-input', ['placeholder' => 'Search by period...'])
        <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
        <input type="hidden" name="sort_order" value="{{ request('sort_order') }}">
        @include('partials.list-toolbar')
    </form>
</div>

<div class="page-card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    @include('partials.sortable-th', ['column' => 'payroll_period_id', 'label' => 'Period'])
                    <th>Period Dates</th>
                    @include('partials.sortable-th', ['column' => 'gross_salary', 'label' => 'Gross'])
                    @include('partials.sortable-th', ['column' => 'net_salary', 'label' => 'Net'])
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payslips as $payroll)
                <tr>
                    <td>{{ optional($payroll->payrollPeriod)->name ?? '—' }}</td>
                    <td>{{ optional(optional($payroll->payrollPeriod)->period_start)->format('M d') ?? '—' }} - {{ optional(optional($payroll->payrollPeriod)->period_end)->format('M d, Y') ?? '—' }}</td>
                    <td>₱{{ number_format($payroll->gross_salary ?? 0, 2) }}</td>
                    <td>₱{{ number_format($payroll->net_salary ?? 0, 2) }}</td>
                    <td class="text-end">
                        <a href="{{ route('ess.payslips.show', $payroll->id) }}" class="btn btn-sm btn-outline-primary btn-action"><i class="bi bi-eye"></i> View</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">No payslips found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@include('partials.pagination', ['paginator' => $payslips])
@endsection
