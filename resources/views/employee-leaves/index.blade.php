@extends('layouts.app')
@section('title', 'Leave Requests')
@section('page-title', 'Leave Requests')

@section('content')
<div class="page-toolbar">
    <form action="{{ route('employee-leaves.index') }}" method="GET" class="toolbar-filters d-flex gap-2 align-items-center flex-wrap">
        @include('partials.search-input', ['placeholder' => 'Search employee...'])
        <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
        <input type="hidden" name="sort_order" value="{{ request('sort_order') }}">
        @include('partials.list-toolbar')
    </form>
    <a href="{{ route('employee-leaves.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Leave Request</a>
</div>

<div class="page-card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Employee</th>
                    <th>Leave Type</th>
                    @include('partials.sortable-th', ['column' => 'start_date', 'label' => 'Start Date'])
                    @include('partials.sortable-th', ['column' => 'end_date', 'label' => 'End Date'])
                    @include('partials.sortable-th', ['column' => 'days', 'label' => 'Days'])
                    @include('partials.sortable-th', ['column' => 'status', 'label' => 'Status'])
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($employeeLeaves as $leave)
                <tr>
                    <td>{{ optional($leave->employee)->full_name ?? '—' }}</td>
                    <td>{{ optional($leave->leaveType)->name ?? '—' }}</td>
                    <td>{{ optional($leave->start_date)->format('M d, Y') ?? '—' }}</td>
                    <td>{{ optional($leave->end_date)->format('M d, Y') ?? '—' }}</td>
                    <td>{{ $leave->days ?? '—' }}</td>
                    <td>@php $s = strtolower($leave->status ?? 'pending'); @endphp<span class="badge bg-{{ $s === 'approved' ? 'success' : ($s === 'rejected' ? 'danger' : 'info') }}">{{ ucfirst($leave->status ?? 'pending') }}</span></td>
                    <td class="text-end">
                        @if(strtolower($leave->status ?? '') === 'pending')
                        <form action="{{ route('employee-leaves.approve', $leave) }}" method="POST" class="d-inline" data-confirm="Approve this leave request?" data-confirm-type="approve">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-success btn-action" title="Approve"><i class="bi bi-check-lg"></i></button>
                        </form>
                        <form action="{{ route('employee-leaves.reject', $leave) }}" method="POST" class="d-inline" data-confirm="Reject this leave request?" data-confirm-type="reject">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-danger btn-action" title="Reject"><i class="bi bi-x-lg"></i></button>
                        </form>
                        @endif
                        <a href="{{ route('employee-leaves.show', $leave) }}" class="btn btn-sm btn-outline-primary btn-action"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('employee-leaves.edit', $leave) }}" class="btn btn-sm btn-outline-secondary btn-action"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('employee-leaves.destroy', $leave) }}" method="POST" class="d-inline" data-confirm="Delete this leave request?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger btn-action"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">No leave requests found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@include('partials.pagination', ['paginator' => $employeeLeaves])
@endsection
