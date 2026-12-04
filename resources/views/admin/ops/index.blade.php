@extends('admin.layouts.app')

@section('title', 'Ops Status — Clean Pathways Admin')
@section('nav', 'ops')
@section('heading', 'Operations Status')

@section('content')
  @php
    $labels = [
      'app_env' => 'App environment',
      'app_debug' => 'Debug mode',
      'app_url' => 'App URL',
      'database' => 'Database',
      'mailer' => 'Mailer',
      'session_driver' => 'Session driver',
      'paypal_button' => 'PayPal button',
      'twilio' => 'Twilio SMS',
      'agora' => 'Agora video',
      'plaid' => 'Plaid banking',
      'dwolla' => 'Dwolla transfers',
      'journal_key' => 'Journal encryption key',
    ];
  @endphp

  <div class="admin-stats">
    <div class="admin-stat-card"><div class="label">Users</div><div class="value">{{ number_format($counts['users']) }}</div></div>
    <div class="admin-stat-card"><div class="label">Active</div><div class="value">{{ number_format($counts['active_users']) }}</div></div>
    <div class="admin-stat-card"><div class="label">Anonymized</div><div class="value">{{ number_format($counts['anonymized']) }}</div></div>
    <div class="admin-stat-card"><div class="label">Audit logs</div><div class="value">{{ number_format($counts['audit_logs']) }}</div></div>
  </div>
  <div class="admin-panel-card admin-dt">
    <h2>Integration checklist</h2>
    <div class="admin-dt-wrap"><table class="admin-table admin-dt-table">
      <thead><tr><th>Check</th><th>Status</th></tr></thead>
      <tbody>
      @foreach($checks as $key => $value)
        <tr>
          <td>{{ $labels[$key] ?? str_replace('_', ' ', ucfirst($key)) }}</td>
          <td>
            @if(is_bool($value))
              @if(in_array($key, ['app_debug'], true))
                <span class="admin-badge {{ $value ? 'warn' : 'ok' }}">{{ $value ? 'On' : 'Off' }}</span>
              @else
                <span class="admin-badge {{ $value ? 'ok' : 'warn' }}">{{ $value ? 'Configured' : 'Missing' }}</span>
              @endif
            @else
              {{ \App\Models\SiteSetting::formatGeneric($value) }}
            @endif
          </td>
        </tr>
      @endforeach
      </tbody>
    </table></div>
  </div>
@endsection
