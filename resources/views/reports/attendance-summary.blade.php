@extends('layouts.app')
@section('title', 'Attendance Summary Report')
@section('page-title', 'Attendance Summary')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('reports.index') }}">Reports</a></li>
            <li class="breadcrumb-item active">Attendance Summary</li>
        </ol>
    </nav>
    @include('reports._export_form', ['report' => 'attendance-summary'])
</div>

@include('reports._filters', ['action' => route('reports.attendance-summary'), 'departments' => $departments])

<div class="page-card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Attendance Summary</span>
        <span class="badge bg-success">{{ $data['total_days'] }} records</span>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Employee</th>
                        <th>Department</th>
                        <th>Time In</th>
                        <th>Time Out</th>
                        <th>Hours</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data['records'] as $r)
                    <tr>
                        <td>{{ optional($r->date)->format('M d, Y') }}</td>
                        <td>{{ optional($r->employee)->full_name ?? '—' }}</td>
                        <td>{{ optional(optional($r->employee)->department)->name ?? '—' }}</td>
                        <td>{{ $r->time_in ?? '—' }}</td>
                        <td>{{ $r->time_out ?? '—' }}</td>
                        <td>{{ $r->total_hours ?? '—' }}</td>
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
