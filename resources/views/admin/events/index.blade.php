@extends('admin.layouts.app')

@section('title', 'Events — Clean Pathways Admin')
@section('nav', 'events')
@section('heading', 'Events')

@section('content')
  <div style="margin-bottom:14px;"><a href="{{ route('admin.events.create') }}" class="btn btn-accent">Add event</a></div>
  <div class="admin-panel-card admin-dt">
    @include('admin.partials.datatable-toolbar', [
      'action' => route('admin.events.index'),
      'searchPlaceholder' => 'Search title, location, partner…',
      'filters' => [
        ['name'=>'is_active','label'=>'Active','value'=>request('is_active','all'),'options'=>['all'=>'All','1'=>'Active','0'=>'Inactive']],
        ['name'=>'is_mandatory_for_students','label'=>'Mandatory','value'=>request('is_mandatory_for_students','all'),'options'=>['all'=>'All','1'=>'Mandatory','0'=>'Optional']],
      ],
    ])
    <div class="admin-dt-wrap"><table class="admin-table admin-dt-table">
      <thead><tr>
        <th>@include('admin.partials.sort-link',['label'=>'ID','column'=>'id'])</th>
        <th>@include('admin.partials.sort-link',['label'=>'Title','column'=>'title'])</th>
        <th>@include('admin.partials.sort-link',['label'=>'Date','column'=>'event_date'])</th>
        <th>Location</th><th>RSVPs</th><th>Active</th><th></th>
      </tr></thead>
      <tbody>
      @forelse($events as $event)
        <tr>
          <td>{{ $event->id }}</td>
          <td>{{ $event->title }}</td>
          <td>{{ optional($event->event_date)->toDayDateTimeString() ?? '—' }}</td>
          <td>{{ $event->location_label ?: '—' }}</td>
          <td>{{ $event->rsvps_count }}</td>
          <td>{{ $event->is_active ? 'Yes' : 'No' }}</td>
          <td><a class="admin-link" href="{{ route('admin.events.show', $event) }}">View</a></td>
        </tr>
      @empty
        <tr><td colspan="7" class="admin-dt-empty">No events found.</td></tr>
      @endforelse
      </tbody>
    </table></div>
    @include('admin.partials.datatable-meta', ['paginator'=>$events])
  </div>
@endsection
