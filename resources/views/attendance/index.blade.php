@extends('layouts.app')
@section('title', 'Attendance')
@section('page-title', 'Attendance')

@section('content')
<div class="page-toolbar">
    <form action="{{ route('attendance.index') }}" method="GET" class="toolbar-filters d-flex gap-2 flex-wrap align-items-center">
        @include('partials.search-input', ['placeholder' => 'Search employee...'])
        <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control input-w-150" placeholder="From">
        <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control input-w-150" placeholder="To">
        <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
        <input type="hidden" name="sort_order" value="{{ request('sort_order') }}">
        @include('partials.list-toolbar')
    </form>
    <a href="{{ route('attendance.monthly') }}" class="btn btn-outline-primary"><i class="bi bi-calendar3 me-1"></i>Monthly View</a>
    <a href="{{ route('attendance.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Attendance</a>
</div>

<div class="page-card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Employee</th>
                    @include('partials.sortable-th', ['column' => 'date', 'label' => 'Date'])
                    @include('partials.sortable-th', ['column' => 'time_in', 'label' => 'Time In'])
                    @include('partials.sortable-th', ['column' => 'time_out', 'label' => 'Time Out'])
                    <th>Total Hours</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendance as $record)
                <tr>
                    <td>{{ optional($record->employee)->full_name ?? '—' }}</td>
                    <td>{{ optional($record->date)->format('M d, Y') ?? '—' }}</td>
                    <td>{{ $record->time_in ?? '—' }}</td>
                    <td>{{ $record->time_out ?? '—' }}</td>
                    <td>{{ $record->total_hours ?? '—' }}</td>
                    <td>{{ $record->status ?? '—' }}</td>
                    <td class="text-end">
                        <a href="{{ route('attendance.edit', $record) }}" class="btn btn-sm btn-outline-primary btn-action"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('attendance.destroy', $record) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this attendance record?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger btn-action"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">No attendance records found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@include('partials.pagination', ['paginator' => $attendance])
@endsection
