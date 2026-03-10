@extends('layouts.ess')
@section('title', 'My Profile')
@section('page-title', 'My Profile')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Personal Information</h5>
    <a href="{{ route('ess.profile.edit') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil me-1"></i>Edit Profile</a>
</div>

<div class="detail-card card">
    <div class="card-body">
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
            <span class="detail-label">Address</span>
            <span class="detail-value">{{ $employee->address ?? '—' }}</span>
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
            <span class="detail-label">Date Hired</span>
            <span class="detail-value">{{ optional($employee->date_hired)->format('M d, Y') ?? '—' }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Emergency Contact</span>
            <span class="detail-value">{{ $employee->emergency_contact ?? '—' }}</span>
        </div>
    </div>
</div>
@endsection
