@extends('admin.layouts.app')

@section('title', 'Journal — Clean Pathways Admin')
@section('nav', 'journals')
@section('heading', 'Journal Entry')

@section('content')
  <p style="margin-bottom:16px;"><a href="{{ route('admin.journals.index') }}" class="admin-link">← Back</a></p>
  <div class="admin-panel-card">
    <h2>Entry #{{ $journal->id }}</h2>
    <div class="admin-kv">
      <div><span>User</span><strong>{{ $journal->user?->full_name ?: $journal->user?->email }}</strong></div>
      <div><span>Mode</span><strong>{{ $journal->mode }}</strong></div>
      <div><span>Course</span><strong>{{ $journal->course_key ?: '—' }}</strong></div>
      <div><span>Harm flagged</span><strong>{{ $journal->harm_flagged ? 'Yes' : 'No' }}</strong></div>
      <div><span>Prayer minutes</span><strong>{{ $journal->prayer_minutes ?? '—' }}</strong></div>
      <div><span>Created</span><strong>{{ optional($journal->created_at)->toDayDateTimeString() }}</strong></div>
    </div>
    <p style="margin-top:16px;color:var(--text-muted);">Body is encrypted at rest. Use portal tools for authorized decrypt/review.</p>
    @if(is_array($journal->matched_keywords) && count($journal->matched_keywords))
      <p style="margin-top:12px;"><strong>Matched keywords:</strong> {{ implode(', ', $journal->matched_keywords) }}</p>
    @endif
  </div>
@endsection
