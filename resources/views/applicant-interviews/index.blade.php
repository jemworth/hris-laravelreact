@extends('layouts.app')
@section('title', 'Interviews')
@section('page-title', 'Interviews - ' . $applicant->full_name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('job-postings.index') }}">Job Postings</a></li>
            @if($applicant->jobPosting)
                <li class="breadcrumb-item"><a href="{{ route('job-postings.show', $applicant->jobPosting) }}">{{ $applicant->jobPosting->title }}</a></li>
            @endif
            <li class="breadcrumb-item"><a href="{{ route('applicants.show', $applicant) }}">{{ $applicant->full_name }}</a></li>
            <li class="breadcrumb-item active">Interviews</li>
        </ol>
    </nav>
    <a href="{{ route('applicants.interviews.create', $applicant) }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Schedule Interview</a>
</div>

<div class="page-card">
    <div class="card-header">Interview Schedule</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Scheduled At</th>
                        <th>Interviewer</th>
                        <th>Status</th>
                        <th>Notes</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($interviews as $i)
                    <tr>
                        <td>{{ optional($i->scheduled_at)->format('M d, Y H:i') }}</td>
                        <td>{{ optional($i->interviewer)->name ?? '—' }}</td>
                        <td><span class="badge bg-{{ $i->status === 'completed' ? 'success' : ($i->status === 'cancelled' ? 'secondary' : 'primary') }}">{{ ucfirst($i->status) }}</span></td>
                        <td>{{ Str::limit($i->notes, 50) ?? '—' }}</td>
                        <td class="text-end">
                            <a href="{{ route('applicants.interviews.edit', [$applicant, $i]) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('applicants.interviews.destroy', [$applicant, $i]) }}" method="POST" class="d-inline" data-confirm="Delete this interview?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">No interviews scheduled. <a href="{{ route('applicants.interviews.create', $applicant) }}">Schedule one</a>.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
