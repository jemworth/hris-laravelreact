<form action="{{ $action }}" method="GET" class="toolbar-filters d-flex gap-2 flex-wrap align-items-end mb-3">
    <div>
        <label class="form-label small">Start Date</label>
        <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}" style="max-width: 160px;">
    </div>
    <div>
        <label class="form-label small">End Date</label>
        <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}" style="max-width: 160px;">
    </div>
    <div>
        <label class="form-label small">Department</label>
        <select name="department_id" class="form-select" style="max-width: 200px;">
            <option value="">All Departments</option>
            @foreach($departments ?? [] as $dept)
                <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <button type="submit" class="btn btn-outline-secondary"><i class="bi bi-filter me-1"></i>Apply</button>
    </div>
</form>
