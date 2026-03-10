@extends('layouts.app')
@section('title', 'Announcements')
@section('page-title', 'Announcements')

@section('content')
<div class="page-toolbar">
    <form action="{{ route('announcements.index') }}" method="GET" class="toolbar-filters d-flex gap-2 align-items-center flex-wrap">
        @include('partials.search-input')
        <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
        <input type="hidden" name="sort_order" value="{{ request('sort_order') }}">
        @include('partials.list-toolbar')
    </form>
    <a href="{{ route('announcements.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Announcement</a>
</div>

<div class="page-card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    @include('partials.sortable-th', ['column' => 'title', 'label' => 'Title'])
                    <th>Priority</th>
                    @include('partials.sortable-th', ['column' => 'publish_date', 'label' => 'Publish Date'])
                    @include('partials.sortable-th', ['column' => 'expiry_date', 'label' => 'Expiry Date'])
                    <th>Published</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($announcements as $announcement)
                <tr>
                    <td>{{ $announcement->title }}</td>
                    <td><span class="badge bg-{{ $announcement->priority === 'urgent' ? 'danger' : ($announcement->priority === 'high' ? 'warning' : 'secondary') }}">{{ ucfirst($announcement->priority ?? 'normal') }}</span></td>
                    <td>{{ optional($announcement->publish_date)->format('M d, Y') ?? '—' }}</td>
                    <td>{{ optional($announcement->expiry_date)->format('M d, Y') ?? '—' }}</td>
                    <td><span class="badge bg-{{ $announcement->is_published ? 'success' : 'secondary' }}">{{ $announcement->is_published ? 'Yes' : 'No' }}</span></td>
                    <td class="text-end">
                        <a href="{{ route('announcements.edit', $announcement) }}" class="btn btn-sm btn-outline-secondary btn-action"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('announcements.destroy', $announcement) }}" method="POST" class="d-inline" data-confirm="Delete this announcement?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger btn-action"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">No announcements found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@include('partials.pagination', ['paginator' => $announcements])
@endsection
