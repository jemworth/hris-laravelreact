@extends('layouts.app')
@section('title', 'Performance Goals')
@section('page-title', 'Performance Goals')

@section('content')
<div class="page-toolbar">
    <form action="{{ route('performance-goals.index') }}" method="GET" class="toolbar-filters d-flex gap-2 align-items-center flex-wrap">
        @include('partials.search-input')
        <select name="employee_id" class="form-select" style="max-width: 200px;">
            <option value="">All Employees</option>
            @foreach(\App\Models\Employee::orderBy('last_name')->get() as $emp)
                <option value="{{ $emp->id }}" {{ request('employee_id') == $emp->id ? 'selected' : '' }}>{{ $emp->full_name }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-outline-secondary"><i class="bi bi-filter"></i></button>
        <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
        <input type="hidden" name="sort_order" value="{{ request('sort_order') }}">
        @include('partials.list-toolbar')
    </form>
    <a href="{{ route('performance-goals.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Goal</a>
</div>

<div class="page-card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Employee</th>
                    @include('partials.sortable-th', ['column' => 'title', 'label' => 'Title'])
                    @include('partials.sortable-th', ['column' => 'target_date', 'label' => 'Target Date'])
                    @include('partials.sortable-th', ['column' => 'status', 'label' => 'Status'])
                    <th>Weight</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($performanceGoals as $goal)
                <tr>
                    <td>{{ optional($goal->employee)->full_name ?? '—' }}</td>
                    <td>{{ $goal->title }}</td>
                    <td>{{ optional($goal->target_date)->format('M d, Y') ?? '—' }}</td>
                    <td><span class="badge bg-{{ $goal->status === 'Completed' ? 'success' : ($goal->status === 'In Progress' ? 'primary' : 'secondary') }}">{{ $goal->status ?? 'Pending' }}</span></td>
                    <td>{{ $goal->weight ? $goal->weight . '%' : '—' }}</td>
                    <td class="text-end">
                        <a href="{{ route('performance-goals.edit', $goal) }}" class="btn btn-sm btn-outline-secondary btn-action"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('performance-goals.destroy', $goal) }}" method="POST" class="d-inline" data-confirm="Delete this goal?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger btn-action"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">No performance goals found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@include('partials.pagination', ['paginator' => $performanceGoals])
@endsection
