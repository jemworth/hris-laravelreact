{{--
  Search input for listing filters. Include inside a GET form.
  Usage: @include('partials.search-input')
  Or: @include('partials.search-input', ['placeholder' => 'Search employees...'])
--}}
<input type="text" name="search" value="{{ request('search') }}" class="form-control search-form-input" placeholder="{{ $placeholder ?? 'Search...' }}">
<button type="submit" class="btn btn-outline-secondary"><i class="bi bi-search"></i></button>
