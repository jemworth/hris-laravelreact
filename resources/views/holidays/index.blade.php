@extends('layouts.app')
@section('title', 'Holidays')
@section('page-title', 'Holidays')

@section('content')
<div class="page-toolbar">
    <form action="{{ route('holidays.index') }}" method="GET" class="toolbar-filters d-flex gap-2 align-items-center flex-wrap">
        @include('partials.search-input')
        <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
        <input type="hidden" name="sort_order" value="{{ request('sort_order') }}">
        @include('partials.list-toolbar')
    </form>
    <a href="{{ route('holidays.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Holiday</a>
</div>

<div class="page-card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    @include('partials.sortable-th', ['column' => 'name', 'label' => 'Name'])
                    @include('partials.sortable-th', ['column' => 'date', 'label' => 'Date'])
                    @include('partials.sortable-th', ['column' => 'type', 'label' => 'Type'])
                    <th>Rate</th>
                    <th>Recurring</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($holidays as $holiday)
                <tr>
                    <td>{{ $holiday->name }}</td>
                    <td>{{ optional($holiday->date)->format('M d, Y') ?? '—' }}</td>
                    <td>{{ $holiday->type ?? '—' }}</td>
                    <td>{{ $holiday->rate ? number_format($holiday->rate, 2) . 'x' : '—' }}</td>
                    <td><span class="badge bg-{{ $holiday->is_recurring ? 'success' : 'secondary' }}">{{ $holiday->is_recurring ? 'Yes' : 'No' }}</span></td>
                    <td class="text-end">
                        <a href="{{ route('holidays.edit', $holiday) }}" class="btn btn-sm btn-outline-secondary btn-action"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('holidays.destroy', $holiday) }}" method="POST" class="d-inline" data-confirm="Delete this holiday?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger btn-action"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">No holidays found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@include('partials.pagination', ['paginator' => $holidays])
@endsection
