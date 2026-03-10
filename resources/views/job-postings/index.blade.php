@extends('layouts.app')
@section('title', 'Job Postings')
@section('page-title', 'Job Postings')

@section('content')
<div class="page-toolbar">
    <form action="{{ route('job-postings.index') }}" method="GET" class="toolbar-filters d-flex gap-2 align-items-center flex-wrap">
        @include('partials.search-input')
        <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
        <input type="hidden" name="sort_order" value="{{ request('sort_order') }}">
        @include('partials.list-toolbar')
    </form>
    <a href="{{ route('job-postings.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Job Posting</a>
</div>

<div class="page-card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    @include('partials.sortable-th', ['column' => 'title', 'label' => 'Title'])
                    <th>Department</th>
                    <th>Position</th>
                    @include('partials.sortable-th', ['column' => 'posted_at', 'label' => 'Posted'])
                    @include('partials.sortable-th', ['column' => 'status', 'label' => 'Status'])
                    <th>Openings</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jobPostings as $posting)
                <tr>
                    <td>{{ $posting->title }}</td>
                    <td>{{ optional($posting->department)->name ?? '—' }}</td>
                    <td>{{ optional($posting->position)->name ?? '—' }}</td>
                    <td>{{ optional($posting->posted_at)->format('M d, Y') ?? '—' }}</td>
                    <td><span class="badge bg-{{ $posting->status === 'open' ? 'success' : 'secondary' }}">{{ ucfirst($posting->status ?? 'open') }}</span></td>
                    <td>{{ $posting->openings ?? '—' }}</td>
                    <td class="text-end">
                        <a href="{{ route('job-postings.show', $posting) }}" class="btn btn-sm btn-outline-primary btn-action"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('applicants.create', ['job_posting_id' => $posting->id]) }}" class="btn btn-sm btn-outline-info btn-action" title="Add Applicant"><i class="bi bi-person-plus"></i></a>
                        <a href="{{ route('job-postings.edit', $posting) }}" class="btn btn-sm btn-outline-secondary btn-action"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('job-postings.destroy', $posting) }}" method="POST" class="d-inline" data-confirm="Delete this job posting?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger btn-action"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">No job postings found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@include('partials.pagination', ['paginator' => $jobPostings])
@endsection
