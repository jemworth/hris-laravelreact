@extends('layouts.app')
@section('title', 'Edit PhilHealth Range')
@section('page-title', 'Edit PhilHealth Range')

@section('content')
<div class="form-card card">
    <div class="card-body">
        <form action="{{ route('philhealth-ranges.update', $philhealthRange) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="salary_min" class="form-label">Salary Min <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" name="salary_min" id="salary_min" class="form-control @error('salary_min') is-invalid @enderror" value="{{ old('salary_min', $philhealthRange->salary_min) }}" required>
                    @error('salary_min')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label for="salary_max" class="form-label">Salary Max <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" name="salary_max" id="salary_max" class="form-control @error('salary_max') is-invalid @enderror" value="{{ old('salary_max', $philhealthRange->salary_max) }}" required>
                    @error('salary_max')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label for="employee_contribution" class="form-label">Employee Contribution <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" name="employee_contribution" id="employee_contribution" class="form-control @error('employee_contribution') is-invalid @enderror" value="{{ old('employee_contribution', $philhealthRange->employee_contribution) }}" required>
                    @error('employee_contribution')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label for="employer_contribution" class="form-label">Employer Contribution <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" name="employer_contribution" id="employer_contribution" class="form-control @error('employer_contribution') is-invalid @enderror" value="{{ old('employer_contribution', $philhealthRange->employer_contribution) }}" required>
                    @error('employer_contribution')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label for="total_contribution" class="form-label">Total Contribution <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" name="total_contribution" id="total_contribution" class="form-control @error('total_contribution') is-invalid @enderror" value="{{ old('total_contribution', $philhealthRange->total_contribution) }}" required>
                    @error('total_contribution')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label for="sort_order" class="form-label">Sort Order</label>
                    <input type="number" name="sort_order" id="sort_order" class="form-control @error('sort_order') is-invalid @enderror" value="{{ old('sort_order', $philhealthRange->sort_order) }}">
                    @error('sort_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <div class="form-check">
                        <input type="checkbox" name="is_active" id="is_active" class="form-check-input" value="1" {{ old('is_active', $philhealthRange->is_active) ? 'checked' : '' }}>
                        <label for="is_active" class="form-check-label">Active</label>
                    </div>
                </div>
            </div>
            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Update Range</button>
                <a href="{{ route('philhealth-ranges.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
