@extends('layouts.app')
@section('title', 'Training Details')
@section('page-title', 'Training Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('trainings.index') }}">Trainings</a></li>
            <li class="breadcrumb-item active">{{ $training->title }}</li>
        </ol>
    </nav>
    <div>
        <a href="{{ route('trainings.edit', $training) }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil me-1"></i>Edit</a>
        <a href="{{ route('trainings.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
    </div>
</div>

<div class="detail-card card mb-4">
    <div class="card-header">Training Information</div>
    <div class="card-body">
        <div class="detail-row">
            <span class="detail-label">Title</span>
            <span class="detail-value">{{ $training->title }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Status</span>
            <span class="detail-value"><span class="badge bg-{{ $training->status === 'completed' ? 'success' : ($training->status === 'cancelled' ? 'secondary' : 'primary') }}">{{ ucfirst($training->status) }}</span></span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Provider</span>
            <span class="detail-value">{{ $training->provider ?? '—' }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Type</span>
            <span class="detail-value">{{ $training->type ?? '—' }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Start Date</span>
            <span class="detail-value">{{ optional($training->start_date)->format('M d, Y') ?? '—' }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">End Date</span>
            <span class="detail-value">{{ optional($training->end_date)->format('M d, Y') ?? '—' }}</span>
        </div>
        @if($training->description)
        <div class="detail-row">
            <span class="detail-label">Description</span>
            <span class="detail-value">{{ $training->description }}</span>
        </div>
        @endif
    </div>
</div>

<div class="page-card card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Assigned Employees</span>
        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#assignModal"><i class="bi bi-person-plus me-1"></i>Assign Employees</button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Status</th>
                        <th>Completion Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($training->employeeTrainings ?? collect() as $et)
                    <tr>
                        <td>{{ optional($et->employee)->full_name ?? '—' }}</td>
                        <td><span class="badge bg-{{ $et->status === 'completed' ? 'success' : 'secondary' }}">{{ ucfirst($et->status) }}</span></td>
                        <td>{{ optional($et->completion_date)->format('M d, Y') ?? '—' }}</td>
                        <td class="text-end">
                            <form action="{{ route('trainings.employee-trainings.destroy', [$training, $et->id]) }}" method="POST" class="d-inline" data-confirm="Remove this employee from training?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger btn-action"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-4 text-muted">No employees assigned. Click "Assign Employees" to add.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="assignModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('trainings.employee-trainings.store', $training) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Assign Employees</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <label class="form-label">Select employees to assign</label>
                    <select name="employee_ids[]" class="form-select" multiple size="8">
                        @foreach($employees ?? [] as $emp)
                        <option value="{{ $emp->id }}">{{ $emp->full_name }} ({{ $emp->employee_id }})</option>
                        @endforeach
                    </select>
                    <small class="text-muted">Hold Ctrl/Cmd to select multiple.</small>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Assign</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
