@extends('layouts.app')
@section('title', 'Employee Demographics Report')
@section('page-title', 'Employee Demographics')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('reports.index') }}">Reports</a></li>
            <li class="breadcrumb-item active">Employee Demographics</li>
        </ol>
    </nav>
    @include('reports._export_form', ['report' => 'employee-demographics'])
</div>

@include('reports._filters', ['action' => route('reports.employee-demographics'), 'departments' => $departments])

<div class="page-card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Employee Demographics</span>
        <span class="badge bg-primary">{{ $data['total'] }} employees</span>
    </div>
    <div class="card-body">
        @if($data['by_department']->isNotEmpty())
        <div class="mb-4">
            <h6 class="mb-2">By Department</h6>
            <div class="d-flex flex-wrap gap-2">
                @foreach($data['by_department'] as $deptId => $count)
                    @php $dept = \App\Models\Department::find($deptId); @endphp
                    <div class="border rounded px-3 py-2">
                        <strong>{{ $dept ? $dept->name : 'Unassigned' }}</strong>: {{ $count }}
                    </div>
                @endforeach
            </div>
        </div>
        @endif
        @if($data['by_gender']->isNotEmpty())
        <div class="mb-4">
            <h6 class="mb-2">By Gender</h6>
            <div class="d-flex flex-wrap gap-2">
                @foreach($data['by_gender'] as $gender => $count)
                    <div class="border rounded px-3 py-2">
                        <strong>{{ $gender ?: 'Not specified' }}</strong>: {{ $count }}
                    </div>
                @endforeach
            </div>
        </div>
        @endif
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Employee ID</th>
                        <th>Name</th>
                        <th>Department</th>
                        <th>Position</th>
                        <th>Gender</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data['employees'] as $e)
                    <tr>
                        <td>{{ $e->employee_id }}</td>
                        <td>{{ $e->full_name }}</td>
                        <td>{{ optional($e->department)->name ?? '—' }}</td>
                        <td>{{ optional($e->position)->name ?? '—' }}</td>
                        <td>{{ $e->gender ?? '—' }}</td>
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
