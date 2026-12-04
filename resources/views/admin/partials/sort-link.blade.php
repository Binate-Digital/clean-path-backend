{{--
  $label, $column, $action (route url without query) or use request()->url()
--}}
@php
  $currentSort = request('sort');
  $currentDir = request('direction', 'desc');
  $nextDir = ($currentSort === $column && $currentDir === 'asc') ? 'desc' : 'asc';
  $query = array_merge(request()->except(['page']), [
    'sort' => $column,
    'direction' => $nextDir,
  ]);
  $url = ($action ?? request()->url()).'?'.http_build_query($query);
  $arrow = '';
  if ($currentSort === $column) {
    $arrow = $currentDir === 'asc' ? ' ↑' : ' ↓';
  }
@endphp
<a href="{{ $url }}" class="admin-sort-link">{{ $label }}{{ $arrow }}</a>
