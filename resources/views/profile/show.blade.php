@extends('layouts.app')
@section('title', 'My Profile')
@section('page-title', 'My Profile')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Profile</h5>
    <a href="{{ route('profile.edit') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil me-1"></i>Edit Profile</a>
</div>

<div class="detail-card card">
    <div class="card-body">
        <div class="d-flex align-items-start gap-4 mb-4">
            @if($user->photo_url)
                <img src="{{ asset('storage/' . $user->photo_url) }}" alt="Avatar" class="rounded-circle object-fit-cover" style="width: 100px; height: 100px;">
            @else
                <span class="rounded-circle bg-secondary d-flex align-items-center justify-content-center text-white" style="width: 100px; height: 100px; font-size: 2.5rem;"><i class="bi bi-person"></i></span>
            @endif
            <div>
                <h5 class="mb-1">{{ $user->full_name ?? $user->name ?? $user->username ?? 'User' }}</h5>
                <p class="text-muted mb-0">{{ $user->email ?? '—' }}</p>
                <span class="badge bg-secondary mt-1">{{ ucfirst(optional($user->roles->first())->name ?? 'User') }}</span>
            </div>
        </div>
        <div class="detail-row">
            <span class="detail-label">Username</span>
            <span class="detail-value">{{ $user->username ?? '—' }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Name</span>
            <span class="detail-value">{{ $user->full_name ?? $user->name ?? '—' }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Email</span>
            <span class="detail-value">{{ $user->email ?? '—' }}</span>
        </div>
        @if($user->employee)
        <div class="detail-row">
            <span class="detail-label">Employee</span>
            <span class="detail-value">{{ $user->employee->full_name }} ({{ $user->employee->employee_id }})</span>
        </div>
        @endif
    </div>
</div>
@endsection
