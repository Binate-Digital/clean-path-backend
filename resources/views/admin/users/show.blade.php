@extends('admin.layouts.app')

@section('title', 'Portal User — Clean Pathways Admin')
@section('nav', 'users')
@section('heading', 'Portal User')

@section('content')
  <p style="margin-bottom:16px;"><a href="{{ route('admin.users.index') }}" class="admin-link">← Back to users</a></p>
  <div class="admin-panel-card" style="margin-bottom:16px;">
    <h2>{{ $user->full_name ?: $user->name }}</h2>
    <div class="admin-kv">
      <div><span>Email</span><strong>{{ $user->email }}</strong></div>
      <div><span>Username</span><strong>{{ $user->username }}</strong></div>
      <div><span>Phone</span><strong>{{ $user->phone ?: '—' }}</strong></div>
      <div><span>Role</span><strong>{{ $user->role }}</strong></div>
      <div><span>Enrollment</span><strong>{{ $user->enrollment_status ?: '—' }}</strong></div>
      <div><span>Safety phase</span><strong>{{ $user->safety_phase }} ({{ $user->curfew_time }})</strong></div>
      <div><span>MFA</span><strong>{{ $user->mfa_enabled ? 'On' : 'Off' }} {{ $user->mfa_method ? '('.$user->mfa_method.')' : '' }}</strong></div>
      <div><span>Last login</span><strong>{{ optional($user->last_login_at)->toDayDateTimeString() ?? '—' }}</strong></div>
    </div>
  </div>
  <div class="admin-panel-card">
    <h2>Update</h2>
    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="admin-form-grid" data-admin-ajax data-loading-text="Saving…">
      @csrf
      @method('PUT')
      <div class="form-group">
        <label class="form-label">Role</label>
        <select name="role" class="form-control" required>
          @foreach (\App\Models\User::ROLES as $role)
            <option value="{{ $role }}" @selected($user->role === $role)>{{ $role }}</option>
          @endforeach
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Active</label>
        <select name="is_active" class="form-control">
          <option value="1" @selected($user->is_active)>Active</option>
          <option value="0" @selected(!$user->is_active)>Inactive</option>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Enrollment status</label>
        <input type="text" name="enrollment_status" class="form-control" value="{{ old('enrollment_status', $user->enrollment_status) }}">
      </div>
      <div class="form-group">
        <label class="form-label">Safety phase</label>
        <input type="number" min="1" max="5" name="safety_phase" class="form-control" value="{{ old('safety_phase', $user->safety_phase) }}">
      </div>
      <div class="form-group">
        <label class="form-label">Phone</label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
      </div>
      <div class="form-group" style="grid-column:1/-1;">
        <label class="form-label">Access scope label</label>
        <input type="text" name="access_scope_label" class="form-control" value="{{ old('access_scope_label', $user->access_scope_label) }}">
      </div>
      <div><button type="submit" class="btn btn-accent">Save changes</button></div>
    </form>
  </div>
@endsection
