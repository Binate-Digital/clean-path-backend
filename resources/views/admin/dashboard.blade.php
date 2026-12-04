@extends('admin.layouts.app')

@section('title', 'Admin Dashboard — Clean Pathways')
@section('nav', 'dashboard')
@section('heading', 'Dashboard')

@section('content')
  <p style="color:var(--text-muted);margin-bottom:20px;">
    Welcome back, {{ $admin->name }}.
  </p>

  <div class="admin-stats">
    <a class="admin-stat-card" href="{{ route('admin.users.index') }}">
      <div class="label">Portal users</div>
      <div class="value">{{ number_format($stats['portalUsers']) }}</div>
    </a>
    <a class="admin-stat-card" href="{{ route('admin.applications.index') }}">
      <div class="label">Applications</div>
      <div class="value">{{ number_format($stats['applications']) }}</div>
    </a>
    <a class="admin-stat-card" href="{{ route('admin.contacts.index') }}">
      <div class="label">Contacts</div>
      <div class="value">{{ number_format($stats['contacts']) }}</div>
    </a>
    <a class="admin-stat-card" href="{{ route('admin.donations.index') }}">
      <div class="label">Donations</div>
      <div class="value">{{ number_format($stats['donations']) }}</div>
    </a>
    <a class="admin-stat-card" href="{{ route('admin.events.index') }}">
      <div class="label">Events</div>
      <div class="value">{{ number_format($stats['events']) }}</div>
    </a>
    <a class="admin-stat-card" href="{{ route('admin.documents.index') }}">
      <div class="label">Documents</div>
      <div class="value">{{ number_format($stats['documents']) }}</div>
    </a>
    <a class="admin-stat-card" href="{{ route('admin.audit-logs.index') }}">
      <div class="label">Audit logs</div>
      <div class="value">{{ number_format($stats['auditLogs']) }}</div>
    </a>
  </div>

  <div class="admin-panel-card" style="margin-bottom:16px;">
    <h2>Quick links</h2>
    <div class="admin-quick-links">
      <a href="{{ route('admin.applications.index', ['status' => 'pending']) }}">Pending applications</a>
      <a href="{{ route('admin.contacts.index', ['status' => 'new']) }}">New contacts</a>
      <a href="{{ route('admin.documents.index', ['status' => 'pending_review']) }}">Docs to review</a>
      <a href="{{ route('admin.proposals.index', ['status' => 'pending']) }}">Pending proposals</a>
      <a href="{{ route('admin.journals.index', ['harm_flagged' => '1']) }}">Flagged journals</a>
      <a href="{{ route('admin.settings.index') }}">Site settings</a>
      <a href="{{ route('admin.ops.index') }}">Ops checklist</a>
    </div>
  </div>

  <div class="admin-panel-card">
    <h2>Recent audit activity</h2>
    @if ($recentAudits->isEmpty())
      <p style="color:var(--text-muted);margin:0;">No audit log entries yet.</p>
    @else
      <div class="admin-dt-wrap">
        <table class="admin-table admin-dt-table">
          <thead>
            <tr>
              <th>ID</th>
              <th>Action</th>
              <th>Actor</th>
              <th>When</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($recentAudits as $log)
              <tr>
                <td>{{ $log->id }}</td>
                <td>{{ $log->action_performed ?? '—' }}</td>
                <td>{{ $log->actor_name ?? '—' }} <span style="color:var(--text-muted);">({{ $log->actor_role ?? '—' }})</span></td>
                <td>{{ optional($log->timestamp_utc)->diffForHumans() ?? '—' }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <p style="margin-top:12px;"><a href="{{ route('admin.audit-logs.index') }}" class="admin-link">View all audit logs →</a></p>
    @endif
  </div>
@endsection
