@extends('admin.layouts.app')

@section('title', 'Alert — Clean Pathways Admin')
@section('nav', 'alerts')
@section('heading', 'Alert Detail')

@section('content')
  <p style="margin-bottom:16px;"><a href="{{ route('admin.alerts.index') }}" class="admin-link">← Back</a></p>
  <div class="admin-panel-card">
    <h2>{{ $alert->alert_type }}</h2>
    <div class="admin-kv">
      <div><span>Student</span><strong>{{ $alert->student?->full_name ?: '—' }}</strong></div>
      <div><span>Triggered by</span><strong>{{ $alert->triggeredBy?->full_name ?: '—' }}</strong></div>
      <div><span>Severity</span><strong>{{ $alert->severity }}</strong></div>
      <div><span>Delivery</span><strong>{{ $alert->delivery_status }}</strong></div>
      <div><span>Dispatched</span><strong>{{ optional($alert->dispatched_at)->toDayDateTimeString() ?? '—' }}</strong></div>
    </div>
    <p style="margin-top:16px;white-space:pre-wrap;">{{ $alert->message }}</p>
    @if(is_array($alert->recipients))
      <p style="margin-top:12px;color:var(--text-muted);font-size:.875rem;">Recipients: {{ implode(', ', $alert->recipients) }}</p>
    @endif
  </div>
@endsection
