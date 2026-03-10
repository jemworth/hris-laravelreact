@extends('layouts.app')
@section('title', 'PhilHealth Ranges')
@section('page-title', 'PhilHealth Contribution Ranges')

@section('content')
<div class="page-toolbar">
    <form action="{{ route('philhealth-ranges.index') }}" method="GET" class="toolbar-filters d-flex gap-2 align-items-center flex-wrap">
        @include('partials.search-input', ['placeholder' => 'Search salary/contribution...'])
        <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
        <input type="hidden" name="sort_order" value="{{ request('sort_order') }}">
        @include('partials.list-toolbar')
    </form>
    <a href="{{ route('philhealth-ranges.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Range</a>
</div>

<div class="page-card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    @include('partials.sortable-th', ['column' => 'salary_min', 'label' => 'Salary Min'])
                    @include('partials.sortable-th', ['column' => 'salary_max', 'label' => 'Salary Max'])
                    @include('partials.sortable-th', ['column' => 'employee_contribution', 'label' => 'Employee Contribution'])
                    @include('partials.sortable-th', ['column' => 'total_contribution', 'label' => 'Employer Contribution'])
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($philhealthRanges as $range)
                <tr>
                    <td>₱{{ number_format($range->salary_min, 2) }}</td>
                    <td>₱{{ number_format($range->salary_max, 2) }}</td>
                    <td>₱{{ number_format($range->employee_contribution, 2) }}</td>
                    <td>₱{{ number_format($range->employer_contribution, 2) }}</td>
                    <td class="text-end">
                        <a href="{{ route('philhealth-ranges.edit', $range) }}" class="btn btn-sm btn-outline-secondary btn-action"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('philhealth-ranges.destroy', $range) }}" method="POST" class="d-inline" data-confirm="Delete this range?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger btn-action"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">No PhilHealth ranges found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@include('partials.pagination', ['paginator' => $philhealthRanges])
@endsection
