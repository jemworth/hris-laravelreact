@extends('layouts.app')
@section('title', 'Permissions')
@section('page-title', 'Roles & Permissions')

@section('content')
<div class="page-toolbar mb-3">
    <div class="d-flex flex-wrap gap-2 align-items-center">
        <a href="{{ route('roles.index') }}" class="btn btn-outline-primary"><i class="bi bi-shield-lock me-1"></i> Roles</a>
        <a href="{{ route('permissions.index') }}" class="btn btn-primary"><i class="bi bi-key me-1"></i> Permissions</a>
    </div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal"><i class="bi bi-plus-lg me-1"></i> Add Permission</button>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif
@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="page-card card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
            <tr>
                <th>Permission</th>
                <th>Roles</th>
                <th>Actions</th>
            </tr>
        </thead>
            <tbody>
                @foreach($permissions as $p)
                <tr>
                    <td><code>{{ $p->name }}</code></td>
                    <td>
                        @forelse($p->roles as $r)
                            <span class="badge bg-primary me-1">{{ ucfirst($r->name) }}</span>
                        @empty
                            <span class="text-muted">None</span>
                        @endforelse
                    </td>
                    <td>
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editModal" data-url="{{ route('permissions.update', $p) }}" data-name="{{ $p->name }}" title="Edit"><i class="bi bi-pencil"></i></button>
                        <form action="{{ route('permissions.destroy', $p) }}" method="POST" class="d-inline" data-confirm="Delete this permission?">@csrf @method('DELETE')<button type="submit" class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button></form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<div class="page-pagination">{{ $permissions->links() }}</div>

<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="{{ route('permissions.store') }}" data-no-validate>@csrf
            <div class="modal-header"><h5 class="modal-title">Add Permission</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-2"><label class="form-label">Name <span class="text-danger">*</span></label><input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required placeholder="e.g. manage users"></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button><button type="submit" class="btn btn-primary">Save</button></div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="" id="editPermissionForm" data-no-validate>@csrf @method('PUT')
            <div class="modal-header"><h5 class="modal-title">Edit Permission</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-2"><label class="form-label">Name <span class="text-danger">*</span></label><input type="text" name="name" id="editName" class="form-control" required></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button><button type="submit" class="btn btn-primary">Update</button></div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
(function() {
    var modal = document.getElementById('editModal');
    if (modal) {
        modal.addEventListener('show.bs.modal', function(e) {
            var b = e.relatedTarget;
            if (!b) return;
            document.getElementById('editPermissionForm').action = b.dataset.url;
            document.getElementById('editName').value = b.dataset.name;
        });
    }
})();
</script>
@endpush
@endsection
