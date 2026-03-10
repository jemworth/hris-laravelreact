@extends('layouts.app')
@section('title', 'Performance Reviews')
@section('page-title', 'Performance Reviews')

@section('content')
<div class="page-toolbar">
    <form action="{{ route('performance-reviews.index') }}" method="GET" class="toolbar-filters d-flex gap-2 align-items-center flex-wrap">
        @include('partials.search-input')
        <select name="employee_id" class="form-select" style="max-width: 200px;">
            <option value="">All Employees</option>
            @foreach(\App\Models\Employee::orderBy('last_name')->get() as $emp)
                <option value="{{ $emp->id }}" {{ request('employee_id') == $emp->id ? 'selected' : '' }}>{{ $emp->full_name }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-outline-secondary"><i class="bi bi-filter"></i></button>
        <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
        <input type="hidden" name="sort_order" value="{{ request('sort_order') }}">
        @include('partials.list-toolbar')
    </form>
    <a href="{{ route('performance-reviews.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Review</a>
</div>

<div class="page-card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Employee</th>
                    <th>Review Period</th>
                    @include('partials.sortable-th', ['column' => 'review_date', 'label' => 'Review Date'])
                    <th>Rating</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($performanceReviews as $review)
                <tr>
                    <td>{{ optional($review->employee)->full_name ?? '—' }}</td>
                    <td>{{ $review->review_period ?? '—' }}</td>
                    <td>{{ optional($review->review_date)->format('M d, Y') ?? '—' }}</td>
                    <td>{{ $review->overall_rating ? number_format($review->overall_rating, 1) . '/5' : '—' }}</td>
                    <td><span class="badge bg-{{ $review->status === 'Completed' ? 'success' : 'secondary' }}">{{ $review->status ?? 'Draft' }}</span></td>
                    <td class="text-end">
                        <a href="{{ route('performance-reviews.show', $review) }}" class="btn btn-sm btn-outline-primary btn-action"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('performance-reviews.edit', $review) }}" class="btn btn-sm btn-outline-secondary btn-action"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('performance-reviews.destroy', $review) }}" method="POST" class="d-inline" data-confirm="Delete this review?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger btn-action"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">No performance reviews found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@include('partials.pagination', ['paginator' => $performanceReviews])
@endsection
