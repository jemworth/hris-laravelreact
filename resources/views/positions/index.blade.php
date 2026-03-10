@extends('layouts.app')
@section('title', 'Positions')
@section('page-title', 'Positions')

@section('content')
<div class="page-toolbar">
    <form action="{{ route('positions.index') }}" method="GET" class="toolbar-filters d-flex gap-2 align-items-center flex-wrap">
        @include('partials.search-input')
        <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
        <input type="hidden" name="sort_order" value="{{ request('sort_order') }}">
        @include('partials.list-toolbar')
    </form>
    <a href="{{ route('positions.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Position</a>
</div>

<div class="page-card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    @include('partials.sortable-th', ['column' => 'code', 'label' => 'Code'])
                    @include('partials.sortable-th', ['column' => 'name', 'label' => 'Name'])
                    <th>Department</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($positions as $position)
                <tr>
                    <td>{{ $position->code ?? '—' }}</td>
                    <td>{{ $position->name }}</td>
                    <td>{{ optional($position->department)->name ?? '—' }}</td>
                    <td><span class="badge bg-{{ $position->is_active ? 'success' : 'secondary' }}">{{ $position->is_active ? 'Active' : 'Inactive' }}</span></td>
                    <td class="text-end">
                        <a href="{{ route('positions.edit', $position) }}" class="btn btn-sm btn-outline-secondary btn-action"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('positions.destroy', $position) }}" method="POST" class="d-inline" data-confirm="Delete this position?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger btn-action"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">No positions found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@include('partials.pagination', ['paginator' => $positions])
@endsection
