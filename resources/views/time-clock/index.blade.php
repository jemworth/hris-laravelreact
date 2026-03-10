<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Time Clock - HRIS</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/hris.css') }}" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100">
    <div class="card shadow-sm" style="max-width: 400px; width: 100%;">
        <div class="card-body p-4">
            <div class="text-center mb-4">
                <i class="bi bi-clock-history display-4 text-primary"></i>
                <h4 class="mt-2">Time Clock</h4>
                <p class="text-muted small">Select employee first, then enter PIN to clock in or out</p>
            </div>

            @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
            @endif

            <form action="{{ route('time-clock.clock-in') }}" method="POST" class="mb-2">
                @csrf
                <div class="mb-3">
                    <label for="employee_id_in" class="form-label">Employee</label>
                    <select name="employee_id" id="employee_id_in" class="form-select form-select-lg @error('employee_id') is-invalid @enderror" required>
                        <option value="">-- Select Employee --</option>
                        @foreach($employees ?? [] as $emp)
                            <option value="{{ $emp->id }}" {{ old('employee_id') == $emp->id ? 'selected' : '' }}>{{ $emp->full_name }} ({{ $emp->employee_id ?? $emp->id }})</option>
                        @endforeach
                    </select>
                    @error('employee_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label for="pin_in" class="form-label">PIN</label>
                    <input type="text" name="pin" id="pin_in" class="form-control form-control-lg text-center @error('pin') is-invalid @enderror" placeholder="Enter PIN" value="{{ old('pin') }}" required autofocus>
                    @error('pin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <button type="submit" class="btn btn-success w-100 btn-lg"><i class="bi bi-box-arrow-in-down-right me-2"></i>Clock In</button>
            </form>

            <form action="{{ route('time-clock.clock-out') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="employee_id_out" class="form-label">Employee</label>
                    <select name="employee_id" id="employee_id_out" class="form-select form-select-lg" required>
                        <option value="">-- Select Employee --</option>
                        @foreach($employees ?? [] as $emp)
                            <option value="{{ $emp->id }}" {{ old('employee_id') == $emp->id ? 'selected' : '' }}>{{ $emp->full_name }} ({{ $emp->employee_id ?? $emp->id }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="pin_out" class="form-label">PIN</label>
                    <input type="text" name="pin" id="pin_out" class="form-control form-control-lg text-center" placeholder="Enter PIN" value="{{ old('pin') }}" required>
                </div>
                <button type="submit" class="btn btn-outline-secondary w-100 btn-lg"><i class="bi bi-box-arrow-up-right me-2"></i>Clock Out</button>
            </form>

            <p class="text-center mt-3 mb-0">
                <a href="{{ route('login') }}" class="text-muted small">Admin Login</a>
            </p>
        </div>
    </div>
</body>
</html>
