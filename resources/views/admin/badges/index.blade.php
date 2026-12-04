@extends('admin.layouts.app')

@section('title', 'Badges — Clean Pathways Admin')
@section('nav', 'badges')
@section('heading', 'Achievement Badges')

@section('content')
  <div class="admin-panel-card admin-dt">
    @include('admin.partials.datatable-toolbar', [
      'action' => route('admin.badges.index'),
      'searchPlaceholder' => 'Search badge key or name…',
      'filters' => [['name'=>'shared_to_feed','label'=>'Shared','value'=>request('shared_to_feed','all'),'options'=>['all'=>'All','1'=>'Shared','0'=>'Not shared']]],
    ])
    <div class="admin-dt-wrap"><table class="admin-table admin-dt-table">
      <thead><tr>
        <th>@include('admin.partials.sort-link',['label'=>'ID','column'=>'id'])</th>
        <th>User</th><th>Badge</th>
        <th>@include('admin.partials.sort-link',['label'=>'Earned','column'=>'earned_at'])</th>
        <th>Shared</th>
      </tr></thead>
      <tbody>
      @forelse($badges as $b)
        <tr>
          <td>{{ $b->id }}</td>
          <td>{{ $b->user?->full_name ?: '—' }}</td>
          <td>{{ $b->badge_name }} <span style="color:var(--text-muted);">({{ $b->badge_key }})</span></td>
          <td>{{ optional($b->earned_at)->diffForHumans() ?? '—' }}</td>
          <td>{{ $b->shared_to_feed ? 'Yes' : 'No' }}</td>
        </tr>
      @empty
        <tr><td colspan="5" class="admin-dt-empty">No badges found.</td></tr>
      @endforelse
      </tbody>
    </table></div>
    @include('admin.partials.datatable-meta', ['paginator'=>$badges])
  </div>
@endsection
