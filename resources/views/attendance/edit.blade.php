@extends('layouts.app')
@section('title', 'Edit Attendance')
@section('page-title', 'Edit Attendance')

@section('content')
<div class="form-card card">
    <div class="card-body">
        <form action="{{ route('attendance.update', $attendance) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="employee_id" class="form-label">Employee <span class="text-danger">*</span></label>
                <select name="employee_id" id="employee_id" class="form-select @error('employee_id') is-invalid @enderror" required>
                    <option value="">— Select Employee —</option>
                    @foreach($employees as $emp)
                        <option value="{{ $emp->id }}" {{ old('employee_id', $attendance->employee_id) == $emp->id ? 'selected' : '' }}>{{ $emp->full_name }} ({{ $emp->employee_id }})</option>
                    @endforeach
                </select>
                @error('employee_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="date" class="form-label">Date <span class="text-danger">*</span></label>
                <input type="date" name="date" id="date" class="form-control @error('date') is-invalid @enderror" value="{{ old('date', optional($attendance->date)->format('Y-m-d')) }}" required>
                @error('date')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="time_in" class="form-label">Time In</label>
                    <input type="time" name="time_in" id="time_in" class="form-control @error('time_in') is-invalid @enderror" value="{{ old('time_in', $attendance->time_in ? \Carbon\Carbon::parse($attendance->time_in)->format('H:i') : '') }}">
                    @error('time_in')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label for="time_out" class="form-label">Time Out</label>
                    <input type="time" name="time_out" id="time_out" class="form-control @error('time_out') is-invalid @enderror" value="{{ old('time_out', $attendance->time_out ? \Carbon\Carbon::parse($attendance->time_out)->format('H:i') : '') }}">
                    @error('time_out')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="row g-3 mt-1">
                <div class="col-md-6">
                    <label for="total_hours" class="form-label">Total Hours</label>
                    <input type="number" step="0.01" name="total_hours" id="total_hours" class="form-control @error('total_hours') is-invalid @enderror" value="{{ old('total_hours', $attendance->total_hours) }}">
                    @error('total_hours')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label for="overtime_hours" class="form-label">Overtime Hours</label>
                    <input type="number" step="0.01" name="overtime_hours" id="overtime_hours" class="form-control @error('overtime_hours') is-invalid @enderror" value="{{ old('overtime_hours', $attendance->overtime_hours) }}">
                    @error('overtime_hours')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="mb-3 mt-3">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-select @error('status') is-invalid @enderror">
                    <option value="">— Select —</option>
                    <option value="Present" {{ old('status', $attendance->status) == 'Present' ? 'selected' : '' }}>Present</option>
                    <option value="Absent" {{ old('status', $attendance->status) == 'Absent' ? 'selected' : '' }}>Absent</option>
                    <option value="Leave" {{ old('status', $attendance->status) == 'Leave' ? 'selected' : '' }}>Leave</option>
                    <option value="Half-day" {{ old('status', $attendance->status) == 'Half-day' ? 'selected' : '' }}>Half-day</option>
                    <option value="Late" {{ old('status', $attendance->status) == 'Late' ? 'selected' : '' }}>Late</option>
                    <option value="Official Travel" {{ old('status', $attendance->status) == 'Official Travel' ? 'selected' : '' }}>Official Travel</option>
                </select>
                @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="remarks" class="form-label">Remarks</label>
                <textarea name="remarks" id="remarks" class="form-control @error('remarks') is-invalid @enderror" rows="2">{{ old('remarks', $attendance->remarks) }}</textarea>
                @error('remarks')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div>
                <button type="submit" class="btn btn-primary">Update Attendance</button>
                <a href="{{ route('attendance.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
