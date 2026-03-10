{{--
  Pagination wrapper - always shows "Showing X to Y of Z" and pagination links.
  Usage: @include('partials.pagination', ['paginator' => $items])
  Optional: @include('partials.pagination', ['paginator' => $items, 'class' => 'mt-3'])
--}}
@php
    $paginator = $paginator ?? null;
    $class = $class ?? '';
@endphp
@if($paginator)
<div class="page-pagination d-flex flex-wrap align-items-center justify-content-between gap-2 {{ $class }}">
    <div class="text-muted small">
        @if($paginator->total() > 0)
            Showing {{ $paginator->firstItem() }} to {{ $paginator->lastItem() }} of {{ $paginator->total() }} results
        @else
            No results
        @endif
    </div>
    <div>
        {{ $paginator->withQueryString()->links() }}
    </div>
</div>
@endif
