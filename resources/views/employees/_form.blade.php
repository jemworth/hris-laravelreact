<div class="row g-3">
    <div class="col-12">
        <label for="photo" class="form-label">Photo</label>
        <div class="d-flex align-items-center gap-3">
            @if(optional($employee)->photo_path)
                <img src="{{ asset('storage/' . $employee->photo_path) }}" alt="Photo" class="rounded object-fit-cover" style="width: 80px; height: 80px;">
            @else
                <span class="rounded bg-secondary d-flex align-items-center justify-content-center text-white" style="width: 80px; height: 80px;"><i class="bi bi-person fs-2"></i></span>
            @endif
            <div>
                <input type="file" name="photo" id="photo" class="form-control form-control-sm @error('photo') is-invalid @enderror" accept="image/jpeg,image/jpg,image/png,image/gif,image/webp">
                <small class="text-muted">Max 2MB. JPG, PNG, GIF, WebP.</small>
            </div>
        </div>
        @error('photo')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="employee_id" class="form-label">Employee ID <span class="text-danger">*</span></label>
        <input type="text" name="employee_id" id="employee_id" class="form-control @error('employee_id') is-invalid @enderror" value="{{ old('employee_id', optional($employee)->employee_id ?? null) }}" required>
        @error('employee_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
        <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', optional($employee)->email ?? null) }}" required>
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="first_name" class="form-label">First Name <span class="text-danger">*</span></label>
        <input type="text" name="first_name" id="first_name" class="form-control @error('first_name') is-invalid @enderror" value="{{ old('first_name', optional($employee)->first_name ?? null) }}" required>
        @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="last_name" class="form-label">Last Name <span class="text-danger">*</span></label>
        <input type="text" name="last_name" id="last_name" class="form-control @error('last_name') is-invalid @enderror" value="{{ old('last_name', optional($employee)->last_name ?? null) }}" required>
        @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="middle_name" class="form-label">Middle Name</label>
        <input type="text" name="middle_name" id="middle_name" class="form-control @error('middle_name') is-invalid @enderror" value="{{ old('middle_name', optional($employee)->middle_name ?? null) }}">
        @error('middle_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="department_id" class="form-label">Department</label>
        <select name="department_id" id="department_id" class="form-select @error('department_id') is-invalid @enderror">
            <option value="">— Select —</option>
            @foreach($departments ?? [] as $dept)
                <option value="{{ $dept->id }}" {{ old('department_id', optional($employee)->department_id ?? null) == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
            @endforeach
        </select>
        @error('department_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="position_id" class="form-label">Position</label>
        <select name="position_id" id="position_id" class="form-select @error('position_id') is-invalid @enderror">
            <option value="">— Select —</option>
            @foreach($positions ?? [] as $pos)
                <option value="{{ $pos->id }}" {{ old('position_id', optional($employee)->position_id ?? null) == $pos->id ? 'selected' : '' }}>{{ $pos->name }}</option>
            @endforeach
        </select>
        @error('position_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="shift_id" class="form-label">Shift</label>
        <select name="shift_id" id="shift_id" class="form-select @error('shift_id') is-invalid @enderror">
            <option value="">— Select —</option>
            @foreach($shifts ?? [] as $shift)
                <option value="{{ $shift->id }}" {{ old('shift_id', optional($employee)->shift_id ?? null) == $shift->id ? 'selected' : '' }}>{{ $shift->name }}</option>
            @endforeach
        </select>
        @error('shift_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="monthly_salary" class="form-label">Monthly Salary</label>
        <input type="number" step="0.01" name="monthly_salary" id="monthly_salary" class="form-control @error('monthly_salary') is-invalid @enderror" value="{{ old('monthly_salary', optional($employee)->monthly_salary ?? null) }}">
        @error('monthly_salary')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="employment_status" class="form-label">Employment Status</label>
        <select name="employment_status" id="employment_status" class="form-select @error('employment_status') is-invalid @enderror">
            <option value="">— Select —</option>
            <option value="active" {{ old('employment_status', optional($employee)->employment_status ?? null) == 'active' ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ old('employment_status', optional($employee)->employment_status ?? null) == 'inactive' ? 'selected' : '' }}>Inactive</option>
            <option value="resigned" {{ old('employment_status', optional($employee)->employment_status ?? null) == 'resigned' ? 'selected' : '' }}>Resigned</option>
        </select>
        @error('employment_status')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label for="address" class="form-label">Address</label>
        <textarea name="address" id="address" class="form-control @error('address') is-invalid @enderror" rows="2">{{ old('address', optional($employee)->address ?? null) }}</textarea>
        @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <hr class="my-3">
        <h6 class="mb-3">Login Account</h6>
        @if(optional($employee)->user_id)
            <div class="alert alert-info py-2 mb-0">
                <i class="bi bi-check-circle me-2"></i>This employee has a login account. Username: <strong>{{ optional($employee->user)->username ?? '—' }}</strong>
            </div>
        @else
            <div class="form-check mb-2">
                <input type="checkbox" name="create_login" id="create_login" class="form-check-input" value="1" {{ old('create_login') ? 'checked' : '' }}>
                <label class="form-check-label" for="create_login">Create login account for this employee</label>
            </div>
            <div id="login-password-fields" class="row g-2 {{ old('create_login') ? '' : 'd-none' }}">
                <div class="col-md-6">
                    <label for="login_password" class="form-label">Password</label>
                    <input type="password" name="login_password" id="login_password" class="form-control @error('login_password') is-invalid @enderror" minlength="6">
                    @error('login_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label for="login_password_confirmation" class="form-label">Confirm Password</label>
                    <input type="password" name="login_password_confirmation" id="login_password_confirmation" class="form-control">
                </div>
                <div class="col-12">
                    <small class="text-muted">Username will be the Employee ID. Employee can change password after first login.</small>
                </div>
            </div>
        @endif
    </div>
</div>
