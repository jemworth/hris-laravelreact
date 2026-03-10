@extends('layouts.app')
@section('title', 'Add Job Posting')
@section('page-title', 'Add Job Posting')

@section('content')
<div class="form-card card">
    <div class="card-body">
        <form action="{{ route('job-postings.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" required>
                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="department_id" class="form-label">Department</label>
                    <select name="department_id" id="department_id" class="form-select @error('department_id') is-invalid @enderror">
                        <option value="">— Select —</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                        @endforeach
                    </select>
                    @error('department_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label for="position_id" class="form-label">Position</label>
                    <select name="position_id" id="position_id" class="form-select @error('position_id') is-invalid @enderror">
                        <option value="">— Select —</option>
                        @foreach($positions as $pos)
                            <option value="{{ $pos->id }}" {{ old('position_id') == $pos->id ? 'selected' : '' }}>{{ $pos->name }}</option>
                        @endforeach
                    </select>
                    @error('position_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="mb-3 mt-3">
                <label for="description" class="form-label">Description</label>
                <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" rows="5">{{ old('description') }}</textarea>
                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="requirements" class="form-label">Requirements</label>
                <textarea name="requirements" id="requirements" class="form-control @error('requirements') is-invalid @enderror" rows="4">{{ old('requirements') }}</textarea>
                @error('requirements')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="salary_min" class="form-label">Salary Min</label>
                    <input type="number" step="0.01" name="salary_min" id="salary_min" class="form-control @error('salary_min') is-invalid @enderror" value="{{ old('salary_min') }}">
                    @error('salary_min')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label for="salary_max" class="form-label">Salary Max</label>
                    <input type="number" step="0.01" name="salary_max" id="salary_max" class="form-control @error('salary_max') is-invalid @enderror" value="{{ old('salary_max') }}">
                    @error('salary_max')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label for="employment_type" class="form-label">Employment Type</label>
                    <input type="text" name="employment_type" id="employment_type" class="form-control @error('employment_type') is-invalid @enderror" value="{{ old('employment_type') }}" placeholder="e.g. Full-time">
                    @error('employment_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="row g-3 mt-1">
                <div class="col-md-4">
                    <label for="posted_at" class="form-label">Posted At</label>
                    <input type="date" name="posted_at" id="posted_at" class="form-control @error('posted_at') is-invalid @enderror" value="{{ old('posted_at', date('Y-m-d')) }}">
                    @error('posted_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label for="closing_date" class="form-label">Closing Date</label>
                    <input type="date" name="closing_date" id="closing_date" class="form-control @error('closing_date') is-invalid @enderror" value="{{ old('closing_date') }}">
                    @error('closing_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label for="openings" class="form-label">Openings</label>
                    <input type="number" name="openings" id="openings" class="form-control @error('openings') is-invalid @enderror" value="{{ old('openings', 1) }}">
                    @error('openings')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="mb-3 mt-3">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-select @error('status') is-invalid @enderror">
                    <option value="open" {{ old('status', 'open') == 'open' ? 'selected' : '' }}>Open</option>
                    <option value="closed" {{ old('status') == 'closed' ? 'selected' : '' }}>Closed</option>
                    <option value="filled" {{ old('status') == 'filled' ? 'selected' : '' }}>Filled</option>
                </select>
                @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div>
                <button type="submit" class="btn btn-primary">Save Job Posting</button>
                <a href="{{ route('job-postings.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
