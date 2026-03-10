{{--
  Sortable table header.
  Usage: @include('partials.sortable-th', ['column' => 'last_name', 'label' => 'Name', 'sortable' => true])
  Or: @include('partials.sortable-th', ['column' => 'name', 'label' => 'Name'])
--}}
@php
    $column = $column ?? 'name';
    $label = $label ?? ucfirst(str_replace('_', ' ', $column));
    $sortable = $sortable ?? true;
    $currentSort = request('sort_by');
    $currentOrder = request('sort_order', 'asc');
    $query = request()->except(['sort_by', 'sort_order']);
    $query['sort_by'] = $column;
    $query['sort_order'] = ($currentSort === $column && $currentOrder === 'asc') ? 'desc' : 'asc';
    $url = request()->url() . '?' . http_build_query($query);
@endphp
@if($sortable)
<th>
    <a href="{{ $url }}" class="text-decoration-none text-dark d-flex align-items-center gap-1">
        {{ $label }}
        @if($currentSort === $column)
            <i class="bi bi-chevron-{{ $currentOrder === 'asc' ? 'up' : 'down' }} small"></i>
        @else
            <i class="bi bi-chevron-expand text-muted small"></i>
        @endif
    </a>
</th>
@else
<th>{{ $label }}</th>
@endif
