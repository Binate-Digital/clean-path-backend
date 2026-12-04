{{--
  Expected:
  - $action (string URL)
  - $searchPlaceholder (optional)
  - $filters (optional array of [name, label, options[value=>label], value])
  - $preserve (optional hidden fields as name=>value)
--}}
@php
  $searchPlaceholder = $searchPlaceholder ?? 'Search…';
  $filters = $filters ?? [];
  $preserve = $preserve ?? [];
  $q = request('q', '');
  $perPage = (int) request('per_page', 25);
@endphp

<form method="GET" action="{{ $action }}" class="admin-dt-toolbar" id="adminDtToolbar">
  @foreach ($preserve as $name => $value)
    @if ($value !== null && $value !== '')
      <input type="hidden" name="{{ $name }}" value="{{ $value }}">
    @endif
  @endforeach

  <div class="admin-dt-search">
    <label class="sr-only" for="adminDtSearch">Search</label>
    <input id="adminDtSearch" type="search" name="q" value="{{ $q }}" class="form-control" placeholder="{{ $searchPlaceholder }}" autocomplete="off">
  </div>

  @foreach ($filters as $filter)
    <div class="admin-dt-filter">
      <label class="sr-only" for="filter-{{ $filter['name'] }}">{{ $filter['label'] }}</label>
      <select id="filter-{{ $filter['name'] }}" name="{{ $filter['name'] }}" class="form-control">
        @foreach ($filter['options'] as $value => $label)
          <option value="{{ $value }}" @selected((string) ($filter['value'] ?? request($filter['name'], 'all')) === (string) $value)>{{ $label }}</option>
        @endforeach
      </select>
    </div>
  @endforeach

  <div class="admin-dt-filter">
    <label class="sr-only" for="adminDtPerPage">Per page</label>
    <select id="adminDtPerPage" name="per_page" class="form-control">
      @foreach ([10, 25, 50, 100] as $n)
        <option value="{{ $n }}" @selected($perPage === $n)>{{ $n }} / page</option>
      @endforeach
    </select>
  </div>

  <div class="admin-dt-actions">
    <button type="submit" class="btn btn-accent">Apply</button>
    <a href="{{ $action }}" class="btn" style="background:#fff;border:1px solid var(--border-color);color:var(--text-body);">Reset</a>
  </div>
</form>
