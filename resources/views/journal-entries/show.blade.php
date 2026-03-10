@extends('layouts.app')
@section('title', 'Journal Entry')
@section('page-title', 'Journal Entry')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('journal-entries.index') }}">Journal Entries</a></li>
            <li class="breadcrumb-item active">#{{ $journalEntry->id }}</li>
        </ol>
    </nav>
    <a href="{{ route('journal-entries.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
</div>

<div class="page-card mb-3">
    <div class="card-body">
        <div class="row mb-2">
            <div class="col-md-4"><strong>Date:</strong> {{ optional($journalEntry->date)->format('M d, Y') ?? '—' }}</div>
            <div class="col-md-4"><strong>Reference:</strong> {{ $journalEntry->reference ?? '—' }}</div>
            <div class="col-md-4"><strong>Status:</strong> <span class="badge bg-{{ $journalEntry->status === 'posted' ? 'success' : 'secondary' }}">{{ ucfirst($journalEntry->status) }}</span></div>
        </div>
        @if($journalEntry->description)
        <div><strong>Description:</strong> {{ $journalEntry->description }}</div>
        @endif
    </div>
</div>

<div class="page-card">
    <div class="card-header">Lines</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Account</th>
                        <th>Memo</th>
                        <th class="text-end">Debit</th>
                        <th class="text-end">Credit</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($journalEntry->lines ?? [] as $line)
                    <tr>
                        <td>{{ optional($line->account)->code ?? '—' }} - {{ optional($line->account)->name ?? '—' }}</td>
                        <td>{{ $line->memo ?? '—' }}</td>
                        <td class="text-end">{{ $line->debit > 0 ? '₱' . number_format($line->debit, 2) : '—' }}</td>
                        <td class="text-end">{{ $line->credit > 0 ? '₱' . number_format($line->credit, 2) : '—' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
