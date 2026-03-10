@extends('layouts.app')
@section('title', 'Edit Leave Type')
@section('page-title', 'Edit Leave Type')

@section('content')
<div class="form-card card">
    <div class="card-body">
        <form action="{{ route('leave-types.update', $leaveType) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $leaveType->name) }}" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="code" class="form-label">Code</label>
                <input type="text" name="code" id="code" class="form-control @error('code') is-invalid @enderror" value="{{ old('code', $leaveType->code) }}">
                @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="default_days_per_year" class="form-label">Default Days Per Year</label>
                <input type="number" step="0.01" name="default_days_per_year" id="default_days_per_year" class="form-control @error('default_days_per_year') is-invalid @enderror" value="{{ old('default_days_per_year', $leaveType->default_days_per_year) }}">
                @error('default_days_per_year')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" rows="3">{{ old('description', $leaveType->description) }}</textarea>
                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" name="is_paid" id="is_paid" class="form-check-input" value="1" {{ old('is_paid', $leaveType->is_paid) ? 'checked' : '' }}>
                <label for="is_paid" class="form-check-label">Paid Leave</label>
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" name="requires_approval" id="requires_approval" class="form-check-input" value="1" {{ old('requires_approval', $leaveType->requires_approval) ? 'checked' : '' }}>
                <label for="requires_approval" class="form-check-label">Requires Approval</label>
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" name="is_active" id="is_active" class="form-check-input" value="1" {{ old('is_active', $leaveType->is_active) ? 'checked' : '' }}>
                <label for="is_active" class="form-check-label">Active</label>
            </div>
            <div>
                <button type="submit" class="btn btn-primary">Update Leave Type</button>
                <a href="{{ route('leave-types.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
