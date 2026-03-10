@extends('layouts.app')
@section('title', 'Deduction Types')
@section('page-title', 'Deduction Types')

@section('content')
<div class="page-toolbar">
    <form action="{{ route('deduction-types.index') }}" method="GET" class="toolbar-filters d-flex gap-2 align-items-center flex-wrap">
        @include('partials.search-input')
        <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
        <input type="hidden" name="sort_order" value="{{ request('sort_order') }}">
        @include('partials.list-toolbar')
    </form>
    <a href="{{ route('deduction-types.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Deduction Type</a>
</div>

<div class="page-card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    @include('partials.sortable-th', ['column' => 'code', 'label' => 'Code'])
                    @include('partials.sortable-th', ['column' => 'name', 'label' => 'Name'])
                    <th>Type</th>
                    @include('partials.sortable-th', ['column' => 'amount', 'label' => 'Amount'])
                    <th>Government</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($deductionTypes as $type)
                <tr>
                    <td>{{ $type->code ?? '—' }}</td>
                    <td>{{ $type->name }}</td>
                    <td>{{ $type->type ?? '—' }}</td>
                    <td>{{ $type->amount ? '₱' . number_format($type->amount, 2) : '—' }}</td>
                    <td><span class="badge bg-{{ $type->is_government ? 'info' : 'secondary' }}">{{ $type->is_government ? 'Yes' : 'No' }}</span></td>
                    <td><span class="badge bg-{{ $type->is_active ? 'success' : 'secondary' }}">{{ $type->is_active ? 'Active' : 'Inactive' }}</span></td>
                    <td class="text-end">
                        <a href="{{ route('deduction-types.edit', $type) }}" class="btn btn-sm btn-outline-secondary btn-action"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('deduction-types.destroy', $type) }}" method="POST" class="d-inline" data-confirm="Delete this deduction type?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger btn-action"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">No deduction types found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@include('partials.pagination', ['paginator' => $deductionTypes])
@endsection
