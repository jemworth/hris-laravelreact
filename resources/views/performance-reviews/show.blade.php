@extends('layouts.app')
@section('title', 'Performance Review')
@section('page-title', 'Performance Review')

@section('content')
<div class="page-card">
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-6">
                <strong>Employee:</strong> {{ optional($performanceReview->employee)->full_name ?? '—' }}
            </div>
            <div class="col-md-6">
                <strong>Review Period:</strong> {{ $performanceReview->review_period ?? '—' }}
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
                <strong>Review Date:</strong> {{ optional($performanceReview->review_date)->format('M d, Y') ?? '—' }}
            </div>
            <div class="col-md-6">
                <strong>Overall Rating:</strong> {{ $performanceReview->overall_rating ? number_format($performanceReview->overall_rating, 1) . '/5' : '—' }}
            </div>
        </div>
        <div class="mb-3">
            <strong>Strengths:</strong>
            <p class="mb-0">{{ $performanceReview->strengths ?? '—' }}</p>
        </div>
        <div class="mb-3">
            <strong>Areas for Improvement:</strong>
            <p class="mb-0">{{ $performanceReview->improvements ?? '—' }}</p>
        </div>
        <div class="mb-3">
            <strong>Goals:</strong>
            <p class="mb-0">{{ $performanceReview->goals ?? '—' }}</p>
        </div>
        @if($performanceReview->kpis->isNotEmpty())
        <div class="mb-3">
            <strong>KPIs</strong>
            <table class="table table-sm mt-2">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Target</th>
                        <th>Actual</th>
                        <th>Score</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($performanceReview->kpis as $kpi)
                    <tr>
                        <td>{{ $kpi->name }}</td>
                        <td>{{ $kpi->target ?? '—' }}</td>
                        <td>{{ $kpi->actual ?? '—' }}</td>
                        <td>{{ $kpi->score ?? '—' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
        <div>
            <a href="{{ route('performance-reviews.edit', $performanceReview) }}" class="btn btn-primary">Edit</a>
            <a href="{{ route('performance-reviews.index') }}" class="btn btn-outline-secondary">Back</a>
        </div>
    </div>
</div>
@endsection
