@extends('layouts.app')
@section('title', 'Employee Details')
@section('page-title', 'Employee Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('employees.index') }}">Employees</a></li>
            <li class="breadcrumb-item active">{{ $employee->full_name }}</li>
        </ol>
    </nav>
    <div>
        <a href="{{ route('employees.documents.index', $employee) }}" class="btn btn-outline-info btn-sm"><i class="bi bi-file-earmark me-1"></i>Documents</a>
        <a href="{{ route('employees.edit', $employee) }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil me-1"></i>Edit</a>
        <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
    </div>
</div>

<div class="detail-card card">
    <div class="card-header">Personal Information</div>
    <div class="card-body">
        <div class="d-flex align-items-start gap-4 mb-4">
            @if($employee->photo_path)
                <img src="{{ asset('storage/' . $employee->photo_path) }}" alt="{{ $employee->full_name }}" class="rounded object-fit-cover" style="width: 120px; height: 120px;">
            @else
                <span class="rounded bg-secondary d-flex align-items-center justify-content-center text-white" style="width: 120px; height: 120px; font-size: 3rem;"><i class="bi bi-person"></i></span>
            @endif
            <div>
                <h5 class="mb-1">{{ $employee->full_name }}</h5>
                <p class="text-muted mb-0">{{ $employee->employee_id }}</p>
                <span class="badge bg-{{ $employee->employment_status === 'active' ? 'success' : 'secondary' }} mt-1">{{ $employee->employment_status ?? '—' }}</span>
            </div>
        </div>
        <div class="detail-row">
            <span class="detail-label">Employee ID</span>
            <span class="detail-value">{{ $employee->employee_id }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Full Name</span>
            <span class="detail-value">{{ $employee->full_name }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Email</span>
            <span class="detail-value">{{ $employee->email ?? '—' }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Phone</span>
            <span class="detail-value">{{ $employee->phone ?? $employee->mobile ?? '—' }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Department</span>
            <span class="detail-value">{{ optional($employee->department)->name ?? '—' }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Position</span>
            <span class="detail-value">{{ optional($employee->position)->name ?? '—' }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Employment Status</span>
            <span class="detail-value">{{ $employee->employment_status ?? '—' }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Monthly Salary</span>
            <span class="detail-value">{{ $employee->monthly_salary ? '₱' . number_format($employee->monthly_salary, 2) : '—' }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Date Hired</span>
            <span class="detail-value">{{ optional($employee->date_hired)->format('M d, Y') ?? '—' }}</span>
        </div>
    </div>
</div>

@if($employee->assignedAssets->isNotEmpty())
<div class="card mt-3">
    <div class="card-header">Assigned Assets</div>
    <div class="card-body">
        <ul class="list-group list-group-flush">
            @foreach($employee->assignedAssets as $asset)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <a href="{{ route('assets.show', $asset) }}">{{ $asset->name }}</a>
                <span class="badge bg-secondary">{{ optional($asset->category)->name ?? '—' }}</span>
            </li>
            @endforeach
        </ul>
    </div>
</div>
@endif
@endsection
