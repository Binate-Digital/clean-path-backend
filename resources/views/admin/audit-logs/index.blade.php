@extends('admin.layouts.app')

@section('title', 'Audit Logs — Clean Pathways Admin')
@section('nav', 'audit-logs')
@section('heading', 'Audit Logs')

@section('content')
  <div class="admin-panel-card admin-dt">
    @include('admin.partials.datatable-toolbar', [
      'action' => route('admin.audit-logs.index'),
      'searchPlaceholder' => 'Search actor, action, target, IP…',
      'filters' => [
        ['name'=>'category','label'=>'Category','value'=>request('category','all'),'options'=>collect(['all'=>'All categories'])->merge($categories->mapWithKeys(fn($c)=>[$c=>$c]))->all()],
        ['name'=>'status','label'=>'Status','value'=>request('status','all'),'options'=>['all'=>'All statuses','Success'=>'Success','Failure'=>'Failure','Denied'=>'Denied']],
      ],
      'preserve' => array_filter(['from'=>request('from'),'to'=>request('to')]),
    ])
    <form method="GET" action="{{ route('admin.audit-logs.index') }}" class="admin-dt-toolbar" style="margin-top:-8px;">
      <input type="hidden" name="q" value="{{ request('q') }}">
      <input type="hidden" name="category" value="{{ request('category','all') }}">
      <input type="hidden" name="status" value="{{ request('status','all') }}">
      <input type="hidden" name="per_page" value="{{ request('per_page',25) }}">
      <div class="admin-dt-filter"><label class="sr-only">From</label><input type="date" name="from" class="form-control" value="{{ request('from') }}"></div>
      <div class="admin-dt-filter"><label class="sr-only">To</label><input type="date" name="to" class="form-control" value="{{ request('to') }}"></div>
      <button class="btn btn-accent" type="submit">Date filter</button>
    </form>
    <div class="admin-dt-wrap"><table class="admin-table admin-dt-table">
      <thead><tr>
        <th>@include('admin.partials.sort-link',['label'=>'When','column'=>'timestamp_utc'])</th>
        <th>Actor</th>
        <th>@include('admin.partials.sort-link',['label'=>'Category','column'=>'category'])</th>
        <th>Action</th><th>Target</th><th>IP</th>
        <th>@include('admin.partials.sort-link',['label'=>'Status','column'=>'status'])</th>
      </tr></thead>
      <tbody>
      @forelse($logs as $log)
        <tr>
          <td>{{ optional($log->timestamp_utc)->toDayDateTimeString() ?? '—' }}</td>
          <td>{{ $log->actor_name }} <span style="color:var(--text-muted);">({{ $log->actor_role }})</span></td>
          <td>{{ $log->category }}</td>
          <td>{{ $log->action_performed }}</td>
          <td>{{ $log->target_resource ?: '—' }}</td>
          <td>{{ $log->client_ip ?: '—' }}</td>
          <td>{{ $log->status }}</td>
        </tr>
      @empty
        <tr><td colspan="7" class="admin-dt-empty">No audit logs found.</td></tr>
      @endforelse
      </tbody>
    </table></div>
    @include('admin.partials.datatable-meta', ['paginator'=>$logs])
  </div>
@endsection
