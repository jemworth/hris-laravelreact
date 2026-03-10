@extends('layouts.app')
@section('title', 'Job Posting Details')
@section('page-title', 'Job Posting Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('job-postings.index') }}">Job Postings</a></li>
            <li class="breadcrumb-item active">{{ $jobPosting->title }}</li>
        </ol>
    </nav>
    <div class="d-flex gap-2">
        <a href="{{ route('applicants.create', ['job_posting_id' => $jobPosting->id]) }}" class="btn btn-primary btn-sm"><i class="bi bi-person-plus me-1"></i>Add Applicant</a>
        <a href="{{ route('job-postings.edit', $jobPosting) }}" class="btn btn-outline-secondary btn-sm">Edit</a>
        <a href="{{ route('job-postings.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
    </div>
</div>

<div class="detail-card card mb-4">
    <div class="card-header">{{ $jobPosting->title }}</div>
    <div class="card-body">
        <div class="detail-row">
            <span class="detail-label">Department</span>
            <span class="detail-value">{{ optional($jobPosting->department)->name ?? '—' }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Position</span>
            <span class="detail-value">{{ optional($jobPosting->position)->name ?? '—' }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Status</span>
            <span class="detail-value"><span class="badge bg-{{ $jobPosting->status === 'open' ? 'success' : 'secondary' }}">{{ ucfirst($jobPosting->status ?? 'open') }}</span></span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Salary Range</span>
            <span class="detail-value">
                @if($jobPosting->salary_min || $jobPosting->salary_max)
                    ₱{{ number_format($jobPosting->salary_min ?? 0, 0) }} - ₱{{ number_format($jobPosting->salary_max ?? 0, 0) }}
                @else
                    —
                @endif
            </span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Posted</span>
            <span class="detail-value">{{ optional($jobPosting->posted_at)->format('M d, Y') ?? '—' }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Closing Date</span>
            <span class="detail-value">{{ optional($jobPosting->closing_date)->format('M d, Y') ?? '—' }}</span>
        </div>
        @if($jobPosting->description)
        <div class="detail-row">
            <span class="detail-label">Description</span>
            <span class="detail-value">{!! nl2br(e($jobPosting->description)) !!}</span>
        </div>
        @endif
        @if($jobPosting->requirements)
        <div class="detail-row">
            <span class="detail-label">Requirements</span>
            <span class="detail-value">{!! nl2br(e($jobPosting->requirements)) !!}</span>
        </div>
        @endif
    </div>
</div>

<div class="page-card">
    <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0">Applicants ({{ $jobPosting->applicants->count() }})</h6>
        <a href="{{ route('applicants.create', ['job_posting_id' => $jobPosting->id]) }}" class="btn btn-sm btn-primary"><i class="bi bi-person-plus me-1"></i>Add Applicant</a>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Applied</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jobPosting->applicants as $applicant)
                <tr>
                    <td>{{ $applicant->full_name }}</td>
                    <td>{{ $applicant->email }}</td>
                    <td>{{ $applicant->phone ?? '—' }}</td>
                    <td>{{ optional($applicant->applied_at)->format('M d, Y') ?? '—' }}</td>
                    <td><span class="badge bg-secondary">{{ ucfirst($applicant->status ?? 'new') }}</span></td>
                    <td class="text-end">
                        <a href="{{ route('applicants.show', $applicant) }}" class="btn btn-sm btn-outline-primary btn-action"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('applicants.edit', $applicant) }}" class="btn btn-sm btn-outline-secondary btn-action"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('applicants.destroy', $applicant) }}" method="POST" class="d-inline" data-confirm="Delete this applicant?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger btn-action"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">No applicants yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
