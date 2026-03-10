@extends('layouts.app')
@section('title', 'Hire Applicant')
@section('page-title', 'Hire Applicant')

@section('content')
<div class="mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            @if($applicant->jobPosting)
                <li class="breadcrumb-item"><a href="{{ route('job-postings.index') }}">Job Postings</a></li>
                <li class="breadcrumb-item"><a href="{{ route('job-postings.show', $applicant->jobPosting) }}">{{ $applicant->jobPosting->title }}</a></li>
            @else
                <li class="breadcrumb-item"><a href="{{ route('job-postings.index') }}">Job Postings</a></li>
            @endif
            <li class="breadcrumb-item"><a href="{{ route('applicants.show', $applicant) }}">{{ $applicant->full_name }}</a></li>
            <li class="breadcrumb-item active">Hire</li>
        </ol>
    </nav>
</div>

<div class="page-card">
    <div class="card-header">Hire {{ $applicant->full_name }}</div>
    <div class="card-body">
        <p class="text-muted">This will create an employee record and onboarding tasks from templates.</p>
        <form action="{{ route('applicants.hire', $applicant) }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="position_id" class="form-label">Position <span class="text-danger">*</span></label>
                    <select name="position_id" id="position_id" class="form-select @error('position_id') is-invalid @enderror" required>
                        <option value="">Select position</option>
                        @foreach($positions as $pos)
                            <option value="{{ $pos->id }}" {{ old('position_id', optional($applicant->jobPosting)->position_id) == $pos->id ? 'selected' : '' }}>{{ $pos->name }}</option>
                        @endforeach
                    </select>
                    @error('position_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="department_id" class="form-label">Department</label>
                    <select name="department_id" id="department_id" class="form-select @error('department_id') is-invalid @enderror">
                        <option value="">Select department</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ old('department_id', optional($applicant->jobPosting)->department_id) == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                        @endforeach
                    </select>
                    @error('department_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="monthly_salary" class="form-label">Monthly Salary <span class="text-danger">*</span></label>
                    <input type="number" name="monthly_salary" id="monthly_salary" class="form-control @error('monthly_salary') is-invalid @enderror" value="{{ old('monthly_salary', optional($applicant->jobPosting)->salary_min) }}" step="0.01" min="0" required>
                    @error('monthly_salary')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="date_hired" class="form-label">Date Hired <span class="text-danger">*</span></label>
                    <input type="date" name="date_hired" id="date_hired" class="form-control @error('date_hired') is-invalid @enderror" value="{{ old('date_hired', now()->format('Y-m-d')) }}" required>
                    @error('date_hired')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="mb-3">
                <label for="employment_type" class="form-label">Employment Type</label>
                <select name="employment_type" id="employment_type" class="form-select @error('employment_type') is-invalid @enderror">
                    <option value="Regular" {{ old('employment_type', optional($applicant->jobPosting)->employment_type) == 'Regular' ? 'selected' : '' }}>Regular</option>
                    <option value="Contractual" {{ old('employment_type') == 'Contractual' ? 'selected' : '' }}>Contractual</option>
                    <option value="Probationary" {{ old('employment_type') == 'Probationary' ? 'selected' : '' }}>Probationary</option>
                </select>
                @error('employment_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Hire & Create Employee</button>
                <a href="{{ route('applicants.show', $applicant) }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
