@extends('admin.layouts.app')

@section('title', 'Documents — Clean Pathways Admin')
@section('nav', 'documents')
@section('heading', 'Portal Documents')

@section('content')
  <div class="admin-panel-card admin-dt">
    @include('admin.partials.datatable-toolbar', [
      'action' => route('admin.documents.index'),
      'searchPlaceholder' => 'Search title, category, filename…',
      'filters' => [
        ['name'=>'status','label'=>'Status','value'=>request('status','all'),'options'=>collect(['all'=>'All statuses'])->merge(collect($statuses)->mapWithKeys(fn($s)=>[$s=>str_replace('_',' ',$s)]))->all()],
      ],
    ])
    <div class="admin-dt-wrap"><table class="admin-table admin-dt-table">
      <thead><tr>
        <th>@include('admin.partials.sort-link',['label'=>'ID','column'=>'id'])</th>
        <th>User</th>
        <th>@include('admin.partials.sort-link',['label'=>'Title','column'=>'title'])</th>
        <th>Category</th>
        <th>@include('admin.partials.sort-link',['label'=>'Status','column'=>'status'])</th>
        <th>Size</th>
        <th>@include('admin.partials.sort-link',['label'=>'Created','column'=>'created_at'])</th>
        <th></th>
      </tr></thead>
      <tbody>
      @forelse($documents as $doc)
        <tr>
          <td>{{ $doc->id }}</td>
          <td>{{ $doc->user?->full_name ?: $doc->user?->name ?: '—' }}</td>
          <td>{{ $doc->title }}</td>
          <td>{{ $doc->category }}</td>
          <td><span class="admin-badge">{{ $doc->status }}</span></td>
          <td>{{ $doc->size_bytes ? number_format($doc->size_bytes/1024,1).' KB' : '—' }}</td>
          <td>{{ optional($doc->created_at)->diffForHumans() }}</td>
          <td><a class="admin-link" href="{{ route('admin.documents.show', $doc) }}">View</a></td>
        </tr>
      @empty
        <tr><td colspan="8" class="admin-dt-empty">No documents found.</td></tr>
      @endforelse
      </tbody>
    </table></div>
    @include('admin.partials.datatable-meta', ['paginator'=>$documents])
  </div>
@endsection
