@extends('layouts.app')
@section('title', 'Add Role')
@section('page-title', 'Add Role')

@section('content')
<div class="form-card card">
    <div class="card-body">
        <form method="POST" action="{{ route('roles.store') }}" data-no-validate>
            @csrf
            <div class="mb-3">
                <label class="form-label">Role Name <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required placeholder="e.g. manager">
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Permissions</label>
                <div class="border rounded p-3" style="max-height: 400px; overflow-y: auto;">
                    @php $permByName = $permissions->keyBy('name'); @endphp
                    @if(!empty($permissionModules))
                        @foreach($permissionModules as $moduleKey => $permNames)
                            @php $modulePerms = collect($permNames)->map(fn($n) => $permByName->get($n))->filter(); @endphp
                            @if($modulePerms->isNotEmpty())
                            <div class="mb-3">
                                <small class="text-uppercase text-muted fw-bold d-block mb-2">{{ str_replace(['-', '_'], ' ', $moduleKey) }}</small>
                                @foreach($modulePerms as $p)
                                <div class="form-check">
                                    <input type="checkbox" name="permissions[]" value="{{ $p->id }}" id="perm{{ $p->id }}" class="form-check-input" {{ in_array($p->id, old('permissions', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="perm{{ $p->id }}">{{ $p->name }}</label>
                                </div>
                                @endforeach
                            </div>
                            @endif
                        @endforeach
                    @else
                        @foreach($permissions as $p)
                        <div class="form-check">
                            <input type="checkbox" name="permissions[]" value="{{ $p->id }}" id="perm{{ $p->id }}" class="form-check-input" {{ in_array($p->id, old('permissions', [])) ? 'checked' : '' }}>
                            <label class="form-check-label" for="perm{{ $p->id }}">{{ $p->name }}</label>
                        </div>
                        @endforeach
                    @endif
                    @if($permissions->isEmpty())
                    <p class="text-muted mb-0">No permissions yet. Create permissions first from the Permissions page.</p>
                    @endif
                </div>
            </div>
            <div class="mt-3">
                <a href="{{ route('roles.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Back</a>
                <button type="submit" class="btn btn-primary">Save Role</button>
            </div>
        </form>
    </div>
</div>
@endsection
