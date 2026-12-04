@extends('admin.layouts.app')

@section('title', 'Event — Clean Pathways Admin')
@section('nav', 'events')
@section('heading', 'Event Detail')

@section('content')
  <p style="margin-bottom:16px;display:flex;gap:12px;flex-wrap:wrap;">
    <a href="{{ route('admin.events.index') }}" class="admin-link">← Back</a>
    <a href="{{ route('admin.events.edit', $event) }}" class="admin-link">Edit</a>
  </p>
  <div class="admin-panel-card" style="margin-bottom:16px;">
    <h2>{{ $event->title }}</h2>
    <div class="admin-kv">
      <div><span>Date</span><strong>{{ optional($event->event_date)->toDayDateTimeString() ?? '—' }}</strong></div>
      <div><span>Time</span><strong>{{ $event->time_range_label ?: '—' }}</strong></div>
      <div><span>Location</span><strong>{{ $event->location_label ?: '—' }}</strong></div>
      <div><span>Partner</span><strong>{{ $event->partner_source ?: '—' }}</strong></div>
      <div><span>Mandatory</span><strong>{{ $event->is_mandatory_for_students ? 'Yes' : 'No' }}</strong></div>
      <div><span>Active</span><strong>{{ $event->is_active ? 'Yes' : 'No' }}</strong></div>
      <div><span>RSVPs</span><strong>{{ $event->rsvps_count }}</strong></div>
      <div><span>URL</span><strong>@if($event->external_url)<a href="{{ $event->external_url }}" target="_blank">Open</a>@else — @endif</strong></div>
    </div>
    @if($event->description)<p style="margin-top:16px;white-space:pre-wrap;">{{ $event->description }}</p>@endif
  </div>
  <form method="POST" action="{{ route('admin.events.destroy', $event) }}" onsubmit="return confirm('Delete this event?')" data-admin-ajax data-loading-text="Saving…">
    @csrf @method('DELETE')
    <button class="btn" type="submit" style="background:#fff;border:1px solid #fecaca;color:#991b1b;">Delete event</button>
  </form>
@endsection
