@extends('layouts.app')
@section('title', 'Shifts')
@section('page-title', 'Shifts')

@section('content')
<div class="page-toolbar">
    <form action="{{ route('shifts.index') }}" method="GET" class="toolbar-filters d-flex gap-2 align-items-center flex-wrap">
        @include('partials.search-input')
        <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
        <input type="hidden" name="sort_order" value="{{ request('sort_order') }}">
        @include('partials.list-toolbar')
    </form>
    <a href="{{ route('shifts.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Shift</a>
</div>

<div class="page-card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    @include('partials.sortable-th', ['column' => 'name', 'label' => 'Name'])
                    @include('partials.sortable-th', ['column' => 'start_time', 'label' => 'Start Time'])
                    @include('partials.sortable-th', ['column' => 'end_time', 'label' => 'End Time'])
                    <th>Break (min)</th>
                    <th>Night Shift</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($shifts as $shift)
                <tr>
                    <td>{{ $shift->name }}</td>
                    <td>{{ \Carbon\Carbon::parse($shift->start_time)->format('g:i A') }}</td>
                    <td>{{ \Carbon\Carbon::parse($shift->end_time)->format('g:i A') }}</td>
                    <td>{{ $shift->break_minutes ?? 0 }}</td>
                    <td><span class="badge bg-{{ $shift->is_night_shift ? 'info' : 'secondary' }}">{{ $shift->is_night_shift ? 'Yes' : 'No' }}</span></td>
                    <td class="text-end">
                        <a href="{{ route('shifts.edit', $shift) }}" class="btn btn-sm btn-outline-secondary btn-action"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('shifts.destroy', $shift) }}" method="POST" class="d-inline" data-confirm="Delete this shift?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger btn-action"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">No shifts found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@include('partials.pagination', ['paginator' => $shifts])
@endsection
