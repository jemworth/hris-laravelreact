@extends('layouts.app')
@section('title', 'Applicant Details')
@section('page-title', 'Applicant Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            @if($applicant->jobPosting)
                <li class="breadcrumb-item"><a href="{{ route('job-postings.index') }}">Job Postings</a></li>
                <li class="breadcrumb-item"><a href="{{ route('job-postings.show', $applicant->jobPosting) }}">{{ $applicant->jobPosting->title }}</a></li>
            @else
                <li class="breadcrumb-item"><a href="{{ route('job-postings.index') }}">Job Postings</a></li>
            @endif
            <li class="breadcrumb-item active">{{ $applicant->full_name }}</li>
        </ol>
    </nav>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('applicants.interviews.index', $applicant) }}" class="btn btn-outline-info btn-sm"><i class="bi bi-calendar-event me-1"></i>Interview Schedule</a>
        <a href="{{ route('applicants.offer-letters.index', $applicant) }}" class="btn btn-outline-success btn-sm"><i class="bi bi-file-earmark-text me-1"></i>Offer Letter</a>
        @if($applicant->status !== 'Hired')
            <a href="{{ route('applicants.hire-form', $applicant) }}" class="btn btn-primary btn-sm"><i class="bi bi-person-plus me-1"></i>Hire</a>
        @endif
        <a href="{{ route('applicants.edit', $applicant) }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil me-1"></i>Edit</a>
        <a href="{{ $applicant->jobPosting ? route('job-postings.show', $applicant->jobPosting) : route('job-postings.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
    </div>
</div>

<div class="detail-card card">
    <div class="card-header">Applicant Information</div>
    <div class="card-body">
        <div class="detail-row">
            <span class="detail-label">Full Name</span>
            <span class="detail-value">{{ $applicant->full_name }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Email</span>
            <span class="detail-value">{{ $applicant->email }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Phone</span>
            <span class="detail-value">{{ $applicant->phone ?? '—' }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Address</span>
            <span class="detail-value">{{ $applicant->address ?? '—' }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Job Posting</span>
            <span class="detail-value">
                @if($applicant->jobPosting)
                    <a href="{{ route('job-postings.show', $applicant->jobPosting) }}">{{ $applicant->jobPosting->title }}</a>
                @else
                    —
                @endif
            </span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Applied At</span>
            <span class="detail-value">{{ optional($applicant->applied_at)->format('M d, Y') ?? '—' }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Status</span>
            <span class="detail-value"><span class="badge bg-secondary">{{ ucfirst($applicant->status ?? 'new') }}</span></span>
        </div>
        @if($applicant->notes)
        <div class="detail-row">
            <span class="detail-label">Notes</span>
            <span class="detail-value">{!! nl2br(e($applicant->notes)) !!}</span>
        </div>
        @endif
    </div>
    <div class="card-footer bg-white border-top">
        <div class="detail-actions">
            <a href="{{ route('applicants.edit', $applicant) }}" class="btn btn-primary">Edit</a>
            <form action="{{ route('applicants.destroy', $applicant) }}" method="POST" class="d-inline" data-confirm="Delete this applicant?">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger">Delete</button>
            </form>
        </div>
    </div>
</div>
@endsection
