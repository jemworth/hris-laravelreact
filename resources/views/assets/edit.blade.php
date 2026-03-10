@extends('layouts.app')
@section('title', 'Edit Asset')
@section('page-title', 'Edit Asset')

@section('content')
<div class="form-card card">
    <div class="card-body">
        <form action="{{ route('assets.update', $asset) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $asset->name) }}" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="category_id" class="form-label">Category</label>
                <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror">
                    <option value="">— Select —</option>
                    @foreach($categories as $c)
                    <option value="{{ $c->id }}" {{ old('category_id', $asset->category_id) == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
                @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="serial_number" class="form-label">Serial Number</label>
                <input type="text" name="serial_number" id="serial_number" class="form-control @error('serial_number') is-invalid @enderror" value="{{ old('serial_number', $asset->serial_number) }}">
                @error('serial_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="assigned_employee_id" class="form-label">Assigned Employee</label>
                <select name="assigned_employee_id" id="assigned_employee_id" class="form-select @error('assigned_employee_id') is-invalid @enderror">
                    <option value="">— None —</option>
                    @foreach($employees as $e)
                    <option value="{{ $e->id }}" {{ old('assigned_employee_id', $asset->assigned_employee_id) == $e->id ? 'selected' : '' }}>{{ $e->full_name }}</option>
                    @endforeach
                </select>
                @error('assigned_employee_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="purchase_date" class="form-label">Purchase Date</label>
                <input type="date" name="purchase_date" id="purchase_date" class="form-control @error('purchase_date') is-invalid @enderror" value="{{ old('purchase_date', optional($asset->purchase_date)->format('Y-m-d')) }}">
                @error('purchase_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-select @error('status') is-invalid @enderror">
                    <option value="available" {{ old('status', $asset->status) === 'available' ? 'selected' : '' }}>Available</option>
                    <option value="assigned" {{ old('status', $asset->status) === 'assigned' ? 'selected' : '' }}>Assigned</option>
                    <option value="maintenance" {{ old('status', $asset->status) === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                    <option value="retired" {{ old('status', $asset->status) === 'retired' ? 'selected' : '' }}>Retired</option>
                </select>
                @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div>
                <button type="submit" class="btn btn-primary">Update Asset</button>
                <a href="{{ route('assets.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
