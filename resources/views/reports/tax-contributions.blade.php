@extends('layouts.app')
@section('title', 'Tax Contributions Report')
@section('page-title', 'Tax Contributions')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('reports.index') }}">Reports</a></li>
            <li class="breadcrumb-item active">Tax Contributions</li>
        </ol>
    </nav>
    @include('reports._export_form', ['report' => 'tax-contributions'])
</div>

@include('reports._filters', ['action' => route('reports.tax-contributions'), 'departments' => $departments])

<div class="page-card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Tax Contributions</span>
        <div class="d-flex gap-2">
            <span class="badge bg-secondary">SSS: ₱{{ number_format($data['total_sss'] ?? 0, 2) }}</span>
            <span class="badge bg-secondary">PhilHealth: ₱{{ number_format($data['total_philhealth'] ?? 0, 2) }}</span>
            <span class="badge bg-secondary">Pag-IBIG: ₱{{ number_format($data['total_pagibig'] ?? 0, 2) }}</span>
            <span class="badge bg-secondary">Tax: ₱{{ number_format($data['total_tax'] ?? 0, 2) }}</span>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Department</th>
                        <th class="text-end">SSS</th>
                        <th class="text-end">PhilHealth</th>
                        <th class="text-end">Pag-IBIG</th>
                        <th class="text-end">Tax</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data['payrolls'] ?? [] as $p)
                    <tr>
                        <td>{{ optional($p->employee)->full_name ?? '—' }}</td>
                        <td>{{ optional(optional($p->employee)->department)->name ?? '—' }}</td>
                        <td class="text-end">₱{{ number_format($p->sss ?? 0, 2) }}</td>
                        <td class="text-end">₱{{ number_format($p->philhealth ?? 0, 2) }}</td>
                        <td class="text-end">₱{{ number_format($p->pagibig ?? 0, 2) }}</td>
                        <td class="text-end">₱{{ number_format($p->tax ?? 0, 2) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center py-4 text-muted">No data found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
