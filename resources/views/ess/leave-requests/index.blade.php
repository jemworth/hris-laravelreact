@extends('layouts.ess')
@section('title', 'Leave Requests')
@section('page-title', 'Leave Requests')

@section('content')
<div class="page-toolbar d-flex justify-content-between align-items-center flex-wrap gap-2">
    <form action="{{ route('ess.leave-requests.index') }}" method="GET" class="toolbar-filters d-flex gap-2 align-items-center flex-wrap">
        @include('partials.search-input', ['placeholder' => 'Search by leave type...'])
        <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
        <input type="hidden" name="sort_order" value="{{ request('sort_order') }}">
        @include('partials.list-toolbar')
    </form>
    <a href="{{ route('ess.leave-requests.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>New Leave Request</a>
</div>

<div class="page-card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Leave Type</th>
                    @include('partials.sortable-th', ['column' => 'start_date', 'label' => 'Start Date'])
                    @include('partials.sortable-th', ['column' => 'end_date', 'label' => 'End Date'])
                    @include('partials.sortable-th', ['column' => 'days', 'label' => 'Days'])
                    @include('partials.sortable-th', ['column' => 'status', 'label' => 'Status'])
                </tr>
            </thead>
            <tbody>
                @forelse($leaveRequests as $leave)
                <tr>
                    <td>{{ optional($leave->leaveType)->name ?? '—' }}</td>
                    <td>{{ optional($leave->start_date)->format('M d, Y') ?? '—' }}</td>
                    <td>{{ optional($leave->end_date)->format('M d, Y') ?? '—' }}</td>
                    <td>{{ $leave->days ?? '—' }}</td>
                    <td>@php $s = strtolower($leave->status ?? 'pending'); @endphp<span class="badge bg-{{ $s === 'approved' ? 'success' : ($s === 'rejected' ? 'danger' : 'info') }}">{{ ucfirst($leave->status ?? 'pending') }}</span></td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">No leave requests found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@include('partials.pagination', ['paginator' => $leaveRequests])
@endsection
