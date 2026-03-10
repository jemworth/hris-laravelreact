{{-- Per-page selector. Include INSIDE a GET form. Preserves other form inputs. --}}
<label class="form-label mb-0 small text-muted">Per page:</label>
<select name="per_page" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
    @foreach(config('hris.per_page_options', [10, 25, 50, 100]) as $opt)
        <option value="{{ $opt }}" {{ (int)request('per_page', config('hris.per_page', 10)) === (int)$opt ? 'selected' : '' }}>{{ $opt }}</option>
    @endforeach
</select>
