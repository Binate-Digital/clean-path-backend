@extends('admin.layouts.app')

@section('title', 'Portal Users — Clean Pathways Admin')
@section('nav', 'users')
@section('heading', 'Portal Users')

@section('content')
  <div class="admin-panel-card" style="margin-bottom:16px;">
    <h2>Create portal user</h2>
    <p style="color:var(--text-muted);margin:0 0 14px;font-size:0.875rem;">
      Public signup creates students only. Create staff, director, board, mentor, partner, or probation accounts here.
    </p>
    <form method="POST" action="{{ route('admin.users.store') }}" class="admin-form-grid" data-admin-ajax data-loading-text="Creating…">
      @csrf
      <div class="form-group">
        <label class="form-label">Full name</label>
        <input name="name" class="form-control" required>
      </div>
      <div class="form-group">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <div class="form-group">
        <label class="form-label">Username</label>
        <input name="username" class="form-control" required>
      </div>
      <div class="form-group">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <div class="form-group">
        <label class="form-label">Role</label>
        <select name="role" class="form-control" required>
          @foreach ($roles as $role)
            <option value="{{ $role }}" @selected($role === 'staff')>{{ ucfirst($role) }}</option>
          @endforeach
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Phone (optional)</label>
        <input name="phone" class="form-control">
      </div>
      <div class="form-group" style="grid-column:1/-1;">
        <label class="form-label">Access scope label (optional)</label>
        <input name="access_scope_label" class="form-control" placeholder="Auto-filled by role if left blank">
      </div>
      <div>
        <button type="submit" class="btn btn-accent">Create user</button>
      </div>
    </form>
  </div>

  <div class="admin-panel-card admin-dt">
    @include('admin.partials.datatable-toolbar', [
      'action' => route('admin.users.index'),
      'searchPlaceholder' => 'Search name, email, username, phone…',
      'filters' => [
        ['name' => 'role', 'label' => 'Role', 'value' => request('role', 'all'), 'options' => collect(['all' => 'All roles'])->merge(collect($roles)->mapWithKeys(fn ($r) => [$r => ucfirst($r)]))->all()],
        ['name' => 'is_active', 'label' => 'Active', 'value' => request('is_active', 'all'), 'options' => ['all' => 'All status', '1' => 'Active', '0' => 'Inactive']],
        ['name' => 'enrollment_status', 'label' => 'Enrollment', 'value' => request('enrollment_status', 'all'), 'options' => ['all' => 'All enrollment', 'active' => 'Active', 'anonymized' => 'Anonymized']],
      ],
    ])
    <div class="admin-dt-wrap">
      <table class="admin-table admin-dt-table">
        <thead>
          <tr>
            <th>@include('admin.partials.sort-link', ['label' => 'ID', 'column' => 'id'])</th>
            <th>@include('admin.partials.sort-link', ['label' => 'Name', 'column' => 'full_name'])</th>
            <th>@include('admin.partials.sort-link', ['label' => 'Email', 'column' => 'email'])</th>
            <th>@include('admin.partials.sort-link', ['label' => 'Role', 'column' => 'role'])</th>
            <th>Active</th>
            <th>Phase</th>
            <th>@include('admin.partials.sort-link', ['label' => 'Last login', 'column' => 'last_login_at'])</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          @forelse ($users as $user)
            <tr>
              <td>{{ $user->id }}</td>
              <td>{{ $user->full_name ?: $user->name }}</td>
              <td>{{ $user->email }}</td>
              <td><span class="admin-badge">{{ $user->role }}</span></td>
              <td>{{ $user->is_active ? 'Yes' : 'No' }}</td>
              <td>{{ $user->safety_phase }}</td>
              <td>{{ optional($user->last_login_at)->diffForHumans() ?? '—' }}</td>
              <td><a href="{{ route('admin.users.show', $user) }}" class="admin-link">View</a></td>
            </tr>
          @empty
            <tr><td colspan="8" class="admin-dt-empty">No portal users found.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @include('admin.partials.datatable-meta', ['paginator' => $users])
  </div>
@endsection
