@extends('layouts.app')
@section('title', 'Performance Trends Report')
@section('page-title', 'Performance Trends')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('reports.index') }}">Reports</a></li>
            <li class="breadcrumb-item active">Performance Trends</li>
        </ol>
    </nav>
    @include('reports._export_form', ['report' => 'performance-trends'])
</div>

@include('reports._filters', ['action' => route('reports.performance-trends'), 'departments' => $departments])

<div class="page-card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Performance Trends</span>
        <span class="badge bg-danger">Avg Rating: {{ $data['avg_rating'] ?? '—' }}</span>
    </div>
    <div class="card-body">
        @if(isset($data['by_month']) && $data['by_month']->isNotEmpty())
        <div class="mb-4">
            <h6 class="mb-2">Rating by Month</h6>
            <div class="d-flex flex-wrap gap-2 align-items-end" style="min-height: 120px;">
                @foreach($data['by_month'] as $month => $stats)
                <div class="d-flex flex-column align-items-center">
                    <div class="bg-primary bg-opacity-25 rounded-top" style="width: 40px; height: {{ min(100, ($stats['avg_rating'] ?? 0) * 20) }}px;"></div>
                    <small class="mt-1">{{ \Carbon\Carbon::parse($month . '-01')->format('M Y') }}</small>
                    <small class="text-muted">{{ $stats['avg_rating'] ?? 0 }}</small>
                </div>
                @endforeach
            </div>
        </div>
        @endif
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Department</th>
                        <th>Review Date</th>
                        <th>Rating</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data['reviews'] ?? [] as $r)
                    <tr>
                        <td>{{ optional($r->employee)->full_name ?? '—' }}</td>
                        <td>{{ optional(optional($r->employee)->department)->name ?? '—' }}</td>
                        <td>{{ optional($r->review_date)->format('M d, Y') }}</td>
                        <td>{{ $r->overall_rating ?? '—' }}</td>
                        <td><span class="badge bg-secondary">{{ $r->status ?? '—' }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center py-4 text-muted">No data found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
