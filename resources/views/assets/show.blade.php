@extends('layouts.app')
@section('title', 'Asset Details')
@section('page-title', 'Asset Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('assets.index') }}">Assets</a></li>
            <li class="breadcrumb-item active">{{ $asset->name }}</li>
        </ol>
    </nav>
    <div>
        <a href="{{ route('assets.edit', $asset) }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil me-1"></i>Edit</a>
        <a href="{{ route('assets.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
    </div>
</div>

<div class="page-card">
    <div class="card-header">Asset Information</div>
    <div class="card-body">
        <div class="detail-row">
            <span class="detail-label">Name</span>
            <span class="detail-value">{{ $asset->name }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Category</span>
            <span class="detail-value">{{ optional($asset->category)->name ?? '—' }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Serial Number</span>
            <span class="detail-value">{{ $asset->serial_number ?? '—' }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Assigned To</span>
            <span class="detail-value">
                @if($asset->assignedEmployee)
                <a href="{{ route('employees.show', $asset->assignedEmployee) }}">{{ $asset->assignedEmployee->full_name }}</a>
                @else
                —
                @endif
            </span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Purchase Date</span>
            <span class="detail-value">{{ optional($asset->purchase_date)->format('M d, Y') ?? '—' }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Status</span>
            <span class="detail-value"><span class="badge bg-{{ $asset->status === 'assigned' ? 'primary' : ($asset->status === 'maintenance' ? 'warning' : 'secondary') }}">{{ ucfirst($asset->status) }}</span></span>
        </div>
    </div>
</div>
@endsection
