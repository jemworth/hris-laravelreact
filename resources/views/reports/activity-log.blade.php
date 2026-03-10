@extends('layouts.app')
@section('title', 'Activity Log')
@section('page-title', 'Audit Log')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('reports.index') }}">Reports</a></li>
            <li class="breadcrumb-item active">Activity Log</li>
        </ol>
    </nav>
</div>

<form action="{{ route('activity-log.index') }}" method="GET" class="toolbar-filters d-flex gap-2 flex-wrap mb-3 align-items-center">
    @include('partials.search-input', ['placeholder' => 'Search model/user/action...'])
    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
    <input type="hidden" name="sort_order" value="{{ request('sort_order') }}">
    <select name="model_type" class="form-select" style="max-width: 180px;">
        <option value="">All Models</option>
        <option value="Employee" {{ request('model_type') == 'Employee' ? 'selected' : '' }}>Employee</option>
        <option value="Payroll" {{ request('model_type') == 'Payroll' ? 'selected' : '' }}>Payroll</option>
        <option value="EmployeeLeave" {{ request('model_type') == 'EmployeeLeave' ? 'selected' : '' }}>Leave</option>
        <option value="Attendance" {{ request('model_type') == 'Attendance' ? 'selected' : '' }}>Attendance</option>
        <option value="Applicant" {{ request('model_type') == 'Applicant' ? 'selected' : '' }}>Applicant</option>
    </select>
    <select name="action" class="form-select" style="max-width: 140px;">
        <option value="">All Actions</option>
        <option value="created" {{ request('action') == 'created' ? 'selected' : '' }}>Created</option>
        <option value="updated" {{ request('action') == 'updated' ? 'selected' : '' }}>Updated</option>
        <option value="deleted" {{ request('action') == 'deleted' ? 'selected' : '' }}>Deleted</option>
    </select>
    <button type="submit" class="btn btn-outline-secondary"><i class="bi bi-filter"></i></button>
    @include('partials.list-toolbar')
</form>

<div class="page-card">
    <div class="card-header">Activity Log</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        @include('partials.sortable-th', ['column' => 'created_at', 'label' => 'Date'])
                        <th>User</th>
                        @include('partials.sortable-th', ['column' => 'action', 'label' => 'Action'])
                        @include('partials.sortable-th', ['column' => 'model_type', 'label' => 'Model'])
                        <th>ID</th>
                        <th>Changes</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                    <tr>
                        <td>{{ $log->created_at->format('M d, Y H:i') }}</td>
                        <td>{{ optional($log->user)->name ?? 'System' }}</td>
                        <td><span class="badge bg-{{ $log->action === 'created' ? 'success' : ($log->action === 'deleted' ? 'danger' : 'primary') }}">{{ ucfirst($log->action) }}</span></td>
                        <td>{{ class_basename($log->model_type) }}</td>
                        <td>{{ $log->model_id }}</td>
                        <td>
                            @if($log->action === 'updated' && $log->new_values)
                                <small>
                                    @foreach(array_keys($log->new_values ?? []) as $key)
                                        {{ $key }}{{ !$loop->last ? ', ' : '' }}
                                    @endforeach
                                </small>
                            @elseif($log->action === 'created')
                                <small class="text-muted">New record</small>
                            @elseif($log->action === 'deleted')
                                <small class="text-danger">Removed</small>
                            @else
                                —
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">No activity logs found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@include('partials.pagination', ['paginator' => $logs, 'class' => 'mt-3'])
@endsection
