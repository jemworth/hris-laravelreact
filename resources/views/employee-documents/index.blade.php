@extends('layouts.app')
@section('title', 'Employee Documents')
@section('page-title', 'Documents - ' . $employee->full_name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('employees.index') }}">Employees</a></li>
            <li class="breadcrumb-item"><a href="{{ route('employees.show', $employee) }}">{{ $employee->full_name }}</a></li>
            <li class="breadcrumb-item active">Documents</li>
        </ol>
    </nav>
    <a href="{{ route('employees.documents.create', $employee) }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Add Document</a>
</div>

<div class="page-card">
    <div class="card-header">Documents</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Type</th>
                        <th>Name</th>
                        <th>Issue Date</th>
                        <th>Expiry Date</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($documents as $doc)
                    <tr class="{{ $documentService->isExpired($doc) ? 'table-danger' : ($documentService->isExpiringSoon($doc) ? 'table-warning' : '') }}">
                        <td>{{ $doc->type }}</td>
                        <td>{{ $doc->name }}</td>
                        <td>{{ optional($doc->issue_date)->format('M d, Y') ?? '—' }}</td>
                        <td>
                            {{ optional($doc->expiry_date)->format('M d, Y') ?? '—' }}
                            @if($documentService->isExpiringSoon($doc))
                                <span class="badge bg-warning text-dark ms-1">Expiring soon</span>
                            @elseif($documentService->isExpired($doc))
                                <span class="badge bg-danger ms-1">Expired</span>
                            @endif
                        </td>
                        <td>
                            @if($documentService->isExpired($doc))
                                <span class="badge bg-danger">Expired</span>
                            @elseif($documentService->isExpiringSoon($doc))
                                <span class="badge bg-warning text-dark">Expiring in 30 days</span>
                            @else
                                <span class="badge bg-success">Valid</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('employees.documents.download', [$employee, $doc]) }}" class="btn btn-sm btn-outline-primary" title="Download"><i class="bi bi-download"></i></a>
                            <a href="{{ route('employees.documents.edit', [$employee, $doc]) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('employees.documents.destroy', [$employee, $doc]) }}" method="POST" class="d-inline" data-confirm="Delete this document?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">No documents yet. <a href="{{ route('employees.documents.create', $employee) }}">Add one</a>.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
