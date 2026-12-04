@extends('admin.layouts.app')

@section('title', 'Board Meetings — Clean Pathways Admin')
@section('nav', 'board-meetings')
@section('heading', 'Board Meetings')

@section('content')
  <div class="admin-panel-card admin-dt">
    @include('admin.partials.datatable-toolbar', [
      'action' => route('admin.board-meetings.index'),
      'searchPlaceholder' => 'Search title, agenda, channel…',
      'filters' => [['name'=>'is_active','label'=>'Active','value'=>request('is_active','all'),'options'=>['all'=>'All','1'=>'Active','0'=>'Inactive']]],
    ])
    <div class="admin-dt-wrap"><table class="admin-table admin-dt-table">
      <thead><tr>
        <th>@include('admin.partials.sort-link',['label'=>'ID','column'=>'id'])</th>
        <th>@include('admin.partials.sort-link',['label'=>'Title','column'=>'title'])</th>
        <th>@include('admin.partials.sort-link',['label'=>'Scheduled','column'=>'scheduled_at'])</th>
        <th>Provider</th><th>Active</th><th></th>
      </tr></thead>
      <tbody>
      @forelse($meetings as $m)
        <tr>
          <td>{{ $m->id }}</td>
          <td>{{ $m->title }}</td>
          <td>{{ optional($m->scheduled_at)->toDayDateTimeString() ?? '—' }}</td>
          <td>{{ $m->video_provider ?: '—' }}</td>
          <td>{{ $m->is_active ? 'Yes' : 'No' }}</td>
          <td><a class="admin-link" href="{{ route('admin.board-meetings.show', $m) }}">View</a></td>
        </tr>
      @empty
        <tr><td colspan="6" class="admin-dt-empty">No meetings found.</td></tr>
      @endforelse
      </tbody>
    </table></div>
    @include('admin.partials.datatable-meta', ['paginator'=>$meetings])
  </div>
@endsection
