@extends('layouts.app')
@section('title', 'Edit Shift')
@section('page-title', 'Edit Shift')

@section('content')
<div class="form-card card">
    <div class="card-body">
        <form action="{{ route('shifts.update', $shift) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $shift->name) }}" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="start_time" class="form-label">Start Time <span class="text-danger">*</span></label>
                    <input type="time" name="start_time" id="start_time" class="form-control @error('start_time') is-invalid @enderror" value="{{ old('start_time', \Carbon\Carbon::parse($shift->start_time)->format('H:i')) }}" required>
                    @error('start_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="end_time" class="form-label">End Time <span class="text-danger">*</span></label>
                    <input type="time" name="end_time" id="end_time" class="form-control @error('end_time') is-invalid @enderror" value="{{ old('end_time', \Carbon\Carbon::parse($shift->end_time)->format('H:i')) }}" required>
                    @error('end_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="mb-3">
                <label for="break_minutes" class="form-label">Break (minutes)</label>
                <input type="number" name="break_minutes" id="break_minutes" class="form-control @error('break_minutes') is-invalid @enderror" value="{{ old('break_minutes', $shift->break_minutes ?? 60) }}" min="0" max="480">
                @error('break_minutes')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" name="is_night_shift" id="is_night_shift" class="form-check-input" value="1" {{ old('is_night_shift', $shift->is_night_shift) ? 'checked' : '' }}>
                <label for="is_night_shift" class="form-check-label">Night Shift</label>
            </div>
            <div>
                <button type="submit" class="btn btn-primary">Update Shift</button>
                <a href="{{ route('shifts.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
