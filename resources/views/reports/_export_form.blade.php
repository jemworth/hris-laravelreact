<form action="{{ route('reports.export-csv') }}" method="GET" class="d-inline">
    @foreach(request()->except('report') as $key => $val)
        @if($val)
            <input type="hidden" name="{{ $key }}" value="{{ $val }}">
        @endif
    @endforeach
    <input type="hidden" name="report" value="{{ $report }}">
    <button type="submit" class="btn btn-outline-success btn-sm"><i class="bi bi-download me-1"></i>Export CSV</button>
</form>
