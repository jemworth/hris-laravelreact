@extends('layouts.app')
@section('title', 'Create Offer Letter')
@section('page-title', 'Create Offer Letter')

@section('content')
<div class="mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('applicants.show', $applicant) }}">{{ $applicant->full_name }}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('applicants.offer-letters.index', $applicant) }}">Offer Letters</a></li>
            <li class="breadcrumb-item active">Create</li>
        </ol>
    </nav>
</div>

<div class="page-card">
    <div class="card-header">Create Offer Letter</div>
    <div class="card-body">
        <form action="{{ route('applicants.offer-letters.store', $applicant) }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="position_id" class="form-label">Position <span class="text-danger">*</span></label>
                <select name="position_id" id="position_id" class="form-select @error('position_id') is-invalid @enderror" required>
                    <option value="">Select position</option>
                    @foreach($positions as $pos)
                        <option value="{{ $pos->id }}" {{ old('position_id', optional($jobPosting)->position_id) == $pos->id ? 'selected' : '' }}>{{ $pos->name }}</option>
                    @endforeach
                </select>
                @error('position_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="salary" class="form-label">Salary <span class="text-danger">*</span></label>
                <input type="number" name="salary" id="salary" class="form-control @error('salary') is-invalid @enderror" value="{{ old('salary', optional($jobPosting)->salary_min) }}" step="0.01" min="0" required>
                @error('salary')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="start_date" class="form-label">Start Date <span class="text-danger">*</span></label>
                <input type="date" name="start_date" id="start_date" class="form-control @error('start_date') is-invalid @enderror" value="{{ old('start_date') }}" required>
                @error('start_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="notes" class="form-label">Notes</label>
                <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" rows="3">{{ old('notes') }}</textarea>
                @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Create</button>
                <a href="{{ route('applicants.offer-letters.index', $applicant) }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
