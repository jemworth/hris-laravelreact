@extends('layouts.app')
@section('title', 'Assets')
@section('page-title', 'Assets')

@section('content')
<div class="page-toolbar">
    <form action="{{ route('assets.index') }}" method="GET" class="toolbar-filters d-flex gap-2 align-items-center flex-wrap">
        @include('partials.search-input')
        <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
        <input type="hidden" name="sort_order" value="{{ request('sort_order') }}">
        @include('partials.list-toolbar')
    </form>
    <a href="{{ route('assets.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Asset</a>
</div>

<div class="page-card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    @include('partials.sortable-th', ['column' => 'name', 'label' => 'Name'])
                    <th>Category</th>
                    @include('partials.sortable-th', ['column' => 'serial_number', 'label' => 'Serial Number'])
                    <th>Assigned To</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($assets as $asset)
                <tr>
                    <td>{{ $asset->name }}</td>
                    <td>{{ optional($asset->category)->name ?? '—' }}</td>
                    <td>{{ $asset->serial_number ?? '—' }}</td>
                    <td>{{ optional($asset->assignedEmployee)->full_name ?? '—' }}</td>
                    <td><span class="badge bg-{{ $asset->status === 'assigned' ? 'primary' : ($asset->status === 'maintenance' ? 'warning' : 'secondary') }}">{{ ucfirst($asset->status) }}</span></td>
                    <td class="text-end">
                        <a href="{{ route('assets.show', $asset) }}" class="btn btn-sm btn-outline-info btn-action"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('assets.edit', $asset) }}" class="btn btn-sm btn-outline-secondary btn-action"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('assets.destroy', $asset) }}" method="POST" class="d-inline" data-confirm="Delete this asset?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger btn-action"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">No assets found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@include('partials.pagination', ['paginator' => $assets])
@endsection
