@extends('admin.layouts.app')

@section('title', 'Church Feeds — Clean Pathways Admin')
@section('nav', 'church-feeds')
@section('heading', 'Church Feeds')

@section('content')
  <div class="admin-panel-card admin-dt" style="margin-bottom:16px;">
    <h2>Sources</h2>
    <div class="admin-dt-wrap"><table class="admin-table admin-dt-table">
      <thead><tr><th>Slug</th><th>Name</th><th>Location</th><th>Type</th><th>Items</th></tr></thead>
      <tbody>
      @forelse($sources as $source)
        <tr>
          <td><code>{{ $source->slug }}</code></td>
          <td>{{ $source->name }}</td>
          <td>{{ $source->location }}</td>
          <td>{{ $source->feed_type }}</td>
          <td>{{ $source->items_count }}</td>
        </tr>
      @empty
        <tr><td colspan="5" class="admin-dt-empty">No sources.</td></tr>
      @endforelse
      </tbody>
    </table></div>
    @include('admin.partials.datatable-meta', ['paginator'=>$sources])
  </div>
  <div class="admin-panel-card admin-dt">
    <h2>Feed items</h2>
    @include('admin.partials.datatable-toolbar', [
      'action' => route('admin.church-feeds.index'),
      'searchPlaceholder' => 'Search title, speaker, series…',
      'filters' => [
        ['name'=>'church_slug','label'=>'Church','value'=>request('church_slug','all'),'options'=>collect(['all'=>'All churches'])->merge($churchSlugs->mapWithKeys(fn($c)=>[$c->slug=>$c->name]))->all()],
      ],
    ])
    <div class="admin-dt-wrap"><table class="admin-table admin-dt-table">
      <thead><tr>
        <th>@include('admin.partials.sort-link',['label'=>'ID','column'=>'id'])</th>
        <th>Church</th>
        <th>@include('admin.partials.sort-link',['label'=>'Title','column'=>'title'])</th>
        <th>Speaker</th>
        <th>@include('admin.partials.sort-link',['label'=>'Published','column'=>'published_at'])</th>
      </tr></thead>
      <tbody>
      @forelse($items as $item)
        <tr>
          <td>{{ $item->id }}</td>
          <td>{{ $item->source?->name ?: $item->church_slug }}</td>
          <td>{{ $item->title }}</td>
          <td>{{ $item->speaker ?: '—' }}</td>
          <td>{{ optional($item->published_at)->toFormattedDateString() ?? ($item->published_label ?: '—') }}</td>
        </tr>
      @empty
        <tr><td colspan="5" class="admin-dt-empty">No feed items found.</td></tr>
      @endforelse
      </tbody>
    </table></div>
    @include('admin.partials.datatable-meta', ['paginator'=>$items])
  </div>
@endsection
