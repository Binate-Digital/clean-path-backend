@extends('admin.layouts.app')

@section('title', 'Board Meeting — Clean Pathways Admin')
@section('nav', 'board-meetings')
@section('heading', 'Board Meeting')

@section('content')
  <p style="margin-bottom:16px;"><a href="{{ route('admin.board-meetings.index') }}" class="admin-link">← Back</a></p>
  <div class="admin-panel-card">
    <h2>{{ $meeting->title }}</h2>
    <div class="admin-kv">
      <div><span>Scheduled</span><strong>{{ optional($meeting->scheduled_at)->toDayDateTimeString() ?? '—' }}</strong></div>
      <div><span>Provider</span><strong>{{ $meeting->video_provider ?: '—' }}</strong></div>
      <div><span>Channel</span><strong>{{ $meeting->agora_channel ?: '—' }}</strong></div>
      <div><span>Join URL</span><strong>@if($meeting->join_url)<a href="{{ $meeting->join_url }}" target="_blank">Open</a>@else — @endif</strong></div>
      <div><span>Active</span><strong>{{ $meeting->is_active ? 'Yes' : 'No' }}</strong></div>
    </div>
    @if($meeting->agenda)<p style="margin-top:16px;white-space:pre-wrap;">{{ $meeting->agenda }}</p>@endif
  </div>
@endsection
