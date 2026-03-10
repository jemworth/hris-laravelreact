@extends('layouts.app')
@section('title', 'Leave Balances')
@section('page-title', 'Leave Balances')

@section('content')
<div class="page-toolbar">
    <form action="{{ route('leave-balances.index') }}" method="GET" class="toolbar-filters d-flex gap-2 flex-wrap align-items-center">
        @include('partials.search-input', ['placeholder' => 'Search employee/year/leave type...'])
        <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
        <input type="hidden" name="sort_order" value="{{ request('sort_order') }}">
        <select name="employee_id" class="form-select" style="max-width: 200px;">
            <option value="">All Employees</option>
            @foreach(\App\Models\Employee::orderBy('last_name')->get() as $emp)
                <option value="{{ $emp->id }}" {{ request('employee_id') == $emp->id ? 'selected' : '' }}>{{ $emp->full_name }}</option>
            @endforeach
        </select>
        <select name="year" class="form-select" style="max-width: 120px;">
            <option value="">All Years</option>
            @for($y = now()->year; $y >= now()->year - 3; $y--)
                <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
            @endfor
        </select>
        <button type="submit" class="btn btn-outline-secondary"><i class="bi bi-filter"></i></button>
        @include('partials.list-toolbar')
        <form action="{{ route('leave-balances.initialize') }}" method="POST" class="d-inline" data-confirm="Initialize leave balances for all employees for {{ now()->year }}?" data-confirm-type="confirm">
            @csrf
            <input type="hidden" name="year" value="{{ now()->year }}">
            <button type="submit" class="btn btn-outline-primary">Initialize {{ now()->year }}</button>
        </form>
    </form>
</div>

<div class="page-card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Employee</th>
                    <th>Leave Type</th>
                    @include('partials.sortable-th', ['column' => 'year', 'label' => 'Year'])
                    @include('partials.sortable-th', ['column' => 'entitled', 'label' => 'Entitled'])
                    @include('partials.sortable-th', ['column' => 'used', 'label' => 'Used'])
                    @include('partials.sortable-th', ['column' => 'balance', 'label' => 'Balance'])
                    <th>Carried Over</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($leaveBalances as $lb)
                <tr>
                    <td>{{ optional($lb->employee)->full_name ?? '—' }}</td>
                    <td>{{ optional($lb->leaveType)->name ?? '—' }}</td>
                    <td>{{ $lb->year }}</td>
                    <td>{{ number_format($lb->entitled, 1) }}</td>
                    <td>{{ number_format($lb->used, 1) }}</td>
                    <td>{{ number_format($lb->balance, 1) }}</td>
                    <td>{{ number_format($lb->carried_over ?? 0, 1) }}</td>
                    <td class="text-end">
                        <a href="{{ route('leave-balances.edit', $lb) }}" class="btn btn-sm btn-outline-secondary btn-action"><i class="bi bi-pencil"></i></a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-4 text-muted">No leave balances found. Use "Initialize" to create balances for all employees.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@include('partials.pagination', ['paginator' => $leaveBalances])
@endsection
