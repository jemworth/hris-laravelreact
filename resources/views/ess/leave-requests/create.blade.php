@extends('layouts.ess')
@section('title', 'New Leave Request')
@section('page-title', 'New Leave Request')

@section('content')
<div class="form-card card">
    <div class="card-body">
        <form action="{{ route('ess.leave-requests.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="leave_type_id" class="form-label">Leave Type <span class="text-danger">*</span></label>
                <select name="leave_type_id" id="leave_type_id" class="form-select @error('leave_type_id') is-invalid @enderror" required>
                    <option value="">— Select Leave Type —</option>
                    @foreach($leaveTypes as $lt)
                        <option value="{{ $lt->id }}" {{ old('leave_type_id') == $lt->id ? 'selected' : '' }}>{{ $lt->name }}</option>
                    @endforeach
                </select>
                @error('leave_type_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="start_date" class="form-label">Start Date <span class="text-danger">*</span></label>
                    <input type="date" name="start_date" id="start_date" class="form-control @error('start_date') is-invalid @enderror" value="{{ old('start_date') }}" required>
                    @error('start_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label for="end_date" class="form-label">End Date <span class="text-danger">*</span></label>
                    <input type="date" name="end_date" id="end_date" class="form-control @error('end_date') is-invalid @enderror" value="{{ old('end_date') }}" required>
                    @error('end_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="mb-3 mt-3">
                <label for="days" class="form-label">Days</label>
                <input type="number" step="0.01" name="days" id="days" class="form-control @error('days') is-invalid @enderror" value="{{ old('days') }}" placeholder="Auto-calculated if blank">
                @error('days')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="reason" class="form-label">Reason</label>
                <textarea name="reason" id="reason" class="form-control @error('reason') is-invalid @enderror" rows="3">{{ old('reason') }}</textarea>
                @error('reason')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div>
                <button type="submit" class="btn btn-primary">Submit Leave Request</button>
                <a href="{{ route('ess.leave-requests.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
