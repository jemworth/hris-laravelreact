@extends('layouts.app')
@section('title', 'Edit Leave Balance')
@section('page-title', 'Edit Leave Balance')

@section('content')
<div class="form-card card">
    <div class="card-body">
        <p class="text-muted mb-3">{{ optional($leaveBalance->employee)->full_name }} — {{ optional($leaveBalance->leaveType)->name }} ({{ $leaveBalance->year }})</p>
        <form action="{{ route('leave-balances.update', $leaveBalance) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="entitled" class="form-label">Entitled <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" name="entitled" id="entitled" class="form-control @error('entitled') is-invalid @enderror" value="{{ old('entitled', $leaveBalance->entitled) }}" required min="0">
                    @error('entitled')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="used" class="form-label">Used <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" name="used" id="used" class="form-control @error('used') is-invalid @enderror" value="{{ old('used', $leaveBalance->used) }}" required min="0">
                    @error('used')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="balance" class="form-label">Balance <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" name="balance" id="balance" class="form-control @error('balance') is-invalid @enderror" value="{{ old('balance', $leaveBalance->balance) }}" required min="0">
                    @error('balance')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="carried_over" class="form-label">Carried Over</label>
                    <input type="number" step="0.01" name="carried_over" id="carried_over" class="form-control @error('carried_over') is-invalid @enderror" value="{{ old('carried_over', $leaveBalance->carried_over ?? 0) }}" min="0">
                    @error('carried_over')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div>
                <button type="submit" class="btn btn-primary">Update Balance</button>
                <a href="{{ route('leave-balances.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
