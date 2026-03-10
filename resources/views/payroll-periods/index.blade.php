@extends('layouts.app')
@section('title', 'Payroll Periods')
@section('page-title', 'Payroll Periods')

@section('content')
<div class="page-toolbar">
    <form action="{{ route('payroll-periods.index') }}" method="GET" class="toolbar-filters d-flex gap-2 align-items-center flex-wrap">
        @include('partials.search-input')
        <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
        <input type="hidden" name="sort_order" value="{{ request('sort_order') }}">
        @include('partials.list-toolbar')
    </form>
    <a href="{{ route('payroll-periods.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Payroll Period</a>
</div>

<div class="page-card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    @include('partials.sortable-th', ['column' => 'name', 'label' => 'Name'])
                    @include('partials.sortable-th', ['column' => 'period_start', 'label' => 'Period Start'])
                    @include('partials.sortable-th', ['column' => 'period_end', 'label' => 'Period End'])
                    @include('partials.sortable-th', ['column' => 'pay_date', 'label' => 'Pay Date'])
                    @include('partials.sortable-th', ['column' => 'status', 'label' => 'Status'])
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payrollPeriods as $period)
                <tr>
                    <td>{{ $period->name }}</td>
                    <td>{{ optional($period->period_start)->format('M d, Y') ?? '—' }}</td>
                    <td>{{ optional($period->period_end)->format('M d, Y') ?? '—' }}</td>
                    <td>{{ optional($period->pay_date)->format('M d, Y') ?? '—' }}</td>
                    <td><span class="badge bg-{{ $period->status === 'processed' ? 'success' : ($period->status === 'draft' ? 'secondary' : 'warning') }}">{{ ucfirst($period->status ?? 'draft') }}</span></td>
                    <td class="text-end">
                        <a href="{{ route('payroll-periods.show', $period) }}" class="btn btn-sm btn-outline-primary btn-action"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('payroll.index', $period) }}" class="btn btn-sm btn-outline-info btn-action" title="View Payroll"><i class="bi bi-cash-stack"></i></a>
                        <a href="{{ route('payroll-periods.edit', $period) }}" class="btn btn-sm btn-outline-secondary btn-action"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('payroll-periods.destroy', $period) }}" method="POST" class="d-inline" data-confirm="Delete this payroll period?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger btn-action"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">No payroll periods found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@include('partials.pagination', ['paginator' => $payrollPeriods])
@endsection
