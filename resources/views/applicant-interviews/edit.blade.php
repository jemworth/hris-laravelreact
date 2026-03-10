@extends('layouts.app')
@section('title', 'Edit Interview')
@section('page-title', 'Edit Interview')

@section('content')
<div class="mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('applicants.show', $applicant) }}">{{ $applicant->full_name }}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('applicants.interviews.index', $applicant) }}">Interviews</a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol>
    </nav>
</div>

<div class="page-card">
    <div class="card-header">Edit Interview</div>
    <div class="card-body">
        <form action="{{ route('applicants.interviews.update', [$applicant, $interview]) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="scheduled_at" class="form-label">Date & Time <span class="text-danger">*</span></label>
                <input type="datetime-local" name="scheduled_at" id="scheduled_at" class="form-control @error('scheduled_at') is-invalid @enderror" value="{{ old('scheduled_at', optional($interview->scheduled_at)->format('Y-m-d\TH:i')) }}" required>
                @error('scheduled_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="interviewer_id" class="form-label">Interviewer</label>
                <select name="interviewer_id" id="interviewer_id" class="form-select @error('interviewer_id') is-invalid @enderror">
                    <option value="">Select interviewer</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}" {{ old('interviewer_id', $interview->interviewer_id) == $u->id ? 'selected' : '' }}>{{ $u->name ?? $u->username }}</option>
                    @endforeach
                </select>
                @error('interviewer_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                    @foreach(['scheduled', 'completed', 'cancelled', 'no_show'] as $s)
                        <option value="{{ $s }}" {{ old('status', $interview->status) == $s ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $s)) }}</option>
                    @endforeach
                </select>
                @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="notes" class="form-label">Notes</label>
                <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" rows="3">{{ old('notes', $interview->notes) }}</textarea>
                @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('applicants.interviews.index', $applicant) }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
