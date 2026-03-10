@extends('layouts.app')
@section('title', 'Leave Utilization Report')
@section('page-title', 'Leave Utilization')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('reports.index') }}">Reports</a></li>
            <li class="breadcrumb-item active">Leave Utilization</li>
        </ol>
    </nav>
    @include('reports._export_form', ['report' => 'leave-utilization'])
</div>

@include('reports._filters', ['action' => route('reports.leave-utilization'), 'departments' => $departments])

<div class="page-card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Leave Utilization</span>
        <span class="badge bg-info">{{ $data['total_days'] }} total days</span>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Leave Type</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Days</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data['leaves'] as $l)
                    <tr>
                        <td>{{ optional($l->employee)->full_name ?? '—' }}</td>
                        <td>{{ optional($l->leaveType)->name ?? '—' }}</td>
                        <td>{{ optional($l->start_date)->format('M d, Y') }}</td>
                        <td>{{ optional($l->end_date)->format('M d, Y') }}</td>
                        <td>{{ $l->days }}</td>
                        <td>@php $s = strtolower($l->status ?? 'pending'); @endphp<span class="badge bg-{{ $s === 'approved' ? 'success' : ($s === 'rejected' ? 'danger' : 'info') }}">{{ ucfirst($l->status) }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center py-4 text-muted">No data found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
