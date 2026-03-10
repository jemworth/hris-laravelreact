@extends('layouts.app')
@section('title', 'Employees')
@section('page-title', 'Employees')

@section('content')
<div class="page-toolbar">
    <form action="{{ route('employees.index') }}" method="GET" class="toolbar-filters d-flex gap-2 flex-wrap align-items-center">
        @include('partials.search-input', ['placeholder' => 'Search employees...'])
        <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
        <input type="hidden" name="sort_order" value="{{ request('sort_order') }}">
        @include('partials.list-toolbar')
    </form>
    <a href="{{ route('employees.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Employee</a>
</div>

<div class="page-card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    @include('partials.sortable-th', ['column' => 'employee_id', 'label' => 'ID'])
                    @include('partials.sortable-th', ['column' => 'last_name', 'label' => 'Name'])
                    <th>Department</th>
                    <th>Position</th>
                    @include('partials.sortable-th', ['column' => 'employment_status', 'label' => 'Status'])
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($employees as $employee)
                <tr>
                    <td>{{ $employee->employee_id }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            @if($employee->photo_path)
                                <img src="{{ asset('storage/' . $employee->photo_path) }}" alt="" class="rounded-circle object-fit-cover" style="width: 32px; height: 32px;">
                            @else
                                <span class="rounded-circle bg-secondary d-flex align-items-center justify-content-center text-white flex-shrink-0" style="width: 32px; height: 32px; font-size: 0.85rem;"><i class="bi bi-person"></i></span>
                            @endif
                            {{ $employee->full_name }}
                        </div>
                    </td>
                    <td>{{ optional($employee->department)->name ?? '—' }}</td>
                    <td>{{ optional($employee->position)->name ?? '—' }}</td>
                    <td><span class="badge bg-{{ $employee->employment_status === 'active' ? 'success' : 'secondary' }}">{{ $employee->employment_status ?? '—' }}</span></td>
                    <td class="text-end">
                        <a href="{{ route('employees.show', $employee) }}" class="btn btn-sm btn-outline-primary btn-action"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('employees.edit', $employee) }}" class="btn btn-sm btn-outline-secondary btn-action"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('employees.destroy', $employee) }}" method="POST" class="d-inline" data-confirm="Delete this employee?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger btn-action"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">No employees found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@include('partials.pagination', ['paginator' => $employees])
@endsection
