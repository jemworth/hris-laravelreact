@extends('layouts.app')
@section('title', 'Edit Profile')
@section('page-title', 'Edit Profile')

@section('content')
<div class="form-card card">
    <div class="card-body">
        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="avatar" class="form-label">Profile Photo</label>
                <div class="d-flex align-items-center gap-3 mb-2">
                    @if($user->photo_url)
                        <img src="{{ asset('storage/' . $user->photo_url) }}" alt="Avatar" class="rounded-circle object-fit-cover" style="width: 64px; height: 64px;">
                    @else
                        <span class="rounded-circle bg-secondary d-flex align-items-center justify-content-center text-white" style="width: 64px; height: 64px;"><i class="bi bi-person fs-4"></i></span>
                    @endif
                    <div>
                        <input type="file" name="avatar" id="avatar" class="form-control form-control-sm @error('avatar') is-invalid @enderror" accept="image/jpeg,image/jpg,image/png,image/gif,image/webp">
                        <small class="text-muted">Max 2MB. JPG, PNG, GIF, WebP.</small>
                    </div>
                </div>
                @error('avatar')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name ?? $user->full_name) }}">
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}">
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div>
                <button type="submit" class="btn btn-primary">Save Changes</button>
                <a href="{{ route('profile.show') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
