@extends('layouts.app')
@section('title', 'Expiring Documents')
@section('page-title', 'Expiring Documents')

@section('content')
<div class="page-card">
    <div class="card-header">Documents Expiring in 30 / 60 / 90 Days</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Document Type</th>
                        <th>Document Name</th>
                        <th>Expiry Date</th>
                        <th>Days Until Expiry</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($all as $doc)
                    <tr>
                        <td>{{ optional($doc->employee)->full_name ?? '—' }}</td>
                        <td>{{ $doc->type ?? '—' }}</td>
                        <td>{{ $doc->name ?? '—' }}</td>
                        <td>{{ optional($doc->expiry_date)->format('M d, Y') ?? '—' }}</td>
                        <td>
                            @php
                                $days = $doc->expiry_date ? $doc->expiry_date->diffInDays(now()->startOfDay(), false) : null;
                            @endphp
                            @if($days !== null)
                                <span class="badge bg-{{ $days <= 30 ? 'danger' : ($days <= 60 ? 'warning' : 'info') }}">{{ $days }} days</span>
                            @else
                                —
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">No documents expiring in the next 90 days.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
