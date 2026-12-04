@extends('admin.layouts.app')

@section('title', 'GPS Check-ins — Clean Pathways Admin')
@section('nav', 'gps-checkins')
@section('heading', 'GPS Check-ins')

@section('content')
  <div class="admin-panel-card admin-dt">
    @include('admin.partials.datatable-toolbar', [
      'action' => route('admin.gps-checkins.index'),
      'searchPlaceholder' => 'Search source or note…',
      'filters' => [['name'=>'curfew_compliant','label'=>'Compliant','value'=>request('curfew_compliant','all'),'options'=>['all'=>'All','1'=>'Compliant','0'=>'Breach']]],
    ])
    <div class="admin-dt-wrap"><table class="admin-table admin-dt-table">
      <thead><tr>
        <th>@include('admin.partials.sort-link',['label'=>'ID','column'=>'id'])</th>
        <th>User</th><th>Lat/Lng</th><th>Compliant</th><th>Source</th>
        <th>@include('admin.partials.sort-link',['label'=>'Checked in','column'=>'checked_in_at'])</th>
      </tr></thead>
      <tbody>
      @forelse($checkins as $c)
        <tr>
          <td>{{ $c->id }}</td>
          <td>{{ $c->user?->full_name ?: $c->user?->email ?: '—' }}</td>
          <td>{{ $c->latitude }}, {{ $c->longitude }}</td>
          <td>{{ $c->curfew_compliant ? 'Yes' : 'No' }}</td>
          <td>{{ $c->source ?: '—' }}</td>
          <td>{{ optional($c->checked_in_at)->diffForHumans() ?? '—' }}</td>
        </tr>
      @empty
        <tr><td colspan="6" class="admin-dt-empty">No check-ins found.</td></tr>
      @endforelse
      </tbody>
    </table></div>
    @include('admin.partials.datatable-meta', ['paginator'=>$checkins])
  </div>
@endsection
