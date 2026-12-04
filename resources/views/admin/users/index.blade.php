@extends('admin.layouts.app')

@section('title', 'Portal Users — Clean Pathways Admin')
@section('nav', 'users')
@section('heading', 'Portal Users')

@section('content')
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
