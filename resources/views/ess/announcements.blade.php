@extends('layouts.ess')
@section('title', 'Announcements')
@section('page-title', 'Announcements')

@section('content')
<div class="page-toolbar">
    <form action="{{ route('ess.announcements') }}" method="GET" class="toolbar-filters d-flex gap-2 align-items-center flex-wrap">
        @include('partials.search-input')
        <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
        <input type="hidden" name="sort_order" value="{{ request('sort_order') }}">
        @include('partials.list-toolbar')
    </form>
</div>

<div class="page-card">
    <div class="list-group list-group-flush">
        @forelse($announcements as $announcement)
        <div class="list-group-item">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h6 class="mb-1">{{ $announcement->title }}</h6>
                    <p class="text-muted small mb-1">{{ optional($announcement->publish_date)->format('M d, Y') ?? '—' }}
                        @if($announcement->priority)
                            <span class="badge bg-{{ $announcement->priority === 'urgent' ? 'danger' : ($announcement->priority === 'high' ? 'warning' : 'secondary') }} ms-1">{{ ucfirst($announcement->priority) }}</span>
                        @endif
                    </p>
                    <p class="mb-0">{{ Str::limit(strip_tags($announcement->content), 200) }}</p>
                </div>
            </div>
        </div>
        @empty
        <div class="list-group-item text-center py-4 text-muted">No announcements.</div>
        @endforelse
    </div>
</div>

@include('partials.pagination', ['paginator' => $announcements])
@endsection
