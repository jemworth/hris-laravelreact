@extends('layouts.app')
@section('title', 'Add Attendance')
@section('page-title', 'Add Attendance')

@section('content')
<div class="form-card card">
    <div class="card-body">
        <form action="{{ route('attendance.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="employee_id" class="form-label">Employee <span class="text-danger">*</span></label>
                <select name="employee_id" id="employee_id" class="form-select @error('employee_id') is-invalid @enderror" required>
                    <option value="">— Select Employee —</option>
                    @foreach($employees as $emp)
                        <option value="{{ $emp->id }}" {{ old('employee_id') == $emp->id ? 'selected' : '' }}>{{ $emp->full_name }} ({{ $emp->employee_id }})</option>
                    @endforeach
                </select>
                @error('employee_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="date" class="form-label">Date <span class="text-danger">*</span></label>
                <input type="date" name="date" id="date" class="form-control @error('date') is-invalid @enderror" value="{{ old('date', date('Y-m-d')) }}" required>
                @error('date')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="time_in" class="form-label">Time In <span class="text-danger">*</span></label>
                    <input type="time" name="time_in" id="time_in" class="form-control @error('time_in') is-invalid @enderror" value="{{ old('time_in') }}" required>
                    @error('time_in')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label for="time_out" class="form-label">Time Out</label>
                    <input type="time" name="time_out" id="time_out" class="form-control @error('time_out') is-invalid @enderror" value="{{ old('time_out') }}">
                    @error('time_out')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="row g-3 mt-1">
                <div class="col-md-6">
                    <label for="total_hours" class="form-label">Total Hours</label>
                    <input type="number" step="0.01" name="total_hours" id="total_hours" class="form-control @error('total_hours') is-invalid @enderror" value="{{ old('total_hours') }}">
                    @error('total_hours')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label for="overtime_hours" class="form-label">Overtime Hours</label>
                    <input type="number" step="0.01" name="overtime_hours" id="overtime_hours" class="form-control @error('overtime_hours') is-invalid @enderror" value="{{ old('overtime_hours') }}">
                    @error('overtime_hours')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="mb-3 mt-3">
                <label for="remarks" class="form-label">Remarks</label>
                <textarea name="remarks" id="remarks" class="form-control @error('remarks') is-invalid @enderror" rows="2">{{ old('remarks') }}</textarea>
                @error('remarks')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div>
                <button type="submit" class="btn btn-primary">Save Attendance</button>
                <a href="{{ route('attendance.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
