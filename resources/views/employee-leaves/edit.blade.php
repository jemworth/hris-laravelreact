@extends('layouts.app')
@section('title', 'Edit Leave Request')
@section('page-title', 'Edit Leave Request')

@section('content')
<div class="form-card card">
    <div class="card-body">
        <form action="{{ route('employee-leaves.update', $employeeLeave) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="employee_id" class="form-label">Employee <span class="text-danger">*</span></label>
                <select name="employee_id" id="employee_id" class="form-select @error('employee_id') is-invalid @enderror" required>
                    <option value="">— Select Employee —</option>
                    @foreach($employees as $emp)
                        <option value="{{ $emp->id }}" {{ old('employee_id', $employeeLeave->employee_id) == $emp->id ? 'selected' : '' }}>{{ $emp->full_name }} ({{ $emp->employee_id }})</option>
                    @endforeach
                </select>
                @error('employee_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="leave_type_id" class="form-label">Leave Type <span class="text-danger">*</span></label>
                <select name="leave_type_id" id="leave_type_id" class="form-select @error('leave_type_id') is-invalid @enderror" required>
                    <option value="">— Select Leave Type —</option>
                    @foreach($leaveTypes as $lt)
                        <option value="{{ $lt->id }}" {{ old('leave_type_id', $employeeLeave->leave_type_id) == $lt->id ? 'selected' : '' }}>{{ $lt->name }}</option>
                    @endforeach
                </select>
                @error('leave_type_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="start_date" class="form-label">Start Date <span class="text-danger">*</span></label>
                    <input type="date" name="start_date" id="start_date" class="form-control @error('start_date') is-invalid @enderror" value="{{ old('start_date', optional($employeeLeave->start_date)->format('Y-m-d')) }}" required>
                    @error('start_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label for="end_date" class="form-label">End Date <span class="text-danger">*</span></label>
                    <input type="date" name="end_date" id="end_date" class="form-control @error('end_date') is-invalid @enderror" value="{{ old('end_date', optional($employeeLeave->end_date)->format('Y-m-d')) }}" required>
                    @error('end_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="mb-3 mt-3">
                <label for="days" class="form-label">Days</label>
                <input type="number" step="0.01" name="days" id="days" class="form-control @error('days') is-invalid @enderror" value="{{ old('days', $employeeLeave->days) }}">
                @error('days')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="reason" class="form-label">Reason</label>
                <textarea name="reason" id="reason" class="form-control @error('reason') is-invalid @enderror" rows="3">{{ old('reason', $employeeLeave->reason) }}</textarea>
                @error('reason')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-select @error('status') is-invalid @enderror">
                    <option value="pending" {{ old('status', $employeeLeave->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ old('status', $employeeLeave->status) == 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ old('status', $employeeLeave->status) == 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
                @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="approval_remarks" class="form-label">Approval Remarks</label>
                <textarea name="approval_remarks" id="approval_remarks" class="form-control @error('approval_remarks') is-invalid @enderror" rows="2">{{ old('approval_remarks', $employeeLeave->approval_remarks) }}</textarea>
                @error('approval_remarks')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div>
                <button type="submit" class="btn btn-primary">Update Leave Request</button>
                <a href="{{ route('employee-leaves.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
