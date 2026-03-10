@extends('layouts.app')
@section('title', 'Trainings')
@section('page-title', 'Trainings')

@section('content')
<div class="page-toolbar">
    <form action="{{ route('trainings.index') }}" method="GET" class="toolbar-filters d-flex gap-2 align-items-center flex-wrap">
        @include('partials.search-input')
        <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
        <input type="hidden" name="sort_order" value="{{ request('sort_order') }}">
        @include('partials.list-toolbar')
    </form>
    <a href="{{ route('trainings.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Training</a>
</div>

<div class="page-card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    @include('partials.sortable-th', ['column' => 'title', 'label' => 'Title'])
                    @include('partials.sortable-th', ['column' => 'provider', 'label' => 'Provider'])
                    @include('partials.sortable-th', ['column' => 'type', 'label' => 'Type'])
                    @include('partials.sortable-th', ['column' => 'start_date', 'label' => 'Start Date'])
                    @include('partials.sortable-th', ['column' => 'end_date', 'label' => 'End Date'])
                    @include('partials.sortable-th', ['column' => 'status', 'label' => 'Status'])
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($trainings as $training)
                <tr>
                    <td>{{ $training->title }}</td>
                    <td>{{ $training->provider ?? '—' }}</td>
                    <td>{{ $training->type ?? '—' }}</td>
                    <td>{{ optional($training->start_date)->format('M d, Y') ?? '—' }}</td>
                    <td>{{ optional($training->end_date)->format('M d, Y') ?? '—' }}</td>
                    <td><span class="badge bg-{{ $training->status === 'completed' ? 'success' : ($training->status === 'cancelled' ? 'secondary' : 'primary') }}">{{ ucfirst($training->status) }}</span></td>
                    <td class="text-end">
                        <a href="{{ route('trainings.show', $training) }}" class="btn btn-sm btn-outline-info btn-action"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('trainings.edit', $training) }}" class="btn btn-sm btn-outline-secondary btn-action"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('trainings.destroy', $training) }}" method="POST" class="d-inline" data-confirm="Delete this training?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger btn-action"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">No trainings found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@include('partials.pagination', ['paginator' => $trainings])
@endsection
