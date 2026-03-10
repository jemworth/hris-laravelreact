@extends('layouts.app')
@section('title', 'Journal Entries')
@section('page-title', 'Journal Entries')

@section('content')
<div class="page-toolbar">
    <form action="{{ route('journal-entries.index') }}" method="GET" class="toolbar-filters d-flex gap-2 align-items-center flex-wrap">
        @include('partials.search-input', ['placeholder' => 'Search reference/description...'])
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
                    @include('partials.sortable-th', ['column' => 'reference', 'label' => 'Reference'])
                    @include('partials.sortable-th', ['column' => 'description', 'label' => 'Description'])
                    @include('partials.sortable-th', ['column' => 'status', 'label' => 'Status'])
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($journalEntries as $je)
                <tr>
                    <td>{{ optional($je->date)->format('M d, Y') ?? '—' }}</td>
                    <td>{{ $je->reference ?? '—' }}</td>
                    <td>{{ Str::limit($je->description ?? '—', 40) }}</td>
                    <td><span class="badge bg-{{ $je->status === 'posted' ? 'success' : 'secondary' }}">{{ ucfirst($je->status) }}</span></td>
                    <td class="text-end">
                        <a href="{{ route('journal-entries.show', $je) }}" class="btn btn-sm btn-outline-info btn-action"><i class="bi bi-eye"></i></a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">No journal entries. Payroll generation creates entries automatically.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@include('partials.pagination', ['paginator' => $journalEntries])
@endsection
