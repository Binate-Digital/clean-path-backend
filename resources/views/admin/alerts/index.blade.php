@extends('admin.layouts.app')

@section('title', 'Alerts — Clean Pathways Admin')
@section('nav', 'alerts')
@section('heading', 'Portal Alerts')

@section('content')
  <div class="admin-panel-card admin-dt">
    @include('admin.partials.datatable-toolbar', [
      'action' => route('admin.alerts.index'),
      'searchPlaceholder' => 'Search type, message, status…',
      'filters' => [
        ['name'=>'alert_type','label'=>'Type','value'=>request('alert_type','all'),'options'=>['all'=>'All types','curfew_breach'=>'Curfew breach','safety'=>'Safety','mfa_otp'=>'MFA OTP']],
        ['name'=>'severity','label'=>'Severity','value'=>request('severity','all'),'options'=>['all'=>'All severities','low'=>'Low','medium'=>'Medium','high'=>'High','critical'=>'Critical']],
      ],
    ])
    <div class="admin-dt-wrap"><table class="admin-table admin-dt-table">
      <thead><tr>
        <th>@include('admin.partials.sort-link',['label'=>'ID','column'=>'id'])</th>
        <th>Type</th><th>Student</th><th>Severity</th><th>Delivery</th>
        <th>@include('admin.partials.sort-link',['label'=>'Dispatched','column'=>'dispatched_at'])</th>
        <th></th>
      </tr></thead>
      <tbody>
      @forelse($alerts as $alert)
        <tr>
          <td>{{ $alert->id }}</td>
          <td>{{ $alert->alert_type }}</td>
          <td>{{ $alert->student?->full_name ?: $alert->student?->email ?: '—' }}</td>
          <td>{{ $alert->severity }}</td>
          <td>{{ $alert->delivery_status }}</td>
          <td>{{ optional($alert->dispatched_at)->diffForHumans() ?? '—' }}</td>
          <td><a class="admin-link" href="{{ route('admin.alerts.show', $alert) }}">View</a></td>
        </tr>
      @empty
        <tr><td colspan="7" class="admin-dt-empty">No alerts found.</td></tr>
      @endforelse
      </tbody>
    </table></div>
    @include('admin.partials.datatable-meta', ['paginator'=>$alerts])
  </div>
@endsection
