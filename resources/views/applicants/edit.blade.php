@extends('layouts.app')
@section('title', 'Edit Applicant')
@section('page-title', 'Edit Applicant')

@section('content')
<div class="form-card card">
    <div class="card-body">
        <form action="{{ route('applicants.update', $applicant) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="job_posting_id" class="form-label">Job Posting</label>
                <select name="job_posting_id" id="job_posting_id" class="form-select @error('job_posting_id') is-invalid @enderror">
                    <option value="">— Select (optional) —</option>
                    @foreach($jobPostings as $jp)
                        <option value="{{ $jp->id }}" {{ old('job_posting_id', $applicant->job_posting_id) == $jp->id ? 'selected' : '' }}>{{ $jp->title }} ({{ optional($jp->department)->name ?? '—' }})</option>
                    @endforeach
                </select>
                @error('job_posting_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="first_name" class="form-label">First Name <span class="text-danger">*</span></label>
                    <input type="text" name="first_name" id="first_name" class="form-control @error('first_name') is-invalid @enderror" value="{{ old('first_name', $applicant->first_name) }}" required>
                    @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label for="last_name" class="form-label">Last Name <span class="text-danger">*</span></label>
                    <input type="text" name="last_name" id="last_name" class="form-control @error('last_name') is-invalid @enderror" value="{{ old('last_name', $applicant->last_name) }}" required>
                    @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label for="middle_name" class="form-label">Middle Name</label>
                    <input type="text" name="middle_name" id="middle_name" class="form-control @error('middle_name') is-invalid @enderror" value="{{ old('middle_name', $applicant->middle_name) }}">
                    @error('middle_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="mb-3 mt-3">
                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $applicant->email) }}" required>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="phone" class="form-label">Phone</label>
                <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $applicant->phone) }}">
                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="address" class="form-label">Address</label>
                <textarea name="address" id="address" class="form-control @error('address') is-invalid @enderror" rows="2">{{ old('address', $applicant->address) }}</textarea>
                @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="applied_at" class="form-label">Applied At</label>
                <input type="date" name="applied_at" id="applied_at" class="form-control @error('applied_at') is-invalid @enderror" value="{{ old('applied_at', optional($applicant->applied_at)->format('Y-m-d')) }}">
                @error('applied_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-select @error('status') is-invalid @enderror">
                    <option value="new" {{ old('status', $applicant->status) == 'new' ? 'selected' : '' }}>New</option>
                    <option value="screening" {{ old('status', $applicant->status) == 'screening' ? 'selected' : '' }}>Screening</option>
                    <option value="interviewed" {{ old('status', $applicant->status) == 'interviewed' ? 'selected' : '' }}>Interviewed</option>
                    <option value="offered" {{ old('status', $applicant->status) == 'offered' ? 'selected' : '' }}>Offered</option>
                    <option value="hired" {{ old('status', $applicant->status) == 'hired' ? 'selected' : '' }}>Hired</option>
                    <option value="rejected" {{ old('status', $applicant->status) == 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
                @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="notes" class="form-label">Notes</label>
                <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" rows="3">{{ old('notes', $applicant->notes) }}</textarea>
                @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div>
                <button type="submit" class="btn btn-primary">Update Applicant</button>
                <a href="{{ route('applicants.show', $applicant) }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
