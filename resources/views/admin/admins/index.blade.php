@extends('admin.layouts.app')

@section('title', 'Admins — Clean Pathways Admin')
@section('nav', 'admins')
@section('heading', 'Admin Accounts')

@section('content')
  <div class="admin-panel-card admin-dt">
    @include('admin.partials.datatable-toolbar', [
      'action' => route('admin.admins.index'),
      'searchPlaceholder' => 'Search name or email…',
      'filters' => [
        ['name'=>'is_active','label'=>'Active','value'=>request('is_active','all'),'options'=>['all'=>'All','1'=>'Active','0'=>'Inactive']],
      ],
    ])
    <div class="admin-dt-wrap"><table class="admin-table admin-dt-table">
      <thead><tr>
        <th>@include('admin.partials.sort-link',['label'=>'ID','column'=>'id'])</th>
        <th>@include('admin.partials.sort-link',['label'=>'Name','column'=>'name'])</th>
        <th>@include('admin.partials.sort-link',['label'=>'Email','column'=>'email'])</th>
        <th>Active</th>
        <th>@include('admin.partials.sort-link',['label'=>'Last login','column'=>'last_login_at'])</th>
        <th></th>
      </tr></thead>
      <tbody>
      @forelse($admins as $admin)
        <tr>
          <td>{{ $admin->id }}</td>
          <td>{{ $admin->name }}</td>
          <td>{{ $admin->email }}</td>
          <td>{{ $admin->is_active ? 'Yes' : 'No' }}</td>
          <td>{{ optional($admin->last_login_at)->diffForHumans() ?? '—' }}</td>
          <td><a class="admin-link" href="{{ route('admin.admins.show', $admin) }}">View</a></td>
        </tr>
      @empty
        <tr><td colspan="6" class="admin-dt-empty">No admins found.</td></tr>
      @endforelse
      </tbody>
    </table></div>
    @include('admin.partials.datatable-meta', ['paginator'=>$admins])
  </div>
@endsection
