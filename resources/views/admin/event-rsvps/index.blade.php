@extends('admin.layouts.app')

@section('title', 'Event RSVPs — Clean Pathways Admin')
@section('nav', 'event-rsvps')
@section('heading', 'Event RSVPs')

@section('content')
  <div class="admin-panel-card admin-dt">
    @include('admin.partials.datatable-toolbar', [
      'action' => route('admin.event-rsvps.index'),
      'searchPlaceholder' => 'Search name, email, phone…',
      'filters' => [
        ['name'=>'event_id','label'=>'Event','value'=>request('event_id','all'),'options'=>collect(['all'=>'All events'])->merge($events->mapWithKeys(fn($e)=>[(string)$e->id => $e->title]))->all()],
      ],
    ])
    <div class="admin-dt-wrap"><table class="admin-table admin-dt-table">
      <thead><tr>
        <th>@include('admin.partials.sort-link',['label'=>'ID','column'=>'id'])</th>
        <th>Event</th>
        <th>@include('admin.partials.sort-link',['label'=>'Name','column'=>'full_name'])</th>
        <th>Email</th><th>Phone</th>
        <th>@include('admin.partials.sort-link',['label'=>'Submitted','column'=>'created_at'])</th>
      </tr></thead>
      <tbody>
      @forelse($rsvps as $rsvp)
        <tr>
          <td>{{ $rsvp->id }}</td>
          <td>{{ $rsvp->event?->title ?? '—' }}</td>
          <td>{{ $rsvp->full_name }}</td>
          <td>{{ $rsvp->email }}</td>
          <td>{{ $rsvp->phone ?: '—' }}</td>
          <td>{{ optional($rsvp->created_at)->diffForHumans() }}</td>
        </tr>
      @empty
        <tr><td colspan="6" class="admin-dt-empty">No RSVPs found.</td></tr>
      @endforelse
      </tbody>
    </table></div>
    @include('admin.partials.datatable-meta', ['paginator'=>$rsvps])
  </div>
@endsection
