@extends('layouts.app')
@section('title', 'Leave Types')
@section('page-title', 'Leave Types')

@section('content')
<div class="page-toolbar">
    <form action="{{ route('leave-types.index') }}" method="GET" class="toolbar-filters d-flex gap-2 align-items-center flex-wrap">
        @include('partials.search-input')
        <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
        <input type="hidden" name="sort_order" value="{{ request('sort_order') }}">
        @include('partials.list-toolbar')
    </form>
    <a href="{{ route('leave-types.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Leave Type</a>
</div>

<div class="page-card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    @include('partials.sortable-th', ['column' => 'code', 'label' => 'Code'])
                    @include('partials.sortable-th', ['column' => 'name', 'label' => 'Name'])
                    @include('partials.sortable-th', ['column' => 'default_days_per_year', 'label' => 'Days/Year'])
                    <th>Paid</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($leaveTypes as $leaveType)
                <tr>
                    <td>{{ $leaveType->code ?? '—' }}</td>
                    <td>{{ $leaveType->name }}</td>
                    <td>{{ $leaveType->default_days_per_year ?? '—' }}</td>
                    <td><span class="badge bg-{{ $leaveType->is_paid ? 'success' : 'secondary' }}">{{ $leaveType->is_paid ? 'Yes' : 'No' }}</span></td>
                    <td><span class="badge bg-{{ $leaveType->is_active ? 'success' : 'secondary' }}">{{ $leaveType->is_active ? 'Active' : 'Inactive' }}</span></td>
                    <td class="text-end">
                        <a href="{{ route('leave-types.edit', $leaveType) }}" class="btn btn-sm btn-outline-secondary btn-action"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('leave-types.destroy', $leaveType) }}" method="POST" class="d-inline" data-confirm="Delete this leave type?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger btn-action"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">No leave types found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@include('partials.pagination', ['paginator' => $leaveTypes])
@endsection
