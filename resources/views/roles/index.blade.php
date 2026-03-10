@extends('layouts.app')
@section('title', 'Roles & Permissions')
@section('page-title', 'Roles & Permissions')

@section('content')
<div class="page-toolbar mb-3">
    <div class="d-flex flex-wrap gap-2 align-items-center">
        <a href="{{ route('roles.index') }}" class="btn btn-primary"><i class="bi bi-shield-lock me-1"></i> Roles</a>
        <a href="{{ route('permissions.index') }}" class="btn btn-outline-secondary"><i class="bi bi-key me-1"></i> Permissions</a>
        <a href="{{ route('roles.create') }}" class="btn btn-outline-primary"><i class="bi bi-plus-lg me-1"></i> Add Role</a>
    </div>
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

<form method="POST" action="{{ route('roles.sync-permissions') }}" id="rolesPermissionsForm" data-no-validate>
    @csrf
    <div class="card page-card overflow-hidden">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span><i class="bi bi-grid-3x3-gap me-2"></i>Assign permissions to roles — check/uncheck and click Save</span>
            <button type="submit" class="btn btn-success"><i class="bi bi-check2-square me-1"></i> Save Permissions</button>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0 roles-permissions-matrix">
                <thead class="table-light sticky-top">
                    <tr>
                        <th class="permission-col">Permission</th>
                        @foreach($roles as $role)
                        <th class="text-center role-col">
                            <div class="d-flex flex-column align-items-center gap-1">
                                <span class="badge bg-primary">{{ ucfirst($role->name) }}</span>
                                <label class="small text-muted mb-0 cursor-pointer">
                                    <input type="checkbox" class="form-check-input role-select-all" data-role-id="{{ $role->id }}" title="Select all"> All
                                </label>
                            </div>
                        </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @php $permByName = $permissions->keyBy('name'); @endphp
                    @foreach($permissionModules ?? [] as $moduleKey => $permNames)
                        @php $modulePerms = collect($permNames)->map(fn($n) => $permByName->get($n))->filter(); @endphp
                        @if($modulePerms->isNotEmpty())
                        <tr class="module-header">
                            <td colspan="{{ count($roles) + 1 }}" class="bg-light fw-semibold text-uppercase small py-2">
                                <i class="bi bi-folder2 me-1"></i>{{ str_replace(['-', '_'], ' ', $moduleKey) }}
                                <span class="badge bg-secondary ms-2">{{ $modulePerms->count() }}</span>
                            </td>
                        </tr>
                        @foreach($modulePerms as $p)
                        <tr>
                            <td class="permission-col">
                                <label class="mb-0 small">{{ $p->name }}</label>
                            </td>
                            @foreach($roles as $role)
                            <td class="text-center role-col">
                                <input type="checkbox"
                                    name="roles[{{ $role->id }}][]"
                                    value="{{ $p->id }}"
                                    class="form-check-input role-perm-checkbox"
                                    data-role-id="{{ $role->id }}"
                                    {{ in_array($p->id, $rolePermIds[$role->id] ?? []) ? 'checked' : '' }}>
                            </td>
                            @endforeach
                        </tr>
                        @endforeach
                        @endif
                    @endforeach
                    @if(empty($permissionModules))
                        @foreach($permissions as $p)
                        <tr>
                            <td class="permission-col"><label class="mb-0 small">{{ $p->name }}</label></td>
                            @foreach($roles as $role)
                            <td class="text-center">
                                <input type="checkbox" name="roles[{{ $role->id }}][]" value="{{ $p->id }}" class="form-check-input"
                                    {{ in_array($p->id, $rolePermIds[$role->id] ?? []) ? 'checked' : '' }}>
                            </td>
                            @endforeach
                        </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
        <div class="card-footer d-flex justify-content-between align-items-center">
            <small class="text-muted">{{ count($permissions) }} permissions × {{ count($roles) }} roles</small>
            <button type="submit" class="btn btn-success"><i class="bi bi-check2-square me-1"></i> Save Permissions</button>
        </div>
    </div>
</form>

<div class="card page-card mt-4">
    <div class="card-header">Roles</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-sm mb-0">
                <thead><tr><th>Role</th><th>Permission count</th><th>Actions</th></tr></thead>
                <tbody>
                    @foreach($roles as $role)
                    <tr>
                        <td><span class="badge bg-primary">{{ ucfirst($role->name) }}</span></td>
                        <td>{{ $role->permissions->count() }} permissions</td>
                        <td>
                            <a href="{{ route('roles.edit', $role) }}" class="btn btn-sm btn-outline-secondary" title="Edit role"><i class="bi bi-pencil"></i></a>
                            @if(!in_array($role->name, ['admin', 'hr', 'employee']))
                            <form action="{{ route('roles.destroy', $role) }}" method="POST" class="d-inline" data-confirm="Delete this role?">@csrf @method('DELETE')<button type="submit" class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button></form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('styles')
<link href="{{ asset('css/roles-permissions.css') }}" rel="stylesheet">
@endpush
@push('scripts')
<script src="{{ asset('js/roles-permissions.js') }}"></script>
@endpush
@endsection
