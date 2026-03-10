@extends('layouts.app')
@section('title', 'Leave Request Details')
@section('page-title', 'Leave Request Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('employee-leaves.index') }}">Leave Requests</a></li>
            <li class="breadcrumb-item active">{{ optional($employeeLeave->employee)->full_name ?? 'Leave' }}</li>
        </ol>
    </nav>
    <div>
        <a href="{{ route('employee-leaves.edit', $employeeLeave) }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil me-1"></i>Edit</a>
        <a href="{{ route('employee-leaves.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
    </div>
</div>

<div class="detail-card card">
    <div class="card-header">Leave Request Information</div>
    <div class="card-body">
        <div class="detail-row">
            <span class="detail-label">Employee</span>
            <span class="detail-value">{{ optional($employeeLeave->employee)->full_name ?? '—' }} ({{ optional($employeeLeave->employee)->employee_id ?? '—' }})</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Leave Type</span>
            <span class="detail-value">{{ optional($employeeLeave->leaveType)->name ?? '—' }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Start Date</span>
            <span class="detail-value">{{ optional($employeeLeave->start_date)->format('M d, Y') ?? '—' }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">End Date</span>
            <span class="detail-value">{{ optional($employeeLeave->end_date)->format('M d, Y') ?? '—' }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Days</span>
            <span class="detail-value">{{ $employeeLeave->days ?? '—' }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Status</span>
            <span class="detail-value">@php $s = strtolower($employeeLeave->status ?? 'pending'); @endphp<span class="badge bg-{{ $s === 'approved' ? 'success' : ($s === 'rejected' ? 'danger' : 'info') }}">{{ ucfirst($employeeLeave->status ?? 'pending') }}</span></span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Reason</span>
            <span class="detail-value">{{ $employeeLeave->reason ?? '—' }}</span>
        </div>
        @if($employeeLeave->approval_remarks)
        <div class="detail-row">
            <span class="detail-label">Approval Remarks</span>
            <span class="detail-value">{{ $employeeLeave->approval_remarks }}</span>
        </div>
        @endif
        @if($employeeLeave->approvedBy)
        <div class="detail-row">
            <span class="detail-label">Approved By</span>
            <span class="detail-value">{{ $employeeLeave->approvedBy->name ?? $employeeLeave->approvedBy->username }}</span>
        </div>
        @endif
    </div>
</div>
@endsection
