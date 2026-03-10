@extends('layouts.app')
@section('title', 'Edit Payroll Period')
@section('page-title', 'Edit Payroll Period')

@section('content')
<div class="form-card card">
    <div class="card-body">
        <form action="{{ route('payroll-periods.update', $payrollPeriod) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $payrollPeriod->name) }}" placeholder="e.g. January 2025" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="period_start" class="form-label">Period Start <span class="text-danger">*</span></label>
                    <input type="date" name="period_start" id="period_start" class="form-control @error('period_start') is-invalid @enderror" value="{{ old('period_start', optional($payrollPeriod->period_start)->format('Y-m-d')) }}" required>
                    @error('period_start')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label for="period_end" class="form-label">Period End <span class="text-danger">*</span></label>
                    <input type="date" name="period_end" id="period_end" class="form-control @error('period_end') is-invalid @enderror" value="{{ old('period_end', optional($payrollPeriod->period_end)->format('Y-m-d')) }}" required>
                    @error('period_end')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="mb-3 mt-3">
                <label for="pay_date" class="form-label">Pay Date <span class="text-danger">*</span></label>
                <input type="date" name="pay_date" id="pay_date" class="form-control @error('pay_date') is-invalid @enderror" value="{{ old('pay_date', optional($payrollPeriod->pay_date)->format('Y-m-d')) }}" required>
                @error('pay_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-select @error('status') is-invalid @enderror">
                    <option value="draft" {{ old('status', $payrollPeriod->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="processing" {{ old('status', $payrollPeriod->status) == 'processing' ? 'selected' : '' }}>Processing</option>
                    <option value="processed" {{ old('status', $payrollPeriod->status) == 'processed' ? 'selected' : '' }}>Processed</option>
                    <option value="closed" {{ old('status', $payrollPeriod->status) == 'closed' ? 'selected' : '' }}>Closed</option>
                </select>
                @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="remarks" class="form-label">Remarks</label>
                <textarea name="remarks" id="remarks" class="form-control @error('remarks') is-invalid @enderror" rows="2">{{ old('remarks', $payrollPeriod->remarks) }}</textarea>
                @error('remarks')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div>
                <button type="submit" class="btn btn-primary">Update Payroll Period</button>
                <a href="{{ route('payroll-periods.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
