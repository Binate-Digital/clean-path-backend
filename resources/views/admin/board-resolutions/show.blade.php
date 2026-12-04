@extends('admin.layouts.app')

@section('title', 'Resolution — Clean Pathways Admin')
@section('nav', 'board-resolutions')
@section('heading', 'Resolution Detail')

@section('content')
  <p style="margin-bottom:16px;"><a href="{{ route('admin.board-resolutions.index') }}" class="admin-link">← Back</a></p>
  <div class="admin-panel-card" style="margin-bottom:16px;">
    <h2>{{ $resolution->code }} — {{ $resolution->title }}</h2>
    <div class="admin-kv">
      <div><span>Status</span><strong>{{ $resolution->status }}</strong></div>
      <div><span>Opens</span><strong>{{ optional($resolution->opens_at)->toDayDateTimeString() ?? '—' }}</strong></div>
      <div><span>Closes</span><strong>{{ optional($resolution->closes_at)->toDayDateTimeString() ?? '—' }}</strong></div>
      <div><span>Active</span><strong>{{ $resolution->is_active ? 'Yes' : 'No' }}</strong></div>
    </div>
    @if($resolution->summary)<p style="margin-top:16px;">{{ $resolution->summary }}</p>@endif
  </div>
  <div class="admin-panel-card admin-dt">
    <h2>Votes</h2>
    <div class="admin-dt-wrap"><table class="admin-table admin-dt-table">
      <thead><tr><th>User</th><th>Vote</th><th>Note</th></tr></thead>
      <tbody>
      @forelse($resolution->votes as $vote)
        <tr>
          <td>{{ $vote->user?->full_name ?: $vote->user?->email }}</td>
          <td>{{ $vote->vote }}</td>
          <td>{{ $vote->note ?: '—' }}</td>
        </tr>
      @empty
        <tr><td colspan="3" class="admin-dt-empty">No votes yet.</td></tr>
      @endforelse
      </tbody>
    </table></div>
  </div>
@endsection
