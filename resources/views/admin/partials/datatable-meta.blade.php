@php
  /** @var \Illuminate\Contracts\Pagination\LengthAwarePaginator $paginator */
@endphp
<div class="admin-dt-meta">
  <span>
    Showing
    <strong>{{ $paginator->firstItem() ?? 0 }}</strong>–<strong>{{ $paginator->lastItem() ?? 0 }}</strong>
    of <strong>{{ number_format($paginator->total()) }}</strong>
  </span>
  <div>
    {{ $paginator->onEachSide(1)->links('vendor.pagination.admin') }}
  </div>
</div>
