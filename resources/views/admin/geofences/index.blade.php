@extends('admin.layouts.app')

@section('title', 'Geofences — Clean Pathways Admin')
@section('nav', 'geofences')
@section('heading', 'Geofence Destinations')

@section('content')
  <div class="admin-panel-card admin-dt">
    @include('admin.partials.datatable-toolbar', [
      'action' => route('admin.geofences.index'),
      'searchPlaceholder' => 'Search name, category…',
      'filters' => [['name'=>'is_authorized','label'=>'Authorized','value'=>request('is_authorized','all'),'options'=>['all'=>'All','1'=>'Authorized','0'=>'Unauthorized']]],
    ])
    <div class="admin-dt-wrap"><table class="admin-table admin-dt-table">
      <thead><tr>
        <th>@include('admin.partials.sort-link',['label'=>'ID','column'=>'id'])</th>
        <th>User</th>
        <th>@include('admin.partials.sort-link',['label'=>'Name','column'=>'name'])</th>
        <th>Category</th><th>Authorized</th><th>Coords</th>
      </tr></thead>
      <tbody>
      @forelse($geofences as $g)
        <tr>
          <td>{{ $g->id }}</td>
          <td>{{ $g->user?->full_name ?: $g->user?->email ?: '—' }}</td>
          <td>{{ $g->name }}</td>
          <td>{{ $g->category ?: '—' }}</td>
          <td>{{ $g->is_authorized ? 'Yes' : 'No' }}</td>
          <td>{{ $g->latitude }}, {{ $g->longitude }}</td>
        </tr>
      @empty
        <tr><td colspan="6" class="admin-dt-empty">No geofences found.</td></tr>
      @endforelse
      </tbody>
    </table></div>
    @include('admin.partials.datatable-meta', ['paginator'=>$geofences])
  </div>
@endsection
