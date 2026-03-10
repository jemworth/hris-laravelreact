@extends('layouts.app')
@section('title', 'Edit Performance Review')
@section('page-title', 'Edit Performance Review')

@section('content')
<div class="form-card card">
    <div class="card-body">
        <form action="{{ route('performance-reviews.update', $performanceReview) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="employee_id" class="form-label">Employee <span class="text-danger">*</span></label>
                    <select name="employee_id" id="employee_id" class="form-select @error('employee_id') is-invalid @enderror" required>
                        <option value="">— Select —</option>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}" {{ old('employee_id', $performanceReview->employee_id) == $emp->id ? 'selected' : '' }}>{{ $emp->full_name }}</option>
                        @endforeach
                    </select>
                    @error('employee_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="review_period" class="form-label">Review Period</label>
                    <input type="text" name="review_period" id="review_period" class="form-control @error('review_period') is-invalid @enderror" value="{{ old('review_period', $performanceReview->review_period) }}" placeholder="e.g. 2024 Q1">
                    @error('review_period')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="review_date" class="form-label">Review Date <span class="text-danger">*</span></label>
                    <input type="date" name="review_date" id="review_date" class="form-control @error('review_date') is-invalid @enderror" value="{{ old('review_date', optional($performanceReview->review_date)->format('Y-m-d')) }}" required>
                    @error('review_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="overall_rating" class="form-label">Overall Rating (0-5)</label>
                    <input type="number" step="0.01" name="overall_rating" id="overall_rating" class="form-control @error('overall_rating') is-invalid @enderror" value="{{ old('overall_rating', $performanceReview->overall_rating) }}" min="0" max="5">
                    @error('overall_rating')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="mb-3">
                <label for="strengths" class="form-label">Strengths</label>
                <textarea name="strengths" id="strengths" class="form-control @error('strengths') is-invalid @enderror" rows="2">{{ old('strengths', $performanceReview->strengths) }}</textarea>
                @error('strengths')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="improvements" class="form-label">Areas for Improvement</label>
                <textarea name="improvements" id="improvements" class="form-control @error('improvements') is-invalid @enderror" rows="2">{{ old('improvements', $performanceReview->improvements) }}</textarea>
                @error('improvements')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="goals" class="form-label">Goals</label>
                <textarea name="goals" id="goals" class="form-control @error('goals') is-invalid @enderror" rows="2">{{ old('goals', $performanceReview->goals) }}</textarea>
                @error('goals')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">KPIs</label>
                <div id="kpi-container">
                    @foreach($performanceReview->kpis ?? [] as $i => $kpi)
                    <div class="kpi-row row g-2 mb-2">
                        <div class="col-4"><input type="text" name="kpis[{{ $i }}][name]" class="form-control form-control-sm" value="{{ $kpi->name }}" placeholder="KPI Name"></div>
                        <div class="col-2"><input type="number" step="0.01" name="kpis[{{ $i }}][target]" class="form-control form-control-sm" value="{{ $kpi->target }}" placeholder="Target"></div>
                        <div class="col-2"><input type="number" step="0.01" name="kpis[{{ $i }}][actual]" class="form-control form-control-sm" value="{{ $kpi->actual }}" placeholder="Actual"></div>
                        <div class="col-2"><input type="number" step="0.01" name="kpis[{{ $i }}][score]" class="form-control form-control-sm" value="{{ $kpi->score }}" placeholder="Score"></div>
                    </div>
                    @endforeach
                    @if($performanceReview->kpis->isEmpty())
                    <div class="kpi-row row g-2 mb-2">
                        <div class="col-4"><input type="text" name="kpis[0][name]" class="form-control form-control-sm" placeholder="KPI Name"></div>
                        <div class="col-2"><input type="number" step="0.01" name="kpis[0][target]" class="form-control form-control-sm" placeholder="Target"></div>
                        <div class="col-2"><input type="number" step="0.01" name="kpis[0][actual]" class="form-control form-control-sm" placeholder="Actual"></div>
                        <div class="col-2"><input type="number" step="0.01" name="kpis[0][score]" class="form-control form-control-sm" placeholder="Score"></div>
                    </div>
                    @endif
                </div>
                <button type="button" class="btn btn-sm btn-outline-secondary" id="add-kpi">+ Add KPI</button>
            </div>
            <div>
                <button type="submit" class="btn btn-primary">Update Review</button>
                <a href="{{ route('performance-reviews.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script src="{{ asset('js/performance-reviews.js') }}"></script>
@endpush
@endsection
