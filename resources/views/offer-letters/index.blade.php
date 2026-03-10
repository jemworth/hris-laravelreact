@extends('layouts.app')
@section('title', 'Offer Letters')
@section('page-title', 'Offer Letters - ' . $applicant->full_name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('job-postings.index') }}">Job Postings</a></li>
            @if($applicant->jobPosting)
                <li class="breadcrumb-item"><a href="{{ route('job-postings.show', $applicant->jobPosting) }}">{{ $applicant->jobPosting->title }}</a></li>
            @endif
            <li class="breadcrumb-item"><a href="{{ route('applicants.show', $applicant) }}">{{ $applicant->full_name }}</a></li>
            <li class="breadcrumb-item active">Offer Letters</li>
        </ol>
    </nav>
    <a href="{{ route('applicants.offer-letters.create', $applicant) }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Create Offer Letter</a>
</div>

<div class="page-card">
    <div class="card-header">Offer Letters</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Position</th>
                        <th>Salary</th>
                        <th>Start Date</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($offerLetters as $ol)
                    <tr>
                        <td>{{ optional($ol->position)->name ?? '—' }}</td>
                        <td>₱{{ number_format($ol->salary, 2) }}</td>
                        <td>{{ optional($ol->start_date)->format('M d, Y') }}</td>
                        <td><span class="badge bg-{{ $ol->status === 'sent' ? 'success' : ($ol->status === 'accepted' ? 'primary' : 'secondary') }}">{{ ucfirst($ol->status) }}</span></td>
                        <td class="text-end">
                            @if($ol->status === 'draft')
                                <form action="{{ route('applicants.offer-letters.mark-sent', [$applicant, $ol]) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-success">Mark Sent</button>
                                </form>
                            @endif
                            <a href="{{ route('applicants.offer-letters.edit', [$applicant, $ol]) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('applicants.offer-letters.destroy', [$applicant, $ol]) }}" method="POST" class="d-inline" data-confirm="Delete this offer letter?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">No offer letters. <a href="{{ route('applicants.offer-letters.create', $applicant) }}">Create one</a>.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
