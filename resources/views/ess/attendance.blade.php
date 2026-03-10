@extends('layouts.ess')
@section('title', 'My Attendance')
@section('page-title', 'My Attendance')

@section('content')
<div class="page-toolbar">
    <form action="{{ route('ess.attendance') }}" method="GET" class="toolbar-filters d-flex gap-2 flex-wrap align-items-center">
        @include('partials.search-input', ['placeholder' => 'Search date/time...'])
        <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control input-w-150" placeholder="From">
        <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control input-w-150" placeholder="To">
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
                    @include('partials.sortable-th', ['column' => 'date', 'label' => 'Date'])
                    @include('partials.sortable-th', ['column' => 'time_in', 'label' => 'Time In'])
                    @include('partials.sortable-th', ['column' => 'time_out', 'label' => 'Time Out'])
                    @include('partials.sortable-th', ['column' => 'total_hours', 'label' => 'Total Hours'])
                    <th>Method</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendance as $record)
                <tr>
                    <td>{{ optional($record->date)->format('M d, Y') ?? '—' }}</td>
                    <td>{{ $record->time_in ?? '—' }}</td>
                    <td>{{ $record->time_out ?? '—' }}</td>
                    <td>{{ $record->total_hours ?? '—' }}</td>
                    <td>{{ $record->clock_method ?? '—' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">No attendance records found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@include('partials.pagination', ['paginator' => $attendance])
@endsection
