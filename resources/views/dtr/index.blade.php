@extends('layouts.app')
@section('title', 'Daily Time Record')
@section('page-title', 'Daily Time Record (DTR)')

@section('content')
<div class="page-toolbar mb-3">
    <a href="{{ route('payroll-periods.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Payroll Periods</a>
</div>

<div class="card page-card mb-3">
    <div class="card-header">Select Payroll Period</div>
    <div class="card-body">
        <form method="GET" action="{{ route('dtr.index') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Payroll Period</label>
                <select name="period_id" class="form-select" onchange="this.form.submit()">
                    @foreach($periods as $p)
                    <option value="{{ $p->id }}" {{ ($period && $period->id == $p->id) ? 'selected' : '' }}>
                        {{ $p->period_start->format('M d') }} - {{ $p->period_end->format('M d, Y') }}
                        @if($p->name) ({{ $p->name }}) @endif
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Search Employee</label>
                <input type="text" name="search" class="form-control" placeholder="Name or last name..." value="{{ old('search', $search ?? '') }}">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-search me-1"></i> Search</button>
            </div>
        </form>
    </div>
</div>

@if($period)
<div class="card page-card">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span>DTR for {{ $period->period_start->format('M d') }} - {{ $period->period_end->format('M d, Y') }}</span>
        <a href="{{ route('dtr.pdf-all', $period) }}" class="btn btn-primary" target="_blank">
            <i class="bi bi-printer me-1"></i> Print All DTR
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Employee</th>
                    <th>Position</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($employees as $emp)
                <tr>
                    <td>{{ $emp->id }}</td>
                    <td>{{ $emp->full_name ?? 'N/A' }}</td>
                    <td>{{ optional($emp->position)->name ?? '-' }}</td>
                    <td>
                        <a href="{{ route('dtr.pdf', [$emp, $period]) }}" class="btn btn-sm btn-outline-primary" target="_blank">
                            <i class="bi bi-file-earmark-pdf me-1"></i> View PDF
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted py-4">No employees found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@else
<div class="alert alert-info">No payroll periods available. Create a payroll period first.</div>
@endif
@endsection
