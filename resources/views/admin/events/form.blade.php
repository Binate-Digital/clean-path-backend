@extends('admin.layouts.app')

@section('title', ($event->exists ? 'Edit Event' : 'Create Event').' — Clean Pathways Admin')
@section('nav', 'events')
@section('heading', $event->exists ? 'Edit Event' : 'Create Event')

@section('content')
  <p style="margin-bottom:16px;"><a href="{{ route('admin.events.index') }}" class="admin-link">← Back</a></p>
  <div class="admin-panel-card">
    <form method="POST" action="{{ $event- data-admin-ajax data-loading-text="Saving…">exists ? route('admin.events.update', $event) : route('admin.events.store') }}" class="admin-form-grid">
      @csrf
      @if($event->exists) @method('PUT') @endif
      <div class="form-group" style="grid-column:1/-1;"><label class="form-label">Title</label><input name="title" class="form-control" value="{{ old('title',$event->title) }}" required></div>
      <div class="form-group"><label class="form-label">Event date</label><input type="datetime-local" name="event_date" class="form-control" value="{{ old('event_date', optional($event->event_date)->format('Y-m-d\TH:i')) }}"></div>
      <div class="form-group"><label class="form-label">Time range label</label><input name="time_range_label" class="form-control" value="{{ old('time_range_label',$event->time_range_label) }}"></div>
      <div class="form-group"><label class="form-label">Location</label><input name="location_label" class="form-control" value="{{ old('location_label',$event->location_label) }}"></div>
      <div class="form-group"><label class="form-label">Partner source</label><input name="partner_source" class="form-control" value="{{ old('partner_source',$event->partner_source) }}"></div>
      <div class="form-group" style="grid-column:1/-1;"><label class="form-label">External URL</label><input type="url" name="external_url" class="form-control" value="{{ old('external_url',$event->external_url) }}"></div>
      <div class="form-group" style="grid-column:1/-1;"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="4">{{ old('description',$event->description) }}</textarea></div>
      <div class="form-group"><label><input type="checkbox" name="is_mandatory_for_students" value="1" @checked(old('is_mandatory_for_students',$event->is_mandatory_for_students))> Mandatory for students</label></div>
      <div class="form-group"><label><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $event->exists ? $event->is_active : true))> Active</label></div>
      <div><button class="btn btn-accent" type="submit">Save event</button></div>
    </form>
  </div>
@endsection